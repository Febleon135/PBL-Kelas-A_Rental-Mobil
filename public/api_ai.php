<?php
// public/api_ai.php
require_once __DIR__ . '/secret.php';
session_start();
ini_set('display_errors', 0);
error_reporting(0);
header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    echo json_encode(['jawaban' => 'Sesi login berakhir. Silakan login kembali.']);
    exit;
}

$role_user =$_SESSION['role'] ?? 'staff';
$nama_user =$_SESSION['nama_pengguna'] ?? 'Staf';
session_write_close();

$pertanyaan = trim($_POST['pertanyaan'] ?? '');
if (empty($pertanyaan)) {
    echo json_encode(['jawaban' => 'Silakan masukkan pertanyaan.']);
    exit;
}

// ==========================================
// GUARDRAIL HAK AKSES (ROLE-BASED ACCESS CONTROL)
// ==========================================
if ($role_user === 'staff') {$kata_terlarang = ['omzet', 'laba', 'profit', 'pendapatan', 'pemasukan', 'keuangan', 'finansial', 'untung'];
    $pertanyaan_lower = strtolower($pertanyaan);
    foreach ($kata_terlarang as$kt) {
        if (strpos($pertanyaan_lower,$kt) !== false) {
            echo json_encode([
                'jawaban' => '🔒 **Akses Dibatasi:** Maaf, Anda login dengan otoritas **Staff Operasional**. Data rekapitulasi omzet, pendapatan, dan laba bersih perusahaan hanya dapat diakses oleh **Owner** dan **Admin**.'
            ]);
            exit;
        }
    }
}

$api_key =$gemini_api_key ?? '';
$url_agent1_sql = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent?key=' . $api_key;
$url_agent2_bi  = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent?key=' . $api_key;

// Mode pengujian:
// 'gemini_sql_ollama_bi' = alur awal (Gemini SQL -> MySQL -> Ollama analisis/saran)
// 'ollama_sql_gemini_bi' = tukar fungsi (Ollama SQL -> MySQL -> Gemini analisis/saran)
$mode_ai = 'ollama_sql_gemini_bi';

// ==========================================
// AGEN 1: DATA RETRIEVER (SQL GENERATOR)
// ==========================================
$skema_db = "
1. Tabel 'mobil' (id_mobil, id_kategori, merk, tipe, nomor_polisi, tahun, pajak, warna, harga_sewa_per_hari, kapasitas, status_mobil ['Tersedia','Disewa','Persiapan Unit','Maintenance'], gambar)
2. Tabel 'kategori' (id_kategori, jenis_kategori)
3. Tabel 'pelanggan' (id_pelanggan, nama_pelanggan, no_telepon, alamat, NIK)
4. Tabel 'transaksi_rental' (id_transaksi, id_pelanggan, id_mobil, id_pengguna, tanggal_sewa, tanggal_kembali, durasi_sewa, total_biaya, status_sewa ['Booking','Disewakan','Selesai','Dibatalkan'], diskon)
5. Tabel 'denda_kerusakan' (
   id_denda, 
   id_transaksi, 
   jenis_denda [CATATAN PENTING: kolom ini menyimpan nominal angka BIAYA KERUSAKAN FISIK dalam Rupiah], 
   biaya_denda [CATATAN PENTING: kolom ini menyimpan nominal angka DENDA KETERLAMBATAN WAKTU dalam Rupiah], 
   letak_kerusakan [CATATAN PENTING: kolom ini menyimpan nominal angka TOTAL AKUMULASI DENDA (fisik + waktu) dalam Rupiah, gunakan CAST(letak_kerusakan AS UNSIGNED) jika menjumlahkan total denda], 
   keterangan [menyimpan nama file foto bukti], 
   foto_bukti [CATATAN PENTING: kolom ini menyimpan teks deskripsi/catatan kerusakan fisik]
)
6. Tabel 'pengecekan' (id_cek, id_transaksi, tgl_cek, kondisi_body, kondisi_mesin, indikator_bensin, km_mobil)
7. Tabel 'maintenance' (id_maintenance, id_mobil, tgl_service, tgl_estimasi, biaya_service, status_maintenance ['proses','selesai'], keterangan)
";

$aturan_role_sql = ($role_user === 'staff') 
    ? "ATURAN TAMBAHAN ROLE STAFF: Jangan pernah menghitung SUM(total_biaya) omzet perusahaan. Fokus hanya pada data operasional unit mobil, jadwal sewa, pelanggan, denda per transaksi, dan maintenance." 
    : "User adalah $role_user (memiliki akses penuh ke data operasional maupun finansial/omzet).";

$prompt_sql = "Kamu adalah Agen 1 (Pakar SQL MySQL). Ini skema database lengkap WheelsRent:\n" . $skema_db . "\n" . $aturan_role_sql . "\n
Buatkan 1 query SQL SELECT MySQL yang paling akurat untuk menjawab pertanyaan ini: '" . $pertanyaan . "'
ATURAN WAJIB: Hanya balas dengan query SQL SELECT murni. Jangan pakai markdown ```sql. Tidak boleh ada teks penjelasan apa pun.";

if ($mode_ai === 'ollama_sql_gemini_bi') {
    $res_sql = kirim_ke_ollama($prompt_sql, 'llama3.2');
    if (isset($res_sql['error'])) {
        echo json_encode(['jawaban' => '🚨 Error Agen 1 (Ollama): ' . $res_sql['error']['message']]);
        exit;
    }
    $query_sql = trim($res_sql['response'] ?? '');
} else {
    $response_sql = kirim_ke_gemini($url_agent1_sql, $prompt_sql);
    if (isset($response_sql['error'])) {
        echo json_encode(['jawaban' => '🚨 Error Agen 1 (Gemini): ' . ($response_sql['error']['message'] ?? 'API Ditolak')]);
        exit;
    }
    $query_sql = trim($response_sql['candidates'][0]['content']['parts'][0]['text'] ?? '');
}

$query_sql = trim(str_replace(['```sql', '```'], '', $query_sql));

// ==========================================
// PHP EKSEKUSI DATABASE
// ==========================================
$conn_ai = @mysqli_connect("127.0.0.1", "ai_reader", "rahasia_ai_123", "db_wheelsrent");
if (!$conn_ai) {
    $conn_ai = @mysqli_connect("localhost", "root", "", "db_wheelsrent");
}

if (!$conn_ai) {
    echo json_encode(['jawaban' => '🚨 Gagal terkoneksi ke Database. Detail: ' . mysqli_connect_error()]);
    exit;
}

$hasil_db = @mysqli_query($conn_ai, $query_sql);
$data_mentah = [];
if ($hasil_db && $hasil_db !== true) {
    $data_mentah = mysqli_fetch_all($hasil_db, MYSQLI_ASSOC);
}

// ==========================================
// AGEN 2: SOLUTION ANALYST (ANALISIS & SARAN)
// ==========================================
if (count($data_mentah) > 20) {
    $data_mentah = array_slice($data_mentah, 0, 20);
}
$data_json = json_encode($data_mentah);
$prompt_analyst = "Kamu adalah Pakar Business Intelligence dan Asisten Operasional di WheelsRent.
Tugasmu menganalisis data hasil query database untuk menjawab pertanyaan dari $nama_user (Role: " . strtoupper($role_user) . ").

ATURAN KETAT:
1. LANGSUNG jawab ke intinya. DILARANG KERAS menggunakan salam pembuka, sapaan (seperti 'Terima kasih', 'Halo', 'Baik'), atau salam penutup.
2. Gunakan bahasa Indonesia yang baku, profesional, ringkas, dan mudah dibaca (format angka Rupiah dengan titik, misal Rp 500.000).
3. Jangan pernah berasumsi atau mengarang data jika hasil data kosong ([]), cukup sampaikan bahwa data yang dicari tidak ditemukan saat ini.
4. Jangan gunakan karakter bintang tunggal (*) untuk daftar list, gunakan penomoran angka (1., 2., dst).
5. Catatan pembacaan kolom 'denda_kerusakan': 'jenis_denda' = nominal denda fisik (Rp), 'biaya_denda' = nominal denda terlambat (Rp), 'letak_kerusakan' = total denda keseluruhan (Rp), dan 'foto_bukti' = catatan deskripsi kerusakan.

Pertanyaan Pengguna: '" . $pertanyaan . "'
Data Real-Time dari Database: " . $data_json;

if ($mode_ai === 'ollama_sql_gemini_bi') {
    $res_bi = kirim_ke_gemini($url_agent2_bi, $prompt_analyst);
    if (isset($res_bi['error'])) {
        echo json_encode([
            'jawaban' => '🚨 Error Agen 2 (Gemini): ' . ($res_bi['error']['message'] ?? 'API Ditolak'),
            'query_debug' => $query_sql
        ]);
        exit;
    }
    $jawaban_akhir = trim($res_bi['candidates'][0]['content']['parts'][0]['text'] ?? 'Maaf, Agen 2 gagal memproses analisis.');
} else {
    $response_analyst = kirim_ke_ollama($prompt_analyst, 'llama3.2');
    if (isset($response_analyst['error'])) {
        echo json_encode([
            'jawaban' => '🚨 Error Agen 2 (Ollama): ' . $response_analyst['error']['message'],
            'query_debug' => $query_sql
        ]);
        exit;
    }
    $jawaban_akhir = $response_analyst['response'] ?? 'Maaf, Agen 2 lokal kesulitan memproses solusi.';
}

echo json_encode([
    'jawaban' => $jawaban_akhir, 
    'query_debug' => $query_sql
]);

// ==========================================
// FUNGSI HELPER 1: GOOGLE GEMINI (API CLOUD)
// ==========================================
function kirim_ke_gemini($url, $prompt, $maksimal_coba = 2) {
    $data = ["contents" => [["parts" => [["text" => $prompt]]]]];
    for ($i = 1; $i <= $maksimal_coba; $i++) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $response = curl_exec($ch);
        $curl_err = curl_error($ch);
        curl_close($ch);

        if ($curl_err) return ['error' => ['message' => 'cURL Error: ' . $curl_err]];
        $hasil = json_decode($response, true);
        if (!is_array($hasil)) {
            return ['error' => ['message' => 'Respons Gemini bukan JSON: ' . substr((string)$response, 0, 200)]];
        }
        if (isset($hasil['error']) && strpos(strtolower($hasil['error']['message'] ?? ''), 'high demand') !== false) {
            if ($i < $maksimal_coba) { sleep(2); continue; }
            else { return ['error' => ['message' => 'Server Gemini penuh.']]; }
        }
        return $hasil;
    }
}

// ==========================================
// FUNGSI HELPER 2: OLLAMA (AI LOKAL)
// ==========================================
function kirim_ke_ollama($prompt, $model = 'llama3.2') {
    $url = 'http://localhost:11434/api/generate';
    $data = [
        "model" => $model,
        "prompt" => $prompt,
        "stream" => false,
        "keep_alive" => "30m",
        "options" => [
            "temperature" => 0.2,
            "num_ctx" => 2048,
            "num_predict" => 250
        ]
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    if (defined('CURLOPT_IPRESOLVE') && defined('CURL_IPRESOLVE_V4')) {
        @curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
    }
    curl_setopt($ch, CURLOPT_TIMEOUT, 60);

    $response = curl_exec($ch);
    $curl_err = curl_error($ch);
    curl_close($ch);

    if ($curl_err) {
        return ['error' => ['message' => 'Ollama tidak merespons. Error: ' . $curl_err]];
    }

    $decoded = json_decode($response, true);
    if (!is_array($decoded)) {
        return ['error' => ['message' => 'Respons Ollama bukan JSON: ' . substr((string)$response, 0, 200)]];
    }

    return $decoded;
}
?>