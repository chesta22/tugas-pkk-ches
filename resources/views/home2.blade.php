<!DOCTYPE html>
<html lang="en" class="h-full bg-neutral-950 text-neutral-200">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  @vite('resources/css/app.css')
  <title>ICA Network — Home</title>
</head>

<body class="h-full bg-neutral-950 font-sans antialiased selection:bg-red-600 selection:text-white">

  <div class="min-h-full">
    <!-- Navbar Stealth (Slate / Red Accent) -->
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
              <!-- Status Indicator -->
              <div class="flex items-center space-x-2 mr-4 px-2.5 py-1 rounded-full bg-emerald-950/50 border border-emerald-800/40 text-[11px] font-mono text-emerald-400">
                <span class="size-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>SYSTEM ONLINE</span>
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
          <span class="font-mono text-xs uppercase tracking-widest text-red-500">// Classified Intelligence</span>
          <h1 class="text-3xl font-extrabold tracking-wider text-white uppercase mt-1">International Contract Agency</h1>
        </div>
        <div class="hidden sm:block text-right font-mono text-xs text-neutral-500">
          <p>CLEARANCE: <span class="text-red-500 font-bold">LEVEL 5</span></p>
          <p>ENCRYPTION: <span class="text-neutral-300">AES-256</span></p>
        </div>
      </div>
    </header>

    <!-- Isi Konten Utama -->
    <main class="py-10">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-12">

        <!-- Banner Logo Utama -->
        <div class="relative group overflow-hidden rounded-2xl border border-neutral-800 bg-neutral-900/50 p-6 flex justify-center shadow-2xl">
          <div class="absolute inset-0 bg-gradient-to-r from-red-900/10 via-transparent to-red-900/10 opacity-50"></div>
          <img src="{{ asset('foto/ICA.jpg') }}" alt="ICA Global Banner" class="w-full max-w-lg object-contain rounded-lg transition-transform duration-500 group-hover:scale-105" />
        </div>

        <!-- Section 1: Introduction -->
        <section class="rounded-xl border border-neutral-800 bg-neutral-900/30 p-6 md:p-8 backdrop-blur-sm shadow-xl">
          <h2 class="text-xl font-mono font-bold text-red-500 tracking-wider uppercase mb-4 flex items-center gap-2">
            <span class="inline-block size-2 bg-red-600"></span>
            Overview Operasional
          </h2>
          <p class="text-neutral-300 leading-relaxed text-base">
            <strong class="text-white">International Contract Agency (ICA)</strong> adalah organisasi independen berskala global yang beroperasi di balik bayang-bayang geopolitik dunia. Berdiri sebagai entitas non-pemerintah dengan jangkauan tanpa batas, ICA menyediakan layanan eksekusi strategis, analisis risiko ekstrem, dan penyelesaian konflik tingkat tinggi yang tidak lagi dapat dijangkau oleh hukum konvensional maupun diplomasi terbuka.
          </p>
        </section>

        <!-- Section 2: Filosofi (With Image) -->
        <section class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center rounded-xl border border-neutral-800 bg-neutral-900/30 p-6 md:p-8">
          <div class="md:col-span-5 flex justify-center">
            <div class="relative rounded-lg overflow-hidden border border-red-900/40 shadow-lg group">
              <img src="{{ asset('foto/images.jpg') }}" alt="ICA Operative" class="w-full max-w-sm object-cover rounded-lg transition-transform duration-500 group-hover:scale-105" />
              <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent"></div>
              <span class="absolute bottom-3 left-3 font-mono text-[10px] text-neutral-400 bg-black/80 px-2 py-1 rounded border border-neutral-800">ASSET DESIGNATION: 47</span>
            </div>
          </div>
          <div class="md:col-span-7 space-y-4">
            <span class="font-mono text-xs uppercase text-red-500 tracking-widest">// Core Doctrine</span>
            <h2 class="text-2xl font-bold text-white tracking-wide">FILOSOFI DAN PRINSIP UTAMA</h2>
            <p class="text-neutral-300 leading-relaxed">
              Filosofi fundamental ICA berakar pada tiga pilar tak tergeser: <strong class="text-white">Meritokrasi, Diskresi, dan Kesempurnaan.</strong> Kami percaya bahwa sebuah solusi efektif adalah solusi yang tidak meninggalkan jejak bahwa masalah tersebut pernah ada.
            </p>
            <blockquote class="border-l-2 border-red-600 pl-4 py-1 italic text-neutral-400 font-serif">
              "Seluruh operasi dirancang dengan standar presisi mutlak untuk menjamin nol dampak sampingan (zero collateral damage). Di dalam ekosistem ICA, keberhasilan bukan sekadar target, melainkan satu-satunya standar operasional yang diterima."
            </blockquote>
          </div>
        </section>

        <!-- Section 3: Global Logistics & Map -->
        <section class="space-y-6">
          <div class="border-l-4 border-red-600 pl-4">
            <h2 class="text-xl font-mono font-bold text-white uppercase tracking-wider">Infrastruktur Intelijen & Logistik Global</h2>
            <p class="text-neutral-400 text-sm mt-1">Jaringan komunikasi terenkripsi dan analisis data taktis secara real-time.</p>
          </div>

          <p class="text-neutral-300 leading-relaxed">
            Kekuatan utama ICA terletak pada jaringan logistik dan sistem intelijen terpusat yang mencakup seluruh benua. Melalui divisi pengarah operasional (<em class="text-white">Handler Network</em>) yang berdedikasi, setiap aset lapangan dibekali dengan data peta taktis real-time, peretasan sistem keamanan tingkat lanjut, analisis protokol lokal, hingga jalur evakuasi yang bersih.
          </p>

          <div class="relative rounded-xl border border-neutral-800 overflow-hidden bg-black p-2 group shadow-2xl">
            <img src="{{ asset('foto/map.jpg') }}" alt="Global Operations Map" class="w-full opacity-80 transition-opacity duration-300 group-hover:opacity-100 rounded-lg" />
            <div class="absolute bottom-4 left-4 right-4 bg-neutral-900/90 backdrop-blur border border-neutral-800 p-3 rounded-lg flex justify-between items-center font-mono text-xs text-neutral-400">
              <span>GLOBAL SURVEILLANCE MATRIX</span>
              <span class="text-emerald-400">ACTIVE SATELLITE FEED</span>
            </div>
          </div>
        </section>

        <!-- Section 4: Three Strategic Divisions (Card Grid) -->
        <section class="space-y-6">
          <h2 class="text-xl font-mono font-bold text-red-500 uppercase tracking-wider flex items-center gap-2">
            <span class="inline-block size-2 bg-red-600"></span>
            Tiga Divisi Strategis ICA
          </h2>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Divisi 1 -->
            <div class="rounded-xl border border-neutral-800 bg-neutral-900/40 p-6 space-y-3 hover:border-red-900/60 transition-all duration-300 hover:-translate-y-1">
              <div class="font-mono text-xs text-red-500">DIV-01</div>
              <h3 class="text-lg font-bold text-white">Executive Board</h3>
              <p class="text-neutral-400 text-sm leading-relaxed">
                Pemegang otoritas tertinggi yang bertanggung jawab atas arah strategis organisasi, penyaringan entitas klien, dan ratifikasi kontrak berisiko tinggi.
              </p>
            </div>

            <!-- Divisi 2 -->
            <div class="rounded-xl border border-neutral-800 bg-neutral-900/40 p-6 space-y-3 hover:border-red-900/60 transition-all duration-300 hover:-translate-y-1">
              <div class="font-mono text-xs text-red-500">DIV-02</div>
              <h3 class="text-lg font-bold text-white">Operational & Handler Network</h3>
              <p class="text-neutral-400 text-sm leading-relaxed">
                Pusat kendali taktis yang menjadi jembatan langsung antara klien dan aset lapangan. Mengolah data intelijen rahasia dan menyediakan logistik kustom.
              </p>
            </div>

            <!-- Divisi 3 -->
            <div class="rounded-xl border border-neutral-800 bg-neutral-900/40 p-6 space-y-3 hover:border-red-900/60 transition-all duration-300 hover:-translate-y-1">
              <div class="font-mono text-xs text-red-500">DIV-03</div>
              <h3 class="text-lg font-bold text-white">Tactical Assets & Field Division</h3>
              <p class="text-neutral-400 text-sm leading-relaxed">
                Divisi eksekusi yang diisi oleh individu pilihan dengan kualifikasi terbaik di dunia untuk infiltrasi ke fasilitas dengan tingkat keamanan tertutup.
              </p>
            </div>
          </div>
        </section>

        <!-- Section 5: Protocol Notice -->
        <section class="rounded-xl border border-red-900/30 bg-gradient-to-r from-red-950/30 via-neutral-900/50 to-neutral-900/50 p-6 md:p-8">
          <h2 class="text-lg font-mono font-bold text-red-400 uppercase tracking-wider mb-2">// PROTOKOL KERAHASIAAN & PENGAJUAN KONTRAK</h2>
          <p class="text-neutral-300 text-sm leading-relaxed">
            Integritas kerahasiaan adalah garansi mutlak dari ICA. Kami tidak pernah membuka negosiasi publik atau menerima transaksi melalui saluran konvensional. Penawaran kontrak hanya dapat diajukan oleh pihak terverifikasi melalui protokol enkripsi darurat khusus.
          </p>
        </section>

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