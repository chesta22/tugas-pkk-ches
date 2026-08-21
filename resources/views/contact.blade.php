<x-layout>
  <x-slot:title>{{ $title }}</x-slot:title>

  <!-- Container Utama: Warm Cream & Artisanal Gold/Amber Theme -->
  <div class="bg-[#faf7f2] text-amber-950 min-h-screen -m-4 p-4 sm:-m-6 sm:p-8 lg:-m-8 lg:p-12 font-serif selection:bg-amber-900 selection:text-amber-100 relative overflow-hidden">
    
    <!-- Background Texture/Pattern Halus -->
    <div class="absolute inset-0 bg-[radial-gradient(#d97706_0.5px,transparent_0.5px)] [background-size:20px_20px] opacity-10 pointer-events-none"></div>

    <div class="max-w-5xl mx-auto space-y-8 relative z-10">

      <!-- HEADER TERMINAL / MEDIA COMMUNICATIONS -->
      <header class="border-b border-amber-900/20 pb-4 flex flex-col sm:flex-row justify-between items-start sm:items-end gap-3 bg-amber-900/5 p-4 sm:p-5 rounded-t-xl backdrop-blur-sm">
        <div>
          <div class="flex items-center gap-2">
            <span class="inline-block w-2.5 h-2.5 bg-amber-800 rounded-full"></span>
            <p class="text-[10px] sm:text-xs text-amber-800 tracking-[0.25em] font-sans font-semibold uppercase">La Maison du Fromage • Official Media</p>
          </div>
          <h1 class="text-2xl sm:text-4xl font-normal text-amber-950 tracking-wide italic font-serif mt-1">
            Saluran Komunikasi & Media
          </h1>
        </div>
        <div class="text-left sm:text-right text-[10px] sm:text-xs text-amber-800 font-sans space-y-0.5">
          <p><span class="font-bold text-amber-950">STATUS MEDIA:</span> AKTIF & TERVERIFIKASI</p>
          <p><span class="font-bold text-amber-950">LOKASI:</span> PARIS & JAKARTA</p>
        </div>
      </header>

      <!-- WELCOME HERO BANNER -->
      <section class="bg-white border border-amber-900/10 rounded-xl p-6 sm:p-8 relative overflow-hidden group hover:shadow-lg transition duration-500 shadow-sm">
        <div class="flex flex-col lg:flex-row items-center gap-6">
          <div class="w-full lg:w-1/2 rounded-lg overflow-hidden border border-amber-900/10 relative group/img">
            <img src="{{ asset('foto/keju.jpg') }}" alt="La Maison du Fromage Store" class="w-full h-48 sm:h-56 object-cover group-hover/img:scale-105 transition duration-500">
            <div class="absolute top-2 left-2 bg-amber-950/80 px-2 py-0.5 rounded border border-amber-400/30 text-[9px] font-sans text-amber-100">
              BOUTIQUE CHEESE CELLAR
            </div>
          </div>
          <div class="w-full lg:w-1/2 space-y-3">
            <h2 class="text-amber-800 font-sans font-bold text-xs tracking-widest uppercase flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-amber-800"></span> ARTISANAL CHEESE NETWORK
            </h2>
            <p class="text-amber-900/80 font-sans text-xs sm:text-sm leading-relaxed border-l-2 border-amber-800 pl-3 bg-amber-900/5 py-2 rounded-r">
              Ikuti kabar terbaru seputar impor keju segar dari Prancis, tutorial penyajian <em>grazing board</em>, serta jadwal workshop <em>wine & cheese pairing</em> melalui saluran media sosial resmi kami di bawah ini.
            </p>
          </div>
        </div>
      </section>

      <!-- PUBLIC FREQUENCIES / SOCIAL CHANNELS GRID -->
      <section class="space-y-4">
        <div class="flex items-center justify-between border-b border-amber-900/20 pb-2">
          <h2 class="text-amber-900 font-sans font-bold text-sm sm:text-base tracking-wider uppercase flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-amber-800"></span> MEDIA SOCIAL & ARSIP KONTEN
          </h2>
          <span class="text-[10px] font-sans text-amber-800/60">OFFICIAL_ACCOUNTS</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          
          <!-- YOUTUBE CHANNEL CARD -->
          <div class="bg-white border border-amber-900/10 rounded-xl p-5 space-y-3 relative group hover:border-amber-800/40 transition duration-300 flex flex-col justify-between shadow-sm">
            <div class="space-y-3">
              <div class="flex items-center justify-between font-sans">
                <span class="bg-amber-900/10 text-amber-800 text-[10px] px-2.5 py-0.5 rounded border border-amber-900/20 font-bold tracking-widest uppercase">
                  YOUTUBE CHANNEL
                </span>
                <span class="text-[10px] text-emerald-700 font-bold flex items-center gap-1">
                  <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-pulse"></span> ONLINE
                </span>
              </div>

              <div>
                <a href="https://www.youtube.com/@SoIchi-xt3sp" target="_blank" class="text-amber-950 hover:text-amber-700 font-bold text-base transition flex items-center gap-2 font-sans">
                  <span class="bg-amber-900/5 px-2.5 py-1 rounded border border-amber-900/20 text-amber-900 group-hover:border-amber-700 transition">
                    @LaMaisonDuFromage
                  </span>
                  <span class="text-xs text-amber-800 group-hover:translate-x-1 transition">↗</span>
                </a>
              </div>

              <p class="text-amber-800 text-xs font-semibold font-sans">
                [ Panduan Affinage & Dokumentasi Peternakan Prancis ]
              </p>

              <p class="text-amber-900/70 font-sans text-xs leading-relaxed">
                Saluran video edukasi yang menyajikan tur visual ke gua-gua pematangan (*cellar*) di Prancis, wawancara bersama para *master cheesemonger*, serta panduan praktis memotong dan menyajikan keju sesuai tradisi Eropa.
              </p>
            </div>

            <div class="pt-3 border-t border-amber-900/10 text-[10px] font-sans text-amber-800/60 flex justify-between">
              <span>FORMAT: VIDEO EDUKASI</span>
              <span>AKSES: PUBLIK</span>
            </div>
          </div>

          <!-- TIKTOK CHANNEL CARD -->
          <div class="bg-white border border-amber-900/10 rounded-xl p-5 space-y-3 relative group hover:border-amber-800/40 transition duration-300 flex flex-col justify-between shadow-sm">
            <div class="space-y-3">
              <div class="flex items-center justify-between font-sans">
                <span class="bg-amber-900/10 text-amber-800 text-[10px] px-2.5 py-0.5 rounded border border-amber-900/20 font-bold tracking-widest uppercase">
                  TIKTOK FEED
                </span>
                <span class="text-[10px] text-emerald-700 font-bold flex items-center gap-1">
                  <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-pulse"></span> ONLINE
                </span>
              </div>

              <div>
                <a href="https://www.tiktok.com/@gutsfavsht" target="_blank" class="text-amber-950 hover:text-amber-700 font-bold text-base transition flex items-center gap-2 font-sans">
                  <span class="bg-amber-900/5 px-2.5 py-1 rounded border border-amber-900/20 text-amber-900 group-hover:border-amber-700 transition">
                    @CheeseArtisanal_ID
                  </span>
                  <span class="text-xs text-amber-800 group-hover:translate-x-1 transition">↗</span>
                </a>
              </div>

              <p class="text-amber-800 text-xs font-semibold font-sans">
                [ Inspirasi Cheese Platter & Restock Harian ]
              </p>

              <p class="text-amber-900/70 font-sans text-xs leading-relaxed">
                Konten video singkat penuh inspirasi seputar kreasi *cheese board* estetis, pengumuman kedatangan stok keju impor baru, serta tips resep olahan keju leleh seperti Raclette dan Fondue.
              </p>
            </div>

            <div class="pt-3 border-t border-amber-900/10 text-[10px] font-sans text-amber-800/60 flex justify-between">
              <span>FORMAT: KONTEN SINGKAT</span>
              <span>AKSES: PUBLIK</span>
            </div>
          </div>

        </div>
      </section>

      <!-- SECURE COMMUNICATION PROTOCOL & EMERGENCY RELAY CTA -->
      <section class="bg-white border border-amber-900/10 rounded-xl p-6 space-y-5 relative overflow-hidden shadow-sm">
        <div class="flex items-center justify-between border-b border-amber-900/10 pb-3 font-sans">
          <h2 class="text-amber-900 font-bold text-sm sm:text-base tracking-wider uppercase flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-amber-800"></span> LAYANAN PELANGGAN & PEMESANAN KHUSUS
          </h2>
          <span class="text-[10px] bg-amber-900/10 text-amber-900 px-2 py-0.5 rounded border border-amber-900/20 font-bold">INFO PENTING</span>
        </div>

        <div class="space-y-4 font-sans">
          <p class="text-amber-900/80 text-xs sm:text-sm leading-relaxed">
            <strong class="text-amber-950 font-bold">Catatan Pemesanan:</strong> Media sosial kami hanya digunakan untuk publikasi materi edukasi dan promosi. Untuk layanan pemesanan langsung, konsultasi katering pernikahan, atau permintaan paket hadiah korporat, mohon gunakan formulir kontak resmi kami.
          </p>

          <div class="bg-gradient-to-r from-amber-900/10 via-amber-900/5 to-transparent p-5 rounded-xl border border-amber-900/20 space-y-3 relative group">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
              <div class="space-y-1">
                <p class="text-xs text-amber-800 font-bold tracking-widest uppercase">// TANYA CHEESEMONGER</p>
                <h3 class="text-amber-950 font-serif font-semibold text-sm sm:text-base">UNTUK RESERVASI EVENT & KONSULTASI PRODUK</h3>
              </div>
              
              <!-- Tautan / Button ke Form Kontak -->
              <a href="URL_HALAMAN_FORM_KAMU" class="inline-flex items-center justify-center gap-2 bg-amber-900 hover:bg-amber-800 text-amber-50 font-sans font-bold text-xs uppercase px-5 py-3 rounded-lg shadow-sm transition duration-300 shrink-0">
                <span>Formulir Kontak Layanan</span>
                <span>→</span>
              </a>
            </div>
            <p class="text-xs text-amber-900/70 border-t border-amber-900/10 pt-2">
              Tim <em>cheesemonger</em> kami siap membantu Anda memilih varian keju terbaik yang sesuai dengan selera dan kebutuhan acara Anda.
            </p>
          </div>
        </div>
      </section>

      <!-- FOOTER MOTTO -->
      <footer class="text-center pt-4 border-t border-amber-900/10 space-y-2">
        <p class="text-amber-900 font-serif italic text-xs sm:text-sm tracking-widest">
          "Tradition, Passion, and Authentic Taste in Every Cut."
        </p>
        <p class="text-[10px] font-sans text-amber-900/60 tracking-widest uppercase">
          LA MAISON DU FROMAGE // OFFICIAL MEDIA CHANNELS
        </p>
      </footer>

    </div>
  </div>
</x-layout>