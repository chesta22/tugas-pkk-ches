<x-layout>
  <x-slot:title>{{ $title }}</x-slot:title>

  <!-- Container Utama: Warm Cream & Burgundy Elegant Theme -->
  <div class="bg-[#faf7f2] text-amber-950 min-h-screen -m-4 p-4 sm:-m-6 sm:p-8 lg:-m-8 lg:p-12 font-serif selection:bg-amber-900 selection:text-amber-100 relative overflow-hidden">
    
    <!-- Background Texture/Pattern Halus -->
    <div class="absolute inset-0 bg-[radial-gradient(#d97706_0.5px,transparent_0.5px)] [background-size:20px_20px] opacity-10 pointer-events-none"></div>

    <div class="max-w-6xl mx-auto relative z-10 space-y-12">

      <!-- HEADER / TOP BAR -->
      <header class="border-b border-amber-900/20 pb-6 flex flex-col md:flex-row justify-between items-start md:items-end gap-4 bg-amber-900/5 p-6 rounded-t-xl backdrop-blur-sm">
        <div>
          <div class="flex items-center gap-2">
            <span class="text-xs tracking-[0.3em] text-amber-800 font-sans font-semibold uppercase">Maison Fondée en 1892</span>
          </div>
          <h1 class="text-3xl sm:text-5xl font-normal tracking-wide text-amber-950 mt-1 capitalize italic font-serif">
            La Maison du Fromage
          </h1>
          <p class="text-xs text-amber-800 font-sans tracking-widest mt-1 uppercase">Artisan Cheesemongers & Affineurs · Paris</p>
        </div>
        <div class="text-right font-sans text-xs text-amber-800 space-y-1 self-end">
          <p><span class="font-bold text-amber-950">ORIGIN:</span> FRANCE</p>
          <p><span class="font-bold text-amber-950">QUALITY:</span> AOP / AOC CERTIFIED</p>
          <p><span class="font-bold text-amber-950">DELIVERY:</span> EXPRESS COLD-CHAIN</p>
        </div>
      </header>

      <!-- HERO BANNER SECTION -->
      <section class="relative group rounded-xl overflow-hidden border border-amber-900/10 bg-white shadow-xl transition-all duration-500">
        <div class="relative h-64 sm:h-96 w-full overflow-hidden">
          <img src="{{ asset('foto/keju.jpg') }}" alt="Koleksi Keju Artisanal Prancis" class="w-full h-full object-cover object-center filter contrast-105 group-hover:scale-105 transition-all duration-700">
          <div class="absolute inset-0 bg-gradient-to-t from-amber-950/80 via-amber-950/20 to-transparent"></div>
          
          <div class="absolute top-4 right-4 border border-amber-200/40 p-2 rounded text-[11px] font-sans text-amber-100 bg-amber-950/60 backdrop-blur">
            SELECTION DU MOIS · EDISI TERBATAS
          </div>
        </div>

        <div class="p-6 sm:p-8 -mt-20 relative z-10 bg-gradient-to-t from-[#faf7f2] via-[#faf7f2]/95 to-transparent">
          <p class="text-amber-900 leading-relaxed text-sm sm:text-base border-l-2 border-amber-800 pl-4 bg-amber-900/5 py-3 rounded-r italic">
            Rasakan keanggunan tradisi kuliner Prancis langsung di meja makan Anda. Kami mengurasi keju-keju artisanal terbaik dari pabrik olahan susu independen di seluruh wilayah Prancis—dimatangkan (*affinage*) hingga mencapai puncak cita rasa sempurna oleh para pakar keju kami.
          </p>
        </div>
      </section>

      <!-- FILOSOFI DAN PRINSIP UTAMA -->
      <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center bg-white p-6 sm:p-8 rounded-xl border border-amber-900/10 shadow-sm">
        <div class="lg:col-span-5 relative group">
          <div class="relative overflow-hidden rounded-lg border border-amber-900/10">
            <img src="{{ asset('foto/kejuenak.jpg') }}" alt="Master Affineur Prancis" class="w-full h-auto object-cover hover:scale-105 transition duration-500">
            <div class="absolute bottom-2 left-2 bg-amber-950/80 px-3 py-1 border border-amber-400/30 rounded text-[10px] font-sans text-amber-100">
              AFFINAGE ARTISANAL
            </div>
          </div>
        </div>

        <div class="lg:col-span-7 space-y-4">
          <div class="flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-amber-800"></span>
            <h2 class="text-amber-800 font-sans font-bold text-xs tracking-widest uppercase">Tradisi & Kualitas Mutlak</h2>
          </div>
          <h3 class="text-2xl font-normal text-amber-950 tracking-wide">TERROIR. TRADISI. KESEMPURNAAN RASA.</h3>
          <p class="text-amber-900/80 text-sm sm:text-base leading-relaxed font-sans">
            Setiap potong keju membawa cerita tentang padang rumput hijau, iklim lokal, dan keahlian lintas generasi. Kami menjamin keaslian rasa dengan mematuhi sertifikasi AOP (*Appellation d'Origine Protégée*).
          </p>
          <div class="bg-amber-900/5 border-l-4 border-amber-800 p-4 text-xs sm:text-sm text-amber-900 italic">
            "Keju bukan sekadar makanan, melainkan karya seni yang hidup. Kami memastikan setiap tekstur dan aroma tiba dalam kondisi terbaik untuk pengalaman *fine dining* Anda."
          </div>
        </div>
      </section>

      <!-- KATALOG KEJU UNGGULAN -->
      <section class="space-y-6">
        <div class="border-l-4 border-amber-800 pl-4">
          <h2 class="text-amber-950 font-serif font-normal text-2xl">Koleksi Keju Pilihan</h2>
          <p class="text-amber-800 font-sans text-xs mt-1 uppercase tracking-widest">CURATED FRENCH CHEESE SELECTION</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 font-sans">
          <!-- Produk 1 -->
          <div class="bg-white border border-amber-900/10 p-6 rounded-xl hover:shadow-lg transition-all duration-300 flex flex-col justify-between">
            <div class="space-y-3">
              <span class="text-xs text-amber-800 font-semibold tracking-wider uppercase">Soft & Creamy</span>
              <h3 class="text-amber-950 font-serif text-xl border-b border-amber-900/10 pb-2">
                Brie de Meaux AOP
              </h3>
              <p class="text-amber-900/70 text-xs sm:text-sm leading-relaxed">
                Dikenal sebagai "Raja Keju" sejak zaman Charlemagne. Tekstur lembut bagai mentega dengan aroma jamur liar dan *hazelnut* yang kaya.
              </p>
            </div>
            <div class="mt-6 pt-3 border-t border-amber-900/5 flex justify-between items-center text-xs">
              <span class="font-bold text-amber-950 text-sm">Rp 185.000 / 200g</span>
              <span class="text-amber-800 text-[10px] uppercase font-semibold">Île-de-France</span>
            </div>
          </div>

          <!-- Produk 2 -->
          <div class="bg-white border border-amber-900/10 p-6 rounded-xl hover:shadow-lg transition-all duration-300 flex flex-col justify-between">
            <div class="space-y-3">
              <span class="text-xs text-amber-800 font-semibold tracking-wider uppercase">Hard & Aged</span>
              <h3 class="text-amber-950 font-serif text-xl border-b border-amber-900/10 pb-2">
                Comté Extra AOP (24 Bulan)
              </h3>
              <p class="text-amber-900/70 text-xs sm:text-sm leading-relaxed">
                Dimatangkan selama 24 bulan di gua Pegunungan Jura. Cita rasa manis gurih yang kompleks dengan sentuhan karamel dan buah kering.
              </p>
            </div>
            <div class="mt-6 pt-3 border-t border-amber-900/5 flex justify-between items-center text-xs">
              <span class="font-bold text-amber-950 text-sm">Rp 240.000 / 200g</span>
              <span class="text-amber-800 text-[10px] uppercase font-semibold">Franche-Comté</span>
            </div>
          </div>

          <!-- Produk 3 -->
          <div class="bg-white border border-amber-900/10 p-6 rounded-xl hover:shadow-lg transition-all duration-300 flex flex-col justify-between">
            <div class="space-y-3">
              <span class="text-xs text-amber-800 font-semibold tracking-wider uppercase">Bold & Intensely Blue</span>
              <h3 class="text-amber-950 font-serif text-xl border-b border-amber-900/10 pb-2">
                Roquefort Papillon AOP
              </h3>
              <p class="text-amber-900/70 text-xs sm:text-sm leading-relaxed">
                Keju biru legendaris dari susu domba mentah yang dimatangkan di gua alami Combalou. Rasa asin gurih dengan sensasi tajam yang mewah.
              </p>
            </div>
            <div class="mt-6 pt-3 border-t border-amber-900/5 flex justify-between items-center text-xs">
              <span class="font-bold text-amber-950 text-sm">Rp 210.000 / 150g</span>
              <span class="text-amber-800 text-[10px] uppercase font-semibold">Aveyron</span>
            </div>
          </div>
        </div>
      </section>

      <!-- JAMINAN PENGIRIMAN & LAYANAN BREADCRUMB -->
      <section class="space-y-6">
        <div class="border-l-4 border-amber-800 pl-4">
          <h2 class="text-amber-950 font-serif font-normal text-xl">Standar Pengemasan Dingin</h2>
          <p class="text-amber-800 font-sans text-xs mt-1 uppercase tracking-widest">COLD-CHAIN SHIPPING GUARANTEE</p>
        </div>

        <p class="text-amber-900/80 font-sans text-sm sm:text-base leading-relaxed bg-white p-4 rounded-lg border border-amber-900/10">
          Setiap pemesanan dikemas khusus menggunakan kotak insulasi thermapack dan gel es dingin untuk memastikan suhu ideal (2°C–6°C) terjamin hingga sampai di pintu rumah Anda di seluruh wilayah Indonesia.
        </p>

        <!-- MAP / ORIGIN BANNER -->
        <div class="relative rounded-xl overflow-hidden border border-amber-900/10 bg-amber-950 group shadow-md">
          <div class="absolute top-2 left-2 z-10 text-[10px] font-sans text-amber-100 bg-amber-950/80 px-2.5 py-1 rounded border border-amber-500/20">ORIGIN: FRANCE REGIONS</div>
          <div class="absolute top-2 right-2 z-10 text-[10px] font-sans text-emerald-800 bg-emerald-50 px-2.5 py-1 rounded border border-emerald-300 flex items-center gap-1">
            <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-ping"></span> EXPRESS DELIVERY READY
          </div>

          <img src="{{ asset('foto/map3.jpg') }}" alt="Peta Wilayah Keju Prancis" class="w-full h-auto object-cover opacity-85 group-hover:opacity-100 transition duration-500">

          <div class="p-3 bg-amber-950 text-center">
            <small class="text-amber-200/80 font-sans text-xs tracking-wider flex items-center justify-center gap-2">
              <span>✦</span> Dikirim langsung dari distributor resmi bersertifikat di Jakarta & Bali.
            </small>
          </div>
        </div>
      </section>

      <!-- BANNER PESAN KUSTOM / TASTING BOX -->
      <section class="relative bg-gradient-to-r from-amber-950 via-amber-900 to-amber-950 text-amber-100 p-6 sm:p-8 rounded-xl shadow-xl font-sans">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
          <div class="space-y-2 max-w-3xl">
            <div class="flex items-center gap-2 text-amber-400 text-xs font-bold uppercase tracking-widest">
              <span>🧀</span> Personalized Tasting Box
            </div>
            <h2 class="text-xl sm:text-2xl font-serif text-white tracking-wide">Butuh Racikan Keju untuk Acara Khusus?</h2>
            <p class="text-amber-200/80 text-xs sm:text-sm leading-relaxed">
              Konsultasikan kebutuhan *cheese board*, acara pernikahan, atau bingkisan korporat eksklusif Anda bersama *Sommelier & Cheesemonger* kami.
            </p>
          </div>
          <div class="shrink-0">
            <button class="px-6 py-3 bg-amber-500 hover:bg-amber-400 text-amber-950 font-bold text-xs uppercase tracking-widest rounded shadow-md transition duration-300 transform hover:scale-105 active:scale-95">
              Pesan Cheese Board Custom
            </button>
          </div>
        </div>
      </section>

      <!-- FOOTER -->
      <footer class="text-center font-sans text-amber-900/60 text-xs space-y-2 pt-6 border-t border-amber-900/10">
        <p>© LA MAISON DU FROMAGE. ALL RIGHTS RESERVED.</p>
        <p class="text-[10px] text-amber-900/40">MENGHADIRKAN KELEZATAN AUTHENTIC FRENCH CHEESE DENGAN STANDAR KUALITAS TINGGI.</p>
      </footer>

    </div>
  </div>
</x-layout>