<!DOCTYPE html>
<html lang="en" class="h-full bg-neutral-950 text-neutral-200">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  @vite('resources/css/app.css')
  <title>ICA Network — Secure Transmission Channels</title>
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
              <!-- Security Channel Status -->
              <div class="flex items-center space-x-2 mr-4 px-2.5 py-1 rounded-full bg-emerald-950/50 border border-emerald-800/40 text-[11px] font-mono text-emerald-400">
                <span class="size-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>SIGNAL: ENCRYPTED</span>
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
          <span class="font-mono text-xs uppercase tracking-widest text-red-500">// Relay Infrastructure</span>
          <h1 class="text-3xl font-extrabold tracking-wider text-white uppercase mt-1">Encrypted Channels</h1>
        </div>
        <div class="hidden sm:block text-right font-mono text-xs text-neutral-500">
          <p>PROTOCOL: <span class="text-white font-bold">RSA-4096 / P2P</span></p>
          <p>DIRECTORATE: <span class="text-red-500 font-bold">ICA-DISPATCH</span></p>
        </div>
      </div>
    </header>

    <!-- Isi Konten Utama -->
    <main class="py-10">
      <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 space-y-10">

        <!-- Banner & Deskripsi Utama -->
        <section class="rounded-xl border border-neutral-800 bg-neutral-900/30 p-6 md:p-8 backdrop-blur-sm shadow-xl space-y-6">
          <div class="flex items-center gap-2 font-mono text-xs text-red-500 uppercase tracking-wider">
            <span class="inline-block size-2 bg-red-600 animate-ping"></span>
            // Encrypted Transmission & Network Channels
          </div>
          
          <p class="text-neutral-300 leading-relaxed">
            International Contract Agency (ICA) tidak membuka jalur komunikasi terbuka untuk publik. Namun, untuk kepentingan diseminasi informasi intelijen terbatas, deklasifikasi kasus, dan pemantauan visual operasional global, agen dan pihak terotorisasi dapat memantau frekuensi resmi kami melalui saluran terpilih di bawah ini.
          </p>

          <div class="relative group overflow-hidden rounded-xl border border-neutral-800 max-h-80 flex justify-center bg-black">
            <img src="{{ asset('foto/ICA.jpg') }}" alt="Encrypted Communications" class="w-full object-cover opacity-80 group-hover:opacity-100 transition-opacity duration-500" />
            <div class="absolute inset-0 bg-gradient-to-t from-neutral-950 via-transparent to-transparent"></div>
            <div class="absolute bottom-3 left-4 font-mono text-xs text-neutral-400">
              COMMUNICATION RELAY NODE // LOCATION: <span class="text-white font-bold">CLASSIFIED</span>
            </div>
          </div>
        </section>

        <!-- Frekuensi Publik & Media Archives Grid -->
        <div class="space-y-4">
          <h2 class="text-xl font-mono font-bold text-white uppercase tracking-wider flex items-center gap-2">
            <span class="inline-block size-2 bg-red-600"></span>
            Public Frequencies & Media Archives
          </h2>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Channel 1: YouTube -->
            <div class="rounded-xl border border-neutral-800 bg-neutral-900/40 p-6 hover:border-red-900/60 transition-all duration-300 space-y-4 flex flex-col justify-between">
              <div class="space-y-3">
                <div class="flex items-center justify-between">
                  <span class="px-2.5 py-0.5 rounded bg-red-950 text-red-400 border border-red-800/60 font-mono text-xs uppercase">
                    YOUTUBE ARCHIVE
                  </span>
                  <span class="font-mono text-xs text-neutral-500">FEED ID: 01</span>
                </div>
                <h3 class="text-lg font-bold text-white font-mono">
                  <a href="https://www.youtube.com/@SoIchi-xt3sp" target="_blank" class="hover:text-red-400 transition-colors flex items-center gap-2">
                    <code>@ICA_Global_Intel</code>
                    <svg class="size-4 text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                  </a>
                </h3>
                <p class="text-xs font-mono text-red-400/80">[ Visual Operational Logs & Tactical Briefings ]</p>
                <p class="text-neutral-300 text-sm leading-relaxed">
                  Saluran arsip visual terenkripsi yang berisi dokumentasi rekaman operasi pasca-deklasifikasi, analisis taktis lapangan, serta pembekalan strategi penyamaran untuk agen aktif. Seluruh materi dipublikasikan dalam pengawasan ketat Dewan Direksi.
                </p>
              </div>

              <div class="pt-2">
                <a href="https://www.youtube.com/@SoIchi-xt3sp" target="_blank" class="inline-flex items-center justify-center w-full py-2.5 px-4 rounded-lg bg-neutral-800 hover:bg-red-950 hover:text-red-400 border border-neutral-700 hover:border-red-800 text-xs font-mono tracking-wider transition-all uppercase">
                  Access YouTube Frequency
                </a>
              </div>
            </div>

            <!-- Channel 2: TikTok -->
            <div class="rounded-xl border border-neutral-800 bg-neutral-900/40 p-6 hover:border-red-900/60 transition-all duration-300 space-y-4 flex flex-col justify-between">
              <div class="space-y-3">
                <div class="flex items-center justify-between">
                  <span class="px-2.5 py-0.5 rounded bg-neutral-800 text-neutral-300 border border-neutral-700 font-mono text-xs uppercase">
                    TIKTOK FEED
                  </span>
                  <span class="font-mono text-xs text-neutral-500">FEED ID: 02</span>
                </div>
                <h3 class="text-lg font-bold text-white font-mono">
                  <a href="https://www.tiktok.com/@gutsfavsht" target="_blank" class="hover:text-red-400 transition-colors flex items-center gap-2">
                    <code>@ICA_Tactical_Briefs</code>
                    <svg class="size-4 text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                  </a>
                </h3>
                <p class="text-xs font-mono text-neutral-400">[ Rapid Intelligence & Field Surveillance ]</p>
                <p class="text-neutral-300 text-sm leading-relaxed">
                  Frekuensi siaran cepat yang menyajikan pemantauan situasi real-time, protokol analisis risiko berdurasi singkat, serta dokumentasi visual mengenai standar presisi <em class="text-white">Silent Assassin</em> di berbagai penjuru dunia.
                </p>
              </div>

              <div class="pt-2">
                <a href="https://www.tiktok.com/@gutsfavsht" target="_blank" class="inline-flex items-center justify-center w-full py-2.5 px-4 rounded-lg bg-neutral-800 hover:bg-neutral-700 hover:text-white border border-neutral-700 text-xs font-mono tracking-wider transition-all uppercase">
                  Access TikTok Feed
                </a>
              </div>
            </div>

          </div>
        </div>

        <!-- Secure Communication Protocol Box -->
        <section class="rounded-xl border border-red-900/40 bg-gradient-to-r from-red-950/20 via-neutral-900/60 to-neutral-900/60 p-6 md:p-8 space-y-4">
          <h2 class="text-lg font-mono font-bold text-red-400 uppercase tracking-wider flex items-center gap-2">
            // Secure Communication Protocol
          </h2>
          
          <div class="p-4 rounded-lg bg-black/60 border border-neutral-800 text-neutral-300 text-sm leading-relaxed space-y-2">
            <p><strong class="text-red-500 font-mono">[ PEMBERITAHUAN PENTING ]</strong></p>
            <p>
              Media sosial di atas hanya berfungsi sebagai <em class="text-white">jalur komunikasi satu arah</em> (broadcast-only). Pengiriman pesan singkat, komentar publik, atau pengajuan kontrak melalui platform pihak ketiga <strong>tidak akan diproses</strong> demi menjamin kerahasiaan operasional.
            </p>
          </div>

          <p class="text-neutral-300 text-sm leading-relaxed">
            Untuk pengajuan kontrak resmi atau komunikasi tingkat tinggi, silakan akses 
            <a href="#" class="text-red-400 underline decoration-red-600 underline-offset-4 font-mono font-bold hover:text-red-300 transition-colors">
              Terminal Enkripsi Darurat (Emergency Relay Point)
            </a> 
            dengan memasukkan kunci identitas terverifikasi milik Anda pada saluran aman yang telah ditentukan.
          </p>
        </section>

        <!-- Quote Banner Footer -->
        <div class="border-t border-neutral-800 pt-8 text-center font-serif italic text-neutral-400 text-base">
          "Silence is our standard. Absolute discretion is our guarantee."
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