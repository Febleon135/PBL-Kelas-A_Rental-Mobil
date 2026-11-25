    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Wheelsrent</title>
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
      rel="stylesheet" />
    <link rel="stylesheet" href="./assets/css/tailwind.output.css" />
    <script
      src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js"
      defer></script>
    <script src="./assets/js/init-alpine.js"></script>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.3/Chart.min.css" />
    <script
      src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.3/Chart.min.js"
      defer></script>
    <style>
      /* =====================================================================
         1. POLYFILL PADDING, MARGIN, GAP & GRID (TER-PURGE DARI TAILWIND)
         ===================================================================== */
      .p-1\.5 { padding: 0.375rem !important; }
      .p-2\.5 { padding: 0.625rem 0.75rem !important; }
      .px-2\.5 { padding-left: 0.625rem !important; padding-right: 0.625rem !important; }
      .py-0\.5 { padding-top: 0.125rem !important; padding-bottom: 0.125rem !important; }
      .py-1\.5 { padding-top: 0.425rem !important; padding-bottom: 0.425rem !important; }
      .py-2\.5 { padding-top: 0.625rem !important; padding-bottom: 0.625rem !important; }
      .pl-3 { padding-left: 0.75rem !important; }
      .pr-3 { padding-right: 0.75rem !important; }
      .pl-10 { padding-left: 2.5rem !important; }
      .pr-12 { padding-right: 3rem !important; }
      .pt-2 { padding-top: 0.5rem !important; }
      .pt-4 { padding-top: 1rem !important; }
      .pt-5 { padding-top: 1.25rem !important; }
      .pt-6 { padding-top: 1.5rem !important; }
      .pb-2 { padding-bottom: 0.5rem !important; }
      .pb-3 { padding-bottom: 0.75rem !important; }
      .pb-4 { padding-bottom: 1rem !important; }

      .mt-0\.5 { margin-top: 0.125rem !important; }
      .mt-1\.5 { margin-top: 0.375rem !important; }
      .mb-1 { margin-bottom: 0.25rem !important; }
      .mb-1\.5 { margin-bottom: 0.375rem !important; }
      .mb-3 { margin-bottom: 0.75rem !important; }
      .mb-5 { margin-bottom: 1.25rem !important; }
      .mb-10 { margin-bottom: 2.5rem !important; }
      .mb-12 { margin-bottom: 3rem !important; }

      .gap-1 { gap: 0.25rem !important; }
      .gap-1\.5 { gap: 0.375rem !important; }
      .gap-2 { gap: 0.5rem !important; }
      .gap-2\.5 { gap: 0.625rem !important; }
      .gap-3 { gap: 0.75rem !important; }
      .gap-4 { gap: 1rem !important; }
      .gap-6 { gap: 1.5rem !important; }
      .gap-8 { gap: 2rem !important; }

      .space-y-2 > :not([hidden]) ~ :not([hidden]) { margin-top: 0.5rem !important; }
      .space-y-3 > :not([hidden]) ~ :not([hidden]) { margin-top: 0.75rem !important; }
      .space-y-3\.5 > :not([hidden]) ~ :not([hidden]) { margin-top: 0.875rem !important; }
      .space-y-4 > :not([hidden]) ~ :not([hidden]) { margin-top: 1rem !important; }
      .space-y-5 > :not([hidden]) ~ :not([hidden]) { margin-top: 1.25rem !important; }
      .space-y-6 > :not([hidden]) ~ :not([hidden]) { margin-top: 1.5rem !important; }
      .space-x-1 > :not([hidden]) ~ :not([hidden]) { margin-left: 0.25rem !important; }
      .space-x-2 > :not([hidden]) ~ :not([hidden]) { margin-left: 0.5rem !important; }
      .space-x-3 > :not([hidden]) ~ :not([hidden]) { margin-left: 0.75rem !important; }

      .w-3\.5 { width: 0.875rem !important; }
      .h-3\.5 { height: 0.875rem !important; }
      .w-7 { width: 1.75rem !important; }
      .h-7 { height: 1.75rem !important; }
      .w-16 { width: 4rem !important; }
      .h-16 { height: 4rem !important; }
      .w-24 { width: 6rem !important; }
      .w-32 { width: 8rem !important; }
      .w-36 { width: 9rem !important; }
      .w-40 { width: 10rem !important; }
      .w-48 { width: 12rem !important; }
      .max-w-md { max-width: 28rem !important; }
      .max-w-lg { max-width: 32rem !important; }
      .max-w-2xl { max-width: 42rem !important; }
      .max-w-4xl { max-width: 56rem !important; }

      .rounded-xl { border-radius: 0.75rem !important; }
      .rounded-2xl { border-radius: 1rem !important; }
      .text-\[9px\] { font-size: 9px !important; }
      .text-\[10px\] { font-size: 10px !important; }
      .text-\[11px\] { font-size: 11px !important; }

      @media (min-width: 768px) {
        .md\:grid-cols-2 { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
        .md\:grid-cols-3 { grid-template-columns: repeat(3, minmax(0, 1fr)) !important; }
        .md\:grid-cols-4 { grid-template-columns: repeat(4, minmax(0, 1fr)) !important; }
        .md\:grid-cols-12 { grid-template-columns: repeat(12, minmax(0, 1fr)) !important; }
        .md\:col-span-1 { grid-column: span 1 / span 1 !important; }
        .md\:col-span-2 { grid-column: span 2 / span 2 !important; }
        .md\:col-span-4 { grid-column: span 4 / span 4 !important; }
        .md\:col-span-8 { grid-column: span 8 / span 8 !important; }
      }

      /* =====================================================================
         2. STANDARISASI UKURAN FORM INPUT, SELECT & TOMBOL AGAR TIDAK KURUS
         ===================================================================== */
      input[type="text"],
      input[type="number"],
      input[type="date"],
      input[type="password"],
      select,
      .form-input,
      .form-select {
        min-height: 40px;
        padding-top: 0.5rem;
        padding-bottom: 0.5rem;
        padding-left: 0.75rem;
        padding-right: 0.75rem;
        line-height: 1.4;
      }

      textarea.form-input,
      textarea {
        padding: 0.625rem 0.75rem;
        line-height: 1.5;
      }

      /* Input file lebih rapi */
      input[type="file"] {
        padding: 0.35rem 0.5rem;
        font-size: 0.8125rem;
      }

      /* =====================================================================
         3. POLYFILL WARNA LIGHT & DARK MODE
         ===================================================================== */
      .bg-amber-50 { background-color: #fffbeb; }
      .bg-amber-100 { background-color: #fef3c7; }
      .border-amber-100 { border-color: #fef3c7; }
      .text-amber-500 { color: #f59e0b; }
      .text-amber-600 { color: #d97706; }
      .text-amber-700 { color: #b45309; }
      .text-amber-800 { color: #92400e; }
      .bg-amber-500 { background-color: #f59e0b; }
      .bg-amber-600 { background-color: #d97706; }
      .hover\:bg-amber-200:hover { background-color: #fde68a; }
      .hover\:bg-amber-700:hover { background-color: #b45309; }

      .bg-yellow-100 { background-color: #fef9c3; }
      .text-yellow-700 { color: #a16207; }
      .bg-yellow-500 { background-color: #eab308; }
      .bg-yellow-600 { background-color: #ca8a04; }

      .bg-purple-50 { background-color: #faf5ff; }
      .border-purple-100 { border-color: #f3e8ff; }

      /* Dark Mode Background & Text Overrides */
      .theme-dark .dark\:bg-purple-600 { background-color: #7e3af2 !important; }
      .theme-dark .dark\:bg-purple-900,
      .theme-dark .dark\:bg-purple-900\/50,
      .theme-dark .dark\:bg-purple-900\/60 { background-color: rgba(88, 28, 135, 0.5) !important; }
      .theme-dark .dark\:text-purple-100 { color: #f3e8ff !important; }
      .theme-dark .dark\:border-purple-900 { border-color: rgba(88, 28, 135, 0.7) !important; }

      .theme-dark .dark\:bg-blue-600,
      .theme-dark .dark\:bg-blue-700 { background-color: #1d4ed8 !important; }
      .theme-dark .dark\:bg-blue-900,
      .theme-dark .dark\:bg-blue-900\/40,
      .theme-dark .dark\:bg-blue-900\/50 { background-color: rgba(30, 58, 138, 0.5) !important; }
      .theme-dark .dark\:text-blue-200,
      .theme-dark .dark\:text-blue-300,
      .theme-dark .dark\:text-blue-400 { color: #60a5fa !important; }

      .theme-dark .dark\:bg-green-600,
      .theme-dark .dark\:bg-green-700 { background-color: #047857 !important; }
      .theme-dark .dark\:bg-green-900\/20,
      .theme-dark .dark\:bg-green-900\/40,
      .theme-dark .dark\:bg-green-900\/50 { background-color: rgba(6, 78, 59, 0.45) !important; }
      .theme-dark .dark\:text-green-300 { color: #6ee7b7 !important; }

      .theme-dark .dark\:bg-red-600,
      .theme-dark .dark\:bg-red-700 { background-color: #b91c1c !important; }
      .theme-dark .dark\:bg-red-900\/20,
      .theme-dark .dark\:bg-red-900\/50 { background-color: rgba(127, 29, 29, 0.45) !important; }
      .theme-dark .dark\:text-red-300 { color: #fca5a5 !important; }

      .theme-dark .dark\:bg-yellow-600,
      .theme-dark .dark\:bg-amber-600 { background-color: #d97706 !important; }
      .theme-dark .dark\:bg-amber-900,
      .theme-dark .dark\:bg-amber-900\/40,
      .theme-dark .dark\:bg-amber-900\/50 { background-color: rgba(120, 53, 15, 0.5) !important; }
      .theme-dark .dark\:text-yellow-100,
      .theme-dark .dark\:text-amber-300,
      .theme-dark .dark\:text-amber-400,
      .theme-dark .dark\:text-amber-500 { color: #fbbf24 !important; }

      .theme-dark .dark\:bg-orange-900\/50 { background-color: rgba(124, 45, 18, 0.5) !important; }
      .theme-dark .dark\:text-orange-400 { color: #fb923c !important; }

      .theme-dark .dark\:bg-teal-700 { background-color: #0f766e !important; }
      .theme-dark .dark\:bg-teal-900\/40,
      .theme-dark .dark\:bg-teal-900\/50 { background-color: rgba(19, 78, 74, 0.5) !important; }
      .theme-dark .dark\:text-teal-400 { color: #2dd4bf !important; }

      .theme-dark .dark\:bg-gray-600 { background-color: #4b5563 !important; }
      .theme-dark .dark\:text-gray-500 { color: #9ca3af !important; }
      .theme-dark .dark\:hover\:bg-gray-900\/50:hover,
      .theme-dark .dark\:hover\:bg-gray-900:hover { background-color: rgba(17, 24, 39, 0.55) !important; }
    </style>
