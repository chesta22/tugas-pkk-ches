<x-layout>
  <x-slot:title>{{ $title }}</x-slot:title>

  <!-- Main Container: Warm Cream & Artisanal Gold/Amber Theme -->
  <div class="bg-[#faf7f2] text-amber-950 min-h-screen -m-4 p-4 sm:-m-6 sm:p-8 lg:-m-8 lg:p-12 font-serif selection:bg-amber-900 selection:text-amber-100 relative overflow-hidden">
    
    <!-- Background Texture Pattern -->
    <div class="absolute inset-0 bg-[radial-gradient(#d97706_0.5px,transparent_0.5px)] [background-size:20px_20px] opacity-10 pointer-events-none"></div>

    <div class="max-w-5xl mx-auto space-y-6 relative z-10">

      <!-- HEADER PROFIL TOP BAR -->
      <header class="bg-amber-900/5 border-b border-amber-900/20 p-4 sm:p-5 rounded-t-xl backdrop-blur flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4 shadow-sm">
        <div class="space-y-1">
          <div class="flex items-center gap-2">
            <span class="inline-block w-2.5 h-2.5 bg-amber-800 rounded-full"></span>
            <p class="text-[10px] sm:text-xs text-amber-800 tracking-[0.25em] font-sans font-semibold uppercase">Profil Ahli Keju • La Maison du Fromage</p>
          </div>
          <h1 class="text-3xl sm:text-4xl font-normal text-amber-950 tracking-wide italic font-serif mt-1">
            Profil Cheesemonger
          </h1>
        </div>

        <div class="text-left sm:text-right text-xs font-sans space-y-1 border-l-2 sm:border-l-0 sm:border-r-2 border-amber-800/40 pl-3 sm:pl-0 sm:pr-3">
          <p class="text-amber-900/70">PROFIL: <span class="text-amber-950 font-bold tracking-wider">CHESTA VAN MAHARDIKA</span></p>
          <p class="text-amber-900/70">SERTIFIKASI: <span class="text-amber-900 font-bold tracking-wider bg-amber-900/10 px-1.5 py-0.5 rounded border border-amber-900/20">AOP MASTER AFFINEUR</span></p>
        </div>
      </header>

      <!-- MAIN PROFILE CARD (ELEGANT DISPLAY) -->
      <section class="bg-white border border-amber-900/10 rounded-xl p-6 sm:p-8 shadow-sm relative overflow-hidden group hover:shadow-md transition duration-500">
        
        <!-- Corner Decorative Borders -->
        <div class="absolute top-0 left-0 w-3 h-3 border-t-2 border-l-2 border-amber-800/40"></div>
        <div class="absolute top-0 right-0 w-3 h-3 border-t-2 border-r-2 border-amber-800/40"></div>
        <div class="absolute bottom-0 left-0 w-3 h-3 border-b-2 border-l-2 border-amber-800/40"></div>
        <div class="absolute bottom-0 right-0 w-3 h-3 border-b-2 border-r-2 border-amber-800/40"></div>

        <div class="flex flex-col lg:flex-row gap-8 items-center lg:items-start">
          
          <!-- Foto Profil / Master Cheesemonger Frame -->
          <div class="shrink-0 w-full sm:w-64 text-center relative group/photo">
            <div class="p-1.5 rounded-xl bg-amber-900/5 border border-amber-900/10 shadow-sm relative overflow-hidden">
              <img src="https://images.unsplash.com/photo-1556910103-1c02745aae4d?q=80&w=800&auto=format&fit=crop" alt="Master Cheesemonger" class="w-full h-auto rounded-lg object-cover group-hover/photo:scale-105 transition duration-500">
              
              <!-- Badge Decoration -->
              <div class="absolute top-3 right-3 bg-amber-950/80 border border-amber-400/30 px-2 py-0.5 rounded text-[9px] font-sans text-amber-100">
                HEAD AFFINEUR
              </div>

              <div class="mt-2 bg-amber-900/10 border border-amber-900/20 rounded-lg py-1.5 px-3">
                <span class="text-xs text-amber-900 font-sans font-bold tracking-widest uppercase">"ARTISANAL SINCE 1998"</span>
              </div>
            </div>
          </div>

          <!-- Rincian Profil & Data Keahlian -->
          <div class="flex-1 space-y-6 w-full">
            
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-amber-900/10 pb-3 font-sans">
              <div>
                <span class="bg-amber-900/10 text-amber-800 text-[10px] sm:text-xs px-3 py-1 rounded border border-amber-900/20 font-bold tracking-widest uppercase">
                  MASTER OF CHEESE SELECTION
                </span>
                <h2 class="text-xl sm:text-2xl font-serif font-bold text-amber-950 mt-2 tracking-wide">
                  Chesta van Mahardika
                </h2>
              </div>
              <div class="text-[10px] text-amber-800/60 uppercase">SPESIALISASI: KEJU PRANCIS AOP</div>
            </div>

            <!-- Status Box Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 font-sans">
              <div class="bg-amber-900/5 border border-amber-900/10 rounded-lg p-3.5 space-y-1">
                <p class="text-[10px] text-amber-800 uppercase tracking-wider font-bold">PERAN UTAMA</p>
                <p class="text-xs sm:text-sm font-semibold text-amber-950 leading-snug">
                  Kurator Keju Impor, Pengawas Affinage & Konsultan Wine Pairing
                </p>
              </div>

              <div class="bg-amber-900/5 border border-amber-900/10 rounded-lg p-3.5 space-y-1">
                <p class="text-[10px] text-amber-800 uppercase tracking-wider font-bold">STATUS BOUTIQUE</p>
                <div class="flex items-center gap-2 mt-1">
                  <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                  <p class="text-xs sm:text-sm font-bold text-emerald-800 tracking-widest uppercase">
                    SIAP MELAYANI / IN STORE
                  </p>
                </div>
              </div>
            </div>

            <!-- Mini Skill Stats Bar -->
            <div class="space-y-2 bg-amber-900/5 p-3 rounded-lg border border-amber-900/10 text-xs font-sans">
              <div class="flex justify-between text-amber-900">
                <span>KEAHLIAN PEMATANGAN (AFFINAGE)</span>
                <span class="font-bold">100%</span>
              </div>
              <div class="w-full bg-amber-900/10 h-1.5 rounded-full overflow-hidden">
                <div class="bg-amber-800 h-full w-full"></div>
              </div>

              <div class="flex justify-between text-amber-900 pt-1">
                <span>KURASI PAIRING WINE & KEJU</span>
                <span class="font-bold">98%</span>
              </div>
              <div class="w-full bg-amber-900/10 h-1.5 rounded-full overflow-hidden">
                <div class="bg-amber-800 h-full w-[98%]"></div>
              </div>
            </div>

          </div>

        </div>
      </section>

      <!-- SECTION TENTANG SAYA -->
      <section class="bg-white border border-amber-900/10 rounded-xl p-6 space-y-4 relative group hover:shadow-sm transition duration-300">
        <div class="flex items-center justify-between border-b border-amber-900/10 pb-3 font-sans">
          <h3 class="text-amber-900 font-bold text-base flex items-center gap-2 tracking-widest uppercase">
            <span class="inline-block w-2 h-2 rounded-full bg-amber-800"></span> TENTANG CHEESEMONGER
          </h3>
          <span class="text-[10px] text-amber-800/60">DESK: MAISON-BIO</span>
        </div>

        <p class="text-amber-900/80 leading-relaxed text-sm sm:text-base border-l-2 border-amber-800 pl-4 bg-amber-900/5 py-3 rounded-r-lg font-sans">
          Berbekal pengalaman lebih dari dua dekade di kawasan pedesaan Prancis, saya mendedikasikan diri untuk merawat, mematangkan, dan mengurasi keju artisanal terbaik. Setiap potongan keju disajikan dengan filosofi utama: 
          <em class="text-amber-950 font-serif italic font-semibold block sm:inline mt-1 sm:mt-0">"Menjaga keaslian cita rasa tradisi Prancis dan menghadirkan kesempurnaan di setiap sajian."</em>
        </p>
      </section>

      <!-- FOOTER SECURITY NOTICE -->
      <footer class="text-center pt-4 border-t border-amber-900/10 text-[10px] font-sans text-amber-900/60 tracking-widest uppercase">
        <p>LA MAISON DU FROMAGE // ARTISANAL CHEESE SELECTION</p>
      </footer>

    </div>
  </div>
</x-layout>