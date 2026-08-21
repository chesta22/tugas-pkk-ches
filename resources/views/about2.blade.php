<!DOCTYPE html>
<html lang="en" class="h-full bg-neutral-950 text-neutral-200">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  @vite('resources/css/app.css')
  <title>ICA Network — Dossier Agent 47</title>
</head>

<body class="h-full bg-neutral-950 font-sans antialiased selection:bg-red-600 selection:text-white">

  <div class="min-h-full">
    <!-- Navbar Stealth (Dark / Red Accent) -->
    <nav x-data="{ isOpenMobile: false, isOpenProfile: false }" class="sticky top-0 z-50 border-b border-neutral-800/80 bg-neutral-900/90 backdrop-blur-md">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">

          <!-- Logo & Desktop Navigation -->
          <div class="flex items-center">
            <div class="shrink-0 flex items-center space-x-3">
              <img src="{{ asset('foto/hitman2.png') }}" alt="ICA Logo" class="size-9 drop-shadow-[0_0_8px_rgba(220,38,38,0.5)]" />
              <span class="font-mono text-xs tracking-widest text-neutral-400 hidden sm:inline-block">ICA // NET</span>
            </div>
            <div class="hidden md:block">
              <div class="ml-10 flex items-baseline space-x-2 font-mono text-sm uppercase tracking-wider">
                     <a href="/home2" class="block rounded-md bg-red-950/80 border border-red-800/60 px-3 py-2 text-red-400">Home</a>
          <a href="/about2" class="block rounded-md px-3 py-2 text-neutral-300 hover:bg-neutral-800">About</a>
          <a href="/contact2" class="block rounded-md px-3 py-2 text-neutral-300 hover:bg-neutral-800">Contact</a>
          <a href="/blog2" class="block rounded-md px-3 py-2 text-neutral-300 hover:bg-neutral-800">Blog</a>
          <a href="#" class="block rounded-md px-3 py-2 text-neutral-300 hover:bg-neutral-800">Alviansu</a>
              </div>
            </div>
          </div>

          <!-- Desktop Right Menu -->
          <div class="hidden md:block">
            <div class="ml-4 flex items-center md:ml-6">
              <!-- Security Clearance -->
              <div class="flex items-center space-x-2 mr-4 px-2.5 py-1 rounded-full bg-red-950/40 border border-red-800/40 text-[11px] font-mono text-red-400">
                <span class="size-2 rounded-full bg-red-600 animate-pulse"></span>
                <span>DOSSIER ACCESS: GRANTED</span>
              </div>

              <!-- Notifications -->
              <button type="button" class="relative rounded-full bg-neutral-900 p-2 text-neutral-400 hover:text-white hover:bg-neutral-800 focus:outline-none transition-colors border border-neutral-800">
                <span class="sr-only">View notifications</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="size-5">
                  <path d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>

              <!-- Profile Dropdown -->
              <div class="relative ml-3">
                <button @click="isOpenProfile = !isOpenProfile" type="button" class="relative flex items-center rounded-full bg-neutral-900 ring-2 ring-red-900/40 hover:ring-red-600 focus:outline-none transition-all">
                  <img src="{{ asset('foto/images.jpg') }}" alt="" class="size-8 rounded-full object-cover" />
                </button>

                <div
                  x-show="isOpenProfile"
                  @click.away="isOpenProfile = false"
                  x-transition:enter="transition ease-out duration-100"
                  x-transition:enter-start="transform opacity-0 scale-95"
                  x-transition:enter-end="transform opacity-100 scale-100"
                  x-transition:leave="transition ease-in duration-75"
                  x-transition:leave-start="transform opacity-100 scale-100"
                  x-transition:leave-end="transform opacity-0 scale-95"
                  class="absolute right-0 z-10 mt-2 w-52 origin-top-right rounded-lg border border-neutral-800 bg-neutral-900 py-1 shadow-2xl focus:outline-none font-mono text-xs">
                  <div class="px-4 py-2 border-b border-neutral-800 text-neutral-400">
                    LOGGED IN AS:<br><span class="text-white font-bold">CHESTA M.</span>
                  </div>
                  <a href="#" class="block px-4 py-2 text-neutral-300 hover:bg-neutral-800 hover:text-red-400">Profil Kamu</a>
                  <a href="#" class="block px-4 py-2 text-neutral-300 hover:bg-neutral-800 hover:text-red-400">Pengaturan</a>
                  <a href="#" class="block px-4 py-2 text-red-500 hover:bg-red-950/50">Sign Out</a>
                </div>
              </div>
            </div>
          </div>

          <!-- Tombol Mobile Hamburger -->
          <div class="-mr-2 flex md:hidden">
            <button @click="isOpenMobile = !isOpenMobile" type="button" class="inline-flex items-center justify-center rounded-md bg-neutral-900 p-2 text-neutral-400 hover:bg-neutral-800 hover:text-white focus:outline-none border border-neutral-800">
              <span class="sr-only">Open main menu</span>
              <svg x-show="!isOpenMobile" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="size-6">
                <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
              <svg x-show="isOpenMobile" style="display: none;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="size-6">
                <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </button>
          </div>

        </div>
      </div>

      <!-- Menu Mobile -->
      <div x-show="isOpenMobile" style="display: none;" class="md:hidden border-b border-neutral-800 bg-neutral-900 font-mono text-sm">
        <div class="space-y-1 px-2 pt-2 pb-3 uppercase">
                  <a href="/home2" class="block rounded-md bg-red-950/80 border border-red-800/60 px-3 py-2 text-red-400">Home</a>
          <a href="/about2" class="block rounded-md px-3 py-2 text-neutral-300 hover:bg-neutral-800">About</a>
          <a href="/contact2" class="block rounded-md px-3 py-2 text-neutral-300 hover:bg-neutral-800">Contact</a>
          <a href="/blog2" class="block rounded-md px-3 py-2 text-neutral-300 hover:bg-neutral-800">Blog</a>
          <a href="#" class="block rounded-md px-3 py-2 text-neutral-300 hover:bg-neutral-800">Alviansu</a>
        </div>
        <div class="border-t border-neutral-800 pt-4 pb-3">
          <div class="flex items-center px-5">
            <div class="shrink-0">
              <img src="{{ asset('foto/images.jpg') }}" alt="" class="size-10 rounded-full object-cover ring-2 ring-red-900" />
            </div>
            <div class="ml-3">
              <div class="text-base font-medium text-white">Chesta Mahardika</div>
              <div class="text-xs font-mono text-neutral-500">chesta@ica-net.org</div>
            </div>
          </div>
          <div class="mt-3 space-y-1 px-2 uppercase text-xs">
            <a href="#" class="block rounded-md px-3 py-2 text-neutral-400 hover:bg-neutral-800 hover:text-white">Profil Kamu</a>
            <a href="#" class="block rounded-md px-3 py-2 text-neutral-400 hover:bg-neutral-800 hover:text-white">Pengaturan</a>
            <a href="#" class="block rounded-md px-3 py-2 text-red-500 hover:bg-neutral-800">Sign out</a>
          </div>
        </div>
      </div>
    </nav>

    <!-- Header Halaman -->
    <header class="border-b border-neutral-800/60 bg-neutral-900/40">
      <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 flex items-center justify-between">
        <div>
          <span class="font-mono text-xs uppercase tracking-widest text-red-500">// Personal Profile</span>
          <h1 class="text-3xl font-extrabold tracking-wider text-white uppercase mt-1">Agent Dossier</h1>
        </div>
        <div class="hidden sm:block text-right font-mono text-xs text-neutral-500">
          <p>SUBJECT: <span class="text-white font-bold">AGENT 47</span></p>
          <p>BARCODE: <span class="text-red-500 font-bold">640509-040147</span></p>
        </div>
      </div>
    </header>

    <!-- Isi Konten Utama -->
    <main class="py-10">
      <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 space-y-10">

        <!-- Header Profile Card (Foto + General Info) -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center rounded-2xl border border-neutral-800 bg-neutral-900/40 p-6 md:p-8 backdrop-blur-sm shadow-2xl">
          <div class="md:col-span-4 flex justify-center">
            <div class="relative group overflow-hidden rounded-xl border-2 border-red-900/60 shadow-[0_0_20px_rgba(220,38,38,0.2)]">
              <img src="{{ asset('foto/images.jpg') }}" alt="Agent 47" class="w-64 h-80 object-cover rounded-lg transition-transform duration-500 group-hover:scale-105" />
              <div class="absolute inset-0 bg-gradient-to-t from-neutral-950 via-transparent to-transparent"></div>
              <div class="absolute bottom-3 left-3 right-3 text-center font-mono text-xs bg-black/80 py-1.5 rounded border border-neutral-800 text-red-400 tracking-widest uppercase">
                "I am Agent 47"
              </div>
            </div>
          </div>

          <div class="md:col-span-8 space-y-5">
            <div>
              <span class="inline-block px-3 py-1 bg-red-950 text-red-400 border border-red-800/60 text-xs font-mono rounded tracking-widest uppercase mb-2">
                Classified Dossier
              </span>
              <h2 class="text-3xl font-extrabold text-white tracking-wide">[ CLASSIFIED DOSSIER ] — AGENT 47</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 font-mono text-xs bg-black/60 p-4 rounded-xl border border-neutral-800">
              <div>
                <span class="text-neutral-500">PROFIL OPERASIONAL:</span>
                <p class="text-neutral-200 font-sans text-sm font-semibold mt-0.5">Spesialis Eksekusi Taktis, Analisis Risiko & Logistics Specialist</p>
              </div>
              <div>
                <span class="text-neutral-500">STATUS OPERASIONAL:</span>
                <p class="text-emerald-400 font-sans text-sm font-semibold mt-0.5">AKTIF / UNTRACEABLE</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Section 1: Tentang Saya -->
        <section class="rounded-xl border border-neutral-800 bg-neutral-900/30 p-6 md:p-8 space-y-3">
          <h2 class="text-xl font-mono font-bold text-red-500 uppercase tracking-wider flex items-center gap-2">
            <span class="inline-block size-2 bg-red-600"></span>
            // Tentang Saya
          </h2>
          <p class="text-neutral-300 leading-relaxed text-base">
            Saya adalah seorang <strong class="text-white">profesional independen</strong> yang bergerak di bidang eksekusi taktis, analisis risiko, dan penyelesaian masalah tingkat tinggi secara global. Beroperasi di bawah naungan kerahasiaan mutlak, seluruh jejak langkah didesain dengan satu filosofi utama: <em class="text-red-400 font-serif">"Efisiensi tanpa jejak, ketepatan tanpa kompromi."</em>
          </p>
        </section>

        <!-- Section 2: Pendekatan Kerja -->
        <section class="rounded-xl border border-neutral-800 bg-neutral-900/30 p-6 md:p-8 space-y-4">
          <h2 class="text-xl font-mono font-bold text-red-500 uppercase tracking-wider flex items-center gap-2">
            <span class="inline-block size-2 bg-red-600"></span>
            // Pendekatan Kerja
          </h2>
          <p class="text-neutral-300">
            Setiap tantangan dieksekusi dengan kalkulasi matematis yang matang dan metodis melalui standar berikut:
          </p>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
            <div class="p-4 rounded-lg bg-black/50 border border-neutral-800 space-y-1">
              <h3 class="font-bold text-white text-sm">Infiltrasi & Adaptasi</h3>
              <p class="text-neutral-400 text-xs leading-relaxed">Menyusup ke lingkungan berisiko tinggi tanpa memicu kecurigaan sedikit pun.</p>
            </div>
            <div class="p-4 rounded-lg bg-black/50 border border-neutral-800 space-y-1">
              <h3 class="font-bold text-white text-sm">Integrasi Protokol</h3>
              <p class="text-neutral-400 text-xs leading-relaxed">Mampu berbaur secara instan dengan protokol keamanan setempat.</p>
            </div>
            <div class="p-4 rounded-lg bg-black/50 border border-neutral-800 space-y-1">
              <h3 class="font-bold text-white text-sm">Presisi Eksekusi</h3>
              <p class="text-neutral-400 text-xs leading-relaxed">Menyelesaikan target operasi tanpa merusak atau mengganggu dinamika sekitar.</p>
            </div>
          </div>
        </section>

        <!-- Section 3: Metode Operasional -->
        <section class="rounded-xl border border-neutral-800 bg-neutral-900/30 p-6 md:p-8 space-y-3">
          <h2 class="text-xl font-mono font-bold text-red-500 uppercase tracking-wider flex items-center gap-2">
            <span class="inline-block size-2 bg-red-600"></span>
            // Metode Operasional
          </h2>
          <p class="text-neutral-300 leading-relaxed">
            Fokus utama saya adalah <strong class="text-white">keheningan dan efisiensi mutlak</strong>.
          </p>
          <p class="text-neutral-300 leading-relaxed">
            Mengutamakan hasil yang tampak natural—sering kali direkayasa sebagai insiden tak terduga—serta meminimalkan dampak yang tidak perlu (<em class="text-white">Zero Collateral Damage</em>) adalah standar tertinggi dan tidak ternegosiasi dalam setiap proyek yang saya tangani.
          </p>
        </section>

        <!-- Section 4: Jaringan & Kontak -->
        <section class="rounded-xl border border-neutral-800 bg-neutral-900/30 p-6 md:p-8 space-y-3">
          <h2 class="text-xl font-mono font-bold text-red-500 uppercase tracking-wider flex items-center gap-2">
            <span class="inline-block size-2 bg-red-600"></span>
            // Jaringan & Kontak
          </h2>
          <p class="text-neutral-300 leading-relaxed">
            Beroperasi secara mandiri di seluruh belahan dunia dengan dukungan intelijen terenkripsi dari pihak tepercaya (<strong class="text-white">ICA / Strategic Operational Handler</strong>).
          </p>
          <div class="p-4 rounded-lg bg-red-950/30 border border-red-900/50 text-sm text-neutral-300 font-mono">
            <span class="text-red-400 font-bold uppercase">[ PEMBERITAHUAN ]</span><br>
            Komunikasi dan penawaran kontrak hanya diterima melalui saluran komunikasi khusus yang terenkripsi secara ketat. Tidak menerima kueri publik.
          </div>
        </section>

        <!-- Footer / Quote Banner -->
        <div class="border-t border-neutral-800 pt-8 text-center font-serif italic text-neutral-400 text-base">
          "Sesuatu yang dikerjakan dengan sempurna tidak akan meninggalkan jejak bahwa itu pernah terjadi."
        </div>

      </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-neutral-800/80 bg-neutral-900/60 py-6 font-mono text-xs text-neutral-500">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-4">
        <p>&copy; INTERNATIONAL CONTRACT AGENCY. ALL RIGHTS RESERVED.</p>
        <p class="text-neutral-400">STATUS: <span class="text-red-500">CLASSIFIED</span></p>
      </div>
    </footer>
  </div>

</body>

</html>