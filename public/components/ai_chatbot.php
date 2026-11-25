<?php
// public/components/ai_chatbot.php
$role_chat = $_SESSION['role'] ?? 'staff';
?>
<!-- ==========================================
     TOMBOL & CHATBOX AI ASSISTANT 
     ========================================== -->
<div x-data="chatBot()" class="fixed" style="bottom: 1.5rem; right: 1.5rem; z-index: 9999;">

  <!-- Tombol Trigger AI (Pill / Floating Modern Button) -->
  <button
    @click="open = !open"
    type="button"
    title="Buka Asisten AI WheelsRent"
    class="focus:outline-none transition-all duration-200"
    style="
      background: linear-gradient(135deg, #7e3af2 0%, #6c2bd9 100%);
      color: #ffffff;
      border-radius: 9999px;
      padding: 10px 18px 10px 14px;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      box-shadow: 0 10px 25px -5px rgba(126, 58, 242, 0.5), 0 4px 10px -2px rgba(0, 0, 0, 0.15);
      border: 2px solid rgba(255, 255, 255, 0.25);
      cursor: pointer;
    "
    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 14px 28px -5px rgba(126, 58, 242, 0.65), 0 6px 12px -2px rgba(0, 0, 0, 0.2)';"
    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 25px -5px rgba(126, 58, 242, 0.5), 0 4px 10px -2px rgba(0, 0, 0, 0.15)';">

    <!-- Lingkaran Ikon AI Sparkles -->
    <span style="
      width: 32px;
      height: 32px;
      border-radius: 9999px;
      background-color: rgba(255, 255, 255, 0.18);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      position: relative;
    ">
      <svg x-show="!open" style="width: 18px; height: 18px; flex-shrink: 0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
      </svg>
      <svg x-show="open" style="width: 18px; height: 18px; flex-shrink: 0; display: none;" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
      </svg>
      <span style="
        position: absolute;
        top: -1px;
        right: -1px;
        width: 9px;
        height: 9px;
        background-color: #10b981;
        border: 2px solid #6c2bd9;
        border-radius: 9999px;
      "></span>
    </span>

    <!-- Label Teks -->
    <span style="display: flex; flex-direction: column; text-align: left; line-height: 1.15;">
      <span style="font-size: 12px; font-weight: 800; letter-spacing: 0.02em;">Tanya AI</span>
      <span style="font-size: 9px; font-weight: 500; opacity: 0.85;">Asisten Operasional</span>
    </span>
  </button>

  <!-- Jendela Chatbox -->
  <div
    x-show="open"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 transform scale-95"
    x-transition:enter-end="opacity-100 transform scale-100"
    @click.away="open = false"
    class="absolute bg-white dark:bg-gray-800 rounded-xl shadow-2xl border border-gray-200 dark:border-gray-700 flex flex-col overflow-hidden"
    style="bottom: 68px; right: 0; width: 370px; height: 510px; display: none;">

    <!-- Header -->
    <div class="px-4 py-3 text-white flex justify-between items-center" style="background: linear-gradient(135deg, #7e3af2 0%, #5b21b6 100%);">
      <div class="flex items-center gap-2.5">
        <div style="width: 34px; height: 34px; border-radius: 10px; background-color: rgba(255,255,255,0.18); display: flex; align-items: center; justify-content: center;">
          <svg style="width: 19px; height: 19px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
          </svg>
        </div>
        <div>
          <span class="block text-sm font-bold leading-tight">WheelsRent AI</span>
          <span class="flex items-center gap-1 text-[10px] font-medium opacity-85 mt-0.5">
        </div>
      </div>
      <button @click="open = false" class="text-white hover:text-gray-200 focus:outline-none p-1 rounded-lg" style="background-color: rgba(255,255,255,0.12);" title="Tutup">
        <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>
    </div>

    <!-- Area Obrolan -->
    <div class="flex-1 p-4 overflow-y-auto bg-gray-50 dark:bg-gray-900 space-y-3" id="chat-container">
      <div class="p-3 rounded-lg text-xs self-start inline-block shadow-sm leading-relaxed bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 border border-gray-200 dark:border-gray-700">
        Halo <strong class="text-purple-600 dark:text-purple-400"><?php echo htmlspecialchars($_SESSION['nama_pengguna'] ?? 'Rekan'); ?></strong>! 👋 Saya kopilot operasional AI WheelsRent. Pilih pintasan di bawah atau ketik pertanyaanmu:
      </div>

      <!-- Quick Prompt Chips (Design Thinking UX Shortcut) -->
      <div style="display: flex; flex-wrap: wrap; gap: 6px; padding-top: 2px;">
        <?php if ($role_chat === 'owner' || $role_chat === 'admin'): ?>
          <button type="button" @click="kirimCepat('Berapa total omzet dari transaksi selesai dan total denda saat ini?')" class="px-2.5 py-1 text-[11px] font-semibold bg-purple-100 text-purple-700 dark:bg-gray-800 dark:text-purple-300 rounded-full hover:bg-purple-200 transition-colors border border-purple-200 dark:border-gray-700">
            📊 Ringkasan Omzet & Denda
          </button>
        <?php endif; ?>
        <button type="button" @click="kirimCepat('Tampilkan daftar mobil yang berstatus Tersedia beserta harga sewanya')" class="px-2.5 py-1 text-[11px] font-semibold bg-blue-100 text-blue-700 dark:bg-gray-800 dark:text-blue-300 rounded-full hover:bg-blue-200 transition-colors border border-blue-200 dark:border-gray-700">
          🚗 Cek Unit Tersedia
        </button>
        <button type="button" @click="kirimCepat('Tampilkan mobil yang sedang dalam proses maintenance beserta keterangannya')" class="px-2.5 py-1 text-[11px] font-semibold bg-orange-100 text-orange-700 dark:bg-gray-800 dark:text-orange-400 rounded-full hover:bg-orange-200 transition-colors border border-orange-200 dark:border-gray-700">
          🔧 Status Maintenance
        </button>
        <button type="button" @click="kirimCepat('Siapa saja pelanggan yang sedang menyewa mobil dan kapan tanggal kembalinya?')" class="px-2.5 py-1 text-[11px] font-semibold bg-green-100 text-green-700 dark:bg-gray-800 dark:text-green-300 rounded-full hover:bg-green-200 transition-colors border border-green-200 dark:border-gray-700">
          ⏰ Jadwal Sewa Aktif
        </button>
      </div>

      <template x-for="(chat, index) in riwayat" :key="index">
        <div :class="chat.role === 'user' ? 'text-right' : 'text-left'">
          <div
            :class="chat.role === 'user' ? 'text-white' : 'bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 border border-gray-200 dark:border-gray-700'"
            class="p-3 rounded-lg text-xs inline-block text-left shadow-sm leading-relaxed"
            :style="chat.role === 'user' ? 'background-color: #7e3af2; max-width: 86%;' : 'max-width: 88%;'">
            <span x-html="chat.text"></span>
          </div>
        </div>
      </template>

      <div x-show="loading" class="text-left" style="display: none;">
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-500 dark:text-gray-300 p-3 rounded-lg text-xs inline-flex items-center gap-2 italic shadow-sm">
          <svg class="animate-spin text-purple-600" style="width: 15px; height: 15px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          <span>Sedang menganalisis database...</span>
        </div>
      </div>
    </div>

    <!-- Input Box -->
    <div class="p-3 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 flex items-end gap-2">
      <textarea
        x-model="pesan"
        @keydown="handleKeydown($event)"
        @input="autoResize($event)"
        placeholder="Ketik pertanyaan operasional..."
        class="flex-1 p-2 text-xs border rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none focus:border-purple-400 transition-all"
        style="border-color: #d1d5db; resize: none; overflow-y: hidden; max-height: 100px; line-height: 1.4;"
        rows="1"></textarea>

      <button
        @click="kirimPesan"
        :disabled="loading || pesan === ''"
        class="text-white px-3 py-2 rounded-lg disabled:opacity-50 text-xs font-bold shadow-sm transition-all flex items-center justify-center"
        style="background-color: #7e3af2; height: 34px;">
        Kirim
      </button>
    </div>
  </div>

</div>

<!-- Alpine JS Logic untuk AI -->
<script>
  function chatBot() {
    return {
      open: false,
      pesan: '',
      riwayat: [],
      loading: false,

      autoResize(event) {
        event.target.style.height = 'auto';
        event.target.style.height = (event.target.scrollHeight) + 'px';
      },

      handleKeydown(event) {
        if (event.key === 'Enter' && !event.shiftKey) {
          event.preventDefault();
          this.kirimPesan();
          setTimeout(() => {
            event.target.style.height = 'auto';
          }, 10);
        }
      },

      kirimCepat(teksPrompt) {
        if (this.loading) return;
        this.pesan = teksPrompt;
        this.kirimPesan();
      },

      kirimPesan() {
        if (this.pesan.trim() === '') return;
        let currentMsg = this.pesan;
        this.riwayat.push({
          role: 'user',
          text: currentMsg
        });
        this.pesan = '';
        this.loading = true;

        setTimeout(() => {
          let box = document.getElementById('chat-container');
          if (box) box.scrollTop = box.scrollHeight;
        }, 100);

        let formData = new FormData();
        formData.append('pertanyaan', currentMsg);

        fetch('api_ai.php', {
            method: 'POST',
            body: formData
          })
          .then(res => res.json())
          .then(data => {
            let jawabanAI = data.jawaban || 'Pesan kosong diterima dari server.';
            jawabanAI = jawabanAI.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
            jawabanAI = jawabanAI.replace(/\*(.*?)\*/g, '<em>$1</em>');
            jawabanAI = jawabanAI.replace(/^\* /gm, '&bull; ');
            jawabanAI = jawabanAI.replace(/(?:\r\n|\r|\n)/g, '<br>');

            this.riwayat.push({
              role: 'ai',
              text: jawabanAI
            });

            this.loading = false;
            setTimeout(() => {
              let box = document.getElementById('chat-container');
              if (box) box.scrollTop = box.scrollHeight;
            }, 100);
          })
          .catch(err => {
            this.riwayat.push({
              role: 'ai',
              text: 'Koneksi API Error. Pastikan file api_ai.php berjalan.'
            });
            this.loading = false;
          });
      }
    }
  }
</script>
