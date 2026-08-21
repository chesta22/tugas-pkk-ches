<x-layout>
  <x-slot:title>{{ $title }}</x-slot:title>

  <!-- Main Container: Warm Cream & Artisanal Gold/Amber Theme -->
  <div class="bg-[#faf7f2] text-amber-950 min-h-screen -m-4 p-4 sm:-m-6 sm:p-8 lg:-m-8 lg:p-12 font-serif selection:bg-amber-900 selection:text-amber-100 relative overflow-hidden">
    
    <!-- Background Texture Pattern -->
    <div class="absolute inset-0 bg-[radial-gradient(#d97706_0.5px,transparent_0.5px)] [background-size:20px_20px] opacity-10 pointer-events-none"></div>

    <div class="max-w-4xl mx-auto space-y-8 relative z-10">

      <!-- HEADER TERMINAL FORM -->
      <header class="border-b border-amber-900/20 pb-4 flex flex-col sm:flex-row justify-between items-start sm:items-end gap-3 bg-amber-900/5 p-4 sm:p-5 rounded-t-xl backdrop-blur-sm shadow-sm">
        <div>
          <div class="flex items-center gap-2">
            <span class="inline-block w-2.5 h-2.5 bg-amber-800 rounded-full"></span>
            <p class="text-[10px] sm:text-xs text-amber-800 tracking-[0.25em] font-sans font-semibold uppercase">Layanan Pelanggan • La Maison du Fromage</p>
          </div>
          <h1 class="text-2xl sm:text-3xl font-normal text-amber-950 tracking-wide italic font-serif mt-1">
            Formulir Pemesanan & Konsultasi
          </h1>
        </div>
        <div class="text-left sm:text-right text-[10px] sm:text-xs text-amber-800 font-sans space-y-0.5">
          <p><span class="font-bold text-amber-950">LAYANAN:</span> RESERVASI & KATERING</p>
          <p><span class="font-bold text-amber-950">RESPON:</span> maks. 1x24 JAM</p>
        </div>
      </header>

      <!-- FORM PENGAJUAN -->
      <form action="#" method="POST" class="space-y-6">
        @csrf

        <!-- SECTION 1: INFORMASI PEMESAN -->
        <div class="bg-white border border-amber-900/10 p-5 sm:p-6 rounded-xl relative overflow-hidden group hover:shadow-md transition duration-300 shadow-sm">
          <div class="absolute top-0 right-0 bg-amber-900/10 text-amber-900 text-[9px] font-sans font-bold px-2.5 py-1 border-l border-b border-amber-900/10 uppercase tracking-widest">
            SEC-01 // PELANGGAN
          </div>
          
          <h2 class="text-xs sm:text-sm font-sans font-bold text-amber-800 uppercase tracking-widest mb-5 flex items-center gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-amber-800"></span> 01. Informasi Pemesan / Pemegang Acara
          </h2>
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-5 font-sans">
            <div class="space-y-1">
              <label class="block text-xs text-amber-900/80 font-semibold tracking-wider">
                NAMA LENGKAP / INSTANSI <span class="text-amber-700">*</span>
              </label>
              <input type="text" placeholder="e.g. Madame Clarissa / PT Kuliner Nusantara" class="w-full bg-[#faf7f2] border border-amber-900/20 rounded-lg px-3.5 py-2.5 text-xs sm:text-sm text-amber-950 placeholder-amber-900/40 focus:outline-none focus:border-amber-800 focus:ring-1 focus:ring-amber-800 transition" required>
            </div>

            <div class="space-y-1">
              <label class="block text-xs text-amber-900/80 font-semibold tracking-wider">
                ALAMAT EMAIL KONTAK <span class="text-amber-700">*</span>
              </label>
              <input type="email" placeholder="pelanggan@email.com" class="w-full bg-[#faf7f2] border border-amber-900/20 rounded-lg px-3.5 py-2.5 text-xs sm:text-sm text-amber-950 placeholder-amber-900/40 focus:outline-none focus:border-amber-800 focus:ring-1 focus:ring-amber-800 transition" required>
            </div>
          </div>
        </div>

        <!-- SECTION 2: DETAIL PESANAN / EVENT -->
        <div class="bg-white border border-amber-900/10 p-5 sm:p-6 rounded-xl relative overflow-hidden group hover:shadow-md transition duration-300 shadow-sm">
          <div class="absolute top-0 right-0 bg-amber-900/10 text-amber-900 text-[9px] font-sans font-bold px-2.5 py-1 border-l border-b border-amber-900/10 uppercase tracking-widest">
            SEC-02 // PESANAN
          </div>

          <h2 class="text-xs sm:text-sm font-sans font-bold text-amber-800 uppercase tracking-widest mb-5 flex items-center gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-amber-800"></span> 02. Detail Pesanan & Acara
          </h2>
          
          <div class="space-y-5 font-sans">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
              <div class="space-y-1">
                <label class="block text-xs text-amber-900/80 font-semibold tracking-wider">
                  TIPE KONSULTASI / PESANAN <span class="text-amber-700">*</span>
                </label>
                <input type="text" placeholder="e.g. Grazing Platter Pernikahan / Gift Box Korporat" class="w-full bg-[#faf7f2] border border-amber-900/20 rounded-lg px-3.5 py-2.5 text-xs sm:text-sm text-amber-950 placeholder-amber-900/40 focus:outline-none focus:border-amber-800 focus:ring-1 focus:ring-amber-800 transition" required>
              </div>

              <div class="space-y-1">
                <label class="block text-xs text-amber-900/80 font-semibold tracking-wider">
                  LOKASI ACARA / PENGIRIMAN <span class="text-amber-700">*</span>
                </label>
                <input type="text" placeholder="Kota, Wilayah, atau Nama Venue" class="w-full bg-[#faf7f2] border border-amber-900/20 rounded-lg px-3.5 py-2.5 text-xs sm:text-sm text-amber-950 placeholder-amber-900/40 focus:outline-none focus:border-amber-800 focus:ring-1 focus:ring-amber-800 transition" required>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
              <div class="space-y-1">
                <label class="block text-xs text-amber-900/80 font-semibold tracking-wider">
                  FORMAT PRESENTASI KEJU
                </label>
                <select class="w-full bg-[#faf7f2] border border-amber-900/20 rounded-lg px-3.5 py-2.5 text-xs sm:text-sm text-amber-950 focus:outline-none focus:border-amber-800 focus:ring-1 focus:ring-amber-800 transition">
                  <option value="platter">Artisanal Grazing Platter (Siap Saji)</option>
                  <option value="whole_wheel">Utuh per Roda (Whole Wheel / Cut to Order)</option>
                  <option value="raclette">Raclette / Live Melt Station (Untuk Event)</option>
                  <option value="pairing">Paket Pairing Wine & Cheese</option>
                  <option value="custom">Rekomendasi Khusus Cheesemonger</option>
                </select>
              </div>

              <div class="space-y-1">
                <label class="block text-xs text-amber-900/80 font-semibold tracking-wider">
                  ESTIMASI ANGGARAN (IDR) <span class="text-amber-700">*</span>
                </label>
                <input type="number" placeholder="min. Rp 1.500.000" class="w-full bg-[#faf7f2] border border-amber-900/20 rounded-lg px-3.5 py-2.5 text-xs sm:text-sm text-amber-950 placeholder-amber-900/40 focus:outline-none focus:border-amber-800 focus:ring-1 focus:ring-amber-800 transition" required>
              </div>
            </div>

            <div class="space-y-1">
              <label class="block text-xs text-amber-900/80 font-semibold tracking-wider">
                CATATAN KHUSUS & ALERGI (ADDITIONAL DETAILS)
              </label>
              <textarea rows="4" placeholder="Jumlah tamu, preferensi tekstur keju, batasan diet/alergi, atau tema dekorasi acara..." class="w-full bg-[#faf7f2] border border-amber-900/20 rounded-lg px-3.5 py-2.5 text-xs sm:text-sm text-amber-950 placeholder-amber-900/40 focus:outline-none focus:border-amber-800 focus:ring-1 focus:ring-amber-800 transition resize-none"></textarea>
            </div>
          </div>
        </div>

        <!-- FOOTER WARNING & SUBMIT BUTTON -->
        <div class="bg-amber-900/5 border border-amber-900/10 p-5 rounded-xl flex flex-col md:flex-row items-center justify-between gap-5 font-sans">
          <div class="text-[10px] sm:text-xs text-amber-900/70 max-w-md space-y-1">
            <p><span class="text-amber-900 font-bold">ℹ️ CATATAN:</span> Pesanan keju segar membutuhkan waktu persiapan pemotongan dan penataan minimal 2 hari sebelum tanggal pengiriman.</p>
          </div>
          
          <button type="submit" class="w-full md:w-auto px-8 py-3.5 bg-amber-900 hover:bg-amber-800 text-amber-50 font-bold text-xs uppercase tracking-widest rounded-lg transition duration-300 shadow-sm shrink-0 transform active:scale-95">
            KIRIM FORMULIR PEMESANAN ➔
          </button>
        </div>

      </form>

      <!-- FOOTER -->
      <footer class="text-center text-[10px] font-sans text-amber-900/60 tracking-widest uppercase pt-2">
        <p>LA MAISON DU FROMAGE // OFFICIAL ORDER TERMINAL</p>
      </footer>

    </div>
  </div>
</x-layout>