<x-layout>
  <x-slot:title>{{ $title }}</x-slot:title>

  <!-- Container Utama: Warm Cream & Burgundy Elegant Theme -->
  <div class="bg-[#faf7f2] text-amber-950 min-h-screen -m-4 p-4 sm:-m-6 sm:p-8 lg:-m-8 lg:p-12 font-serif selection:bg-amber-900 selection:text-amber-100 relative overflow-hidden">
    
    <!-- Background Texture/Pattern Halus -->
    <div class="absolute inset-0 bg-[radial-gradient(#d97706_0.5px,transparent_0.5px)] [background-size:20px_20px] opacity-10 pointer-events-none"></div>

    <div class="max-w-5xl mx-auto space-y-8 relative z-10">

      <!-- HEADER BLOG ARCHIVE -->
      <header class="border-b border-amber-900/20 pb-4 flex flex-col sm:flex-row justify-between items-start sm:items-end gap-3 bg-amber-900/5 p-4 sm:p-5 rounded-t-xl backdrop-blur-sm">
        <div>
          <div class="flex items-center gap-2">
            <span class="inline-block w-2.5 h-2.5 bg-amber-800 rounded-full"></span>
            <p class="text-[10px] sm:text-xs text-amber-800 tracking-[0.25em] font-sans font-semibold uppercase">Jurnal Kuliner & Edukasi</p>
          </div>
          <h1 class="text-2xl sm:text-4xl font-normal text-amber-950 tracking-wide italic font-serif mt-1">
            Wawasan Keju Prancis
          </h1>
        </div>
        <div class="text-left sm:text-right text-[10px] sm:text-xs text-amber-800 font-sans space-y-0.5">
          <p><span class="font-bold text-amber-950">PUBLIKASI:</span> EDISI MINGGUAN</p>
          <p><span class="font-bold text-amber-950">TOPIK:</span> AFFINAGE & PAIRING</p>
        </div>
      </header>

      <!-- WELCOME HERO BANNER -->
      <section class="bg-white border border-amber-900/10 rounded-xl p-6 sm:p-8 relative overflow-hidden group hover:shadow-lg transition duration-500 shadow-sm">
        <div class="flex flex-col lg:flex-row items-center gap-6">
          <div class="w-full lg:w-1/2 rounded-lg overflow-hidden border border-amber-900/10 relative group/img">
            <img src="{{ asset('foto/keju.jpg') }}" alt="Edukasi Keju Prancis" class="w-full h-48 sm:h-56 object-cover group-hover/img:scale-105 transition duration-500">
            <div class="absolute top-2 left-2 bg-amber-950/80 px-2 py-0.5 rounded border border-amber-400/30 text-[9px] font-sans text-amber-100">
              FEATURED ARTICLE
            </div>
          </div>
          <div class="w-full lg:w-1/2 space-y-3">
            <h2 class="text-amber-800 font-sans font-bold text-xs tracking-widest uppercase flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-amber-800"></span> ARTISANAL CHEESE JOURNAL
            </h2>
            <p class="text-amber-900/80 font-sans text-xs sm:text-sm leading-relaxed border-l-2 border-amber-800 pl-3 bg-amber-900/5 py-2 rounded-r">
              Selamat datang di jurnal ilmiah dan panduan kuliner La Maison du Fromage. Temukan kisah di balik pematangan keju (*affinage*), seni memadukan keju dengan minuman pilihan, serta panduan memilih keju terbaik berdasarkan musimnya di Prancis.
            </p>
          </div>
        </div>
      </section>

      <!-- SECTION ARTIKEL / BLOG GRID -->
      <div class="space-y-6">

        <!-- ARTIKEL 1 -->
        <article class="bg-white border border-amber-900/10 rounded-xl p-6 relative group hover:shadow-md transition duration-300">
          <div class="flex flex-col md:flex-row gap-6 items-start">
            <div class="flex-1 space-y-3">
              <div class="flex items-center gap-2 font-sans">
                <span class="bg-amber-900/10 text-amber-800 text-[10px] px-2.5 py-0.5 rounded border border-amber-900/20 font-bold tracking-widest uppercase">
                  PANDUAN PEMULA
                </span>
                <span class="text-[10px] text-amber-800/60">5 MIN READ</span>
              </div>
              <h2 class="text-amber-950 font-serif font-semibold text-base sm:text-lg tracking-wide group-hover:text-amber-800 transition">
                Seni Memadukan Keju Prancis dan Wine: Panduan Pasangan Sempurna
              </h2>
              <p class="text-amber-900/70 font-sans text-xs sm:text-sm leading-relaxed">
                Memadukan keju dan wine adalah tradisi kuliner Prancis yang membutuhkan keseimbangan tekstur dan rasa. Pelajari mengapa keju Brie sangat cocok dengan Champagne dan bagaimana kekayaan cita rasa Comté tua dapat menyatu dengan Cabernet Sauvignon.
              </p>
            </div>
            <div class="w-full md:w-56 shrink-0 rounded-lg overflow-hidden border border-amber-900/10 group-hover:border-amber-800/30 transition">
              <img src="https://images.unsplash.com/photo-1510812431401-41d2bd2722f3?q=80&w=800&auto=format&fit=crop" alt="Wine & Cheese Pairing" class="w-full h-36 object-cover group-hover:scale-105 transition duration-500">
            </div>
          </div>
        </article>

        <!-- ARTIKEL 2 -->
        <article class="bg-white border border-amber-900/10 rounded-xl p-6 relative group hover:shadow-md transition duration-300">
          <div class="flex flex-col md:flex-row-reverse gap-6 items-start">
            <div class="flex-1 space-y-3">
              <div class="flex items-center gap-2 font-sans">
                <span class="bg-amber-900/10 text-amber-800 text-[10px] px-2.5 py-0.5 rounded border border-amber-900/20 font-bold tracking-widest uppercase">
                  PROSES AFFINAGE
                </span>
                <span class="text-[10px] text-amber-800/60">7 MIN READ</span>
              </div>
              <h2 class="text-amber-950 font-serif font-semibold text-base sm:text-lg tracking-wide group-hover:text-amber-800 transition">
                Mengenal Gua Pematangan Alami: Tempat Keju Menemukan Jiwanya
              </h2>
              <p class="text-amber-900/70 font-sans text-xs sm:text-sm leading-relaxed">
                Proses *affinage* atau pematangan keju di dalam gua batu kapur alami memainkan peran vital dalam membentuk aroma dan tekstur keju AOP. Kami mengulas bagaimana kontrol kelembapan gua-gua di Pegunungan Jura membentuk kristal rasa unik pada Comté.
              </p>
            </div>
            <div class="w-full md:w-56 shrink-0 rounded-lg overflow-hidden border border-amber-900/10 group-hover:border-amber-800/30 transition">
              <img src="https://images.unsplash.com/photo-1486297678162-eb2a19b0a32d?q=80&w=800&auto=format&fit=crop" alt="Gua Pematangan Keju" class="w-full h-36 object-cover group-hover:scale-105 transition duration-500">
            </div>
          </div>
        </article>

        <!-- ARTIKEL 3 (FEATURED ARTICLE) -->
        <article class="bg-white border border-amber-900/10 rounded-xl p-6 space-y-4 relative group hover:shadow-md transition duration-300">
          <div class="flex items-center gap-2 font-sans">
            <span class="bg-amber-900/10 text-amber-800 text-[10px] px-2.5 py-0.5 rounded border border-amber-900/20 font-bold tracking-widest uppercase">
              EDISI KHUSUS
            </span>
            <span class="text-[10px] text-amber-800 font-bold tracking-wider">✦ REKOMENDASI CHEESEMONGER</span>
          </div>

          <h2 class="text-amber-950 font-serif font-semibold text-base sm:text-xl tracking-wide group-hover:text-amber-800 transition">
            Seni Menyusun Grazing Platter / Cheese Board Mewah di Rumah
          </h2>

          <p class="text-amber-900/70 font-sans text-xs sm:text-sm leading-relaxed">
            Menyajikan papan keju yang elegan tidak sekadar menata potongan keju. Pelajari rumus *3-3-3*: 3 variasi tekstur keju (lembut, keras, dan biru), 3 pelengkap manis/gurih (kismis, madu, atau kacang), serta 3 pilihan biskuit atau roti baguette hangat.
          </p>

          <div class="relative rounded-xl overflow-hidden border border-amber-900/10 group/img shadow-md">
            <div class="absolute top-2 right-2 bg-amber-950/80 px-2 py-0.5 rounded text-[9px] font-sans text-amber-100 border border-amber-400/20 z-10">
              PRESENTATION INSPIRATION
            </div>
            <img src="https://images.unsplash.com/photo-1631379578550-7038263db699?q=80&w=1200&auto=format&fit=crop" alt="Cheese Board Art" class="w-full h-64 sm:h-80 object-cover group-hover/img:scale-105 transition duration-700">
          </div>
        </article>

      </div>

      <!-- FOOTER EDUKASI -->
      <section class="bg-gradient-to-r from-amber-900/10 via-amber-900/5 to-transparent border border-amber-900/10 p-5 rounded-xl space-y-2 font-sans">
        <h3 class="text-amber-900 font-bold text-xs uppercase tracking-widest flex items-center gap-1.5">
          <span>🧀</span> GARANSI MUTU KUALITAS AOP
        </h3>
        <p class="text-amber-900/70 text-xs italic leading-relaxed">
          Seluruh artikel di halaman ini ditinjau langsung oleh para *Affineur* dan ahli keju kami untuk memastikan keakuratan informasi mengenai sertifikasi geografi Prancis (AOP/AOC), standar kebersihan, serta metode penyimpanan yang tepat.
        </p>
      </section>

      <!-- FOOTER -->
      <footer class="text-center font-sans text-[10px] text-amber-900/60 tracking-widest uppercase pt-4 border-t border-amber-900/10">
        <p>LA MAISON DU FROMAGE // ARTISANAL CHEESE JOURNAL</p>
      </footer>

    </div>
  </div>
</x-layout> 