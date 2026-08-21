<nav x-data="{ isOpenMobile: false, isOpenProfile: false }" class="bg-[#faf7f2] border-b border-amber-900/20 text-amber-950 font-serif relative z-50"> 

      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">

          <!-- Logo & Desktop Navigation -->
          <div class="flex items-center">
            <div class="shrink-0 relative flex items-center gap-2">
              <span class="text-2xl">🧀</span>
              <span class="font-bold tracking-wide italic text-amber-950 text-sm sm:text-base">Maison du Fromage</span>
            </div>

            <div class="hidden md:block">
              <div class="ml-10 flex items-baseline space-x-4 font-sans text-xs uppercase tracking-widest font-semibold">
               <x-nav-link href="/home" :active="request()->is('home')">Home</x-nav-link>
               <x-nav-link href="/blog" :active="request()->is('blog')">Blog</x-nav-link>
               <x-nav-link href="/contact" :active="request()->is('contact')">Contact</x-nav-link>
               <x-nav-link href="/about" :active="request()->is('about')">About</x-nav-link>
               <x-nav-link href="/contract" :active="request()->is('contract')">Katalog Keju</x-nav-link>
              </div>
            </div>
          </div>

          <!-- Desktop Right Menu -->
          <div class="hidden md:block">
            <div class="ml-4 flex items-center md:ml-6">

              <!-- Profile Dropdown -->
              <div class="relative ml-3">
                <button @click="isOpenProfile = !isOpenProfile" type="button" class="relative flex max-w-xs items-center rounded-full bg-amber-900/10 border border-amber-900/20 text-sm focus:outline-none ring-2 ring-amber-800/30">
                  <img src="{{ asset('foto/images.jpg') }}" alt="User Avatar" class="size-8 rounded-full object-cover" />
                </button>

                <div
                  x-show="isOpenProfile"
                  @click.away="isOpenProfile = false"
                  x-transition
                  class="absolute right-0 z-20 mt-2 w-48 origin-top-right rounded-md bg-white border border-amber-900/15 py-1 shadow-xl focus:outline-none font-sans text-xs">
                  <a href="#" class="block px-4 py-2 text-amber-900 hover:bg-amber-900/10 hover:text-amber-950 font-medium">Profil Kamu</a>
                  <a href="#" class="block px-4 py-2 text-amber-900 hover:bg-amber-900/10 hover:text-amber-950 font-medium">Pengaturan</a>
                  <a href="#" class="block px-4 py-2 text-red-700 hover:bg-red-50 font-semibold border-t border-amber-900/10">Keluar</a>
                </div>
              </div>
            </div>
          </div>

          <!-- Tombol Mobile Hamburger (Garis 3) -->
          <div class="-mr-2 flex md:hidden">
            <button @click="isOpenMobile = !isOpenMobile" type="button" class="relative inline-flex items-center justify-center rounded-md bg-amber-900/10 border border-amber-900/20 p-2 text-amber-900 hover:bg-amber-900/20 focus:outline-none">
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

      <!-- Menu HP / Mobile -->
      <div x-show="isOpenMobile" style="display: none;" class="md:hidden bg-[#faf7f2] border-b border-amber-900/20 font-sans text-xs">
        <div class="space-y-1 px-2 pt-2 pb-3 sm:px-3">
          <a href="/home" class="{{ request()->is('home') ? 'bg-amber-900/15 text-amber-950 font-bold border-l-4 border-amber-800' : 'text-amber-900/80 hover:bg-amber-900/10 hover:text-amber-950' }} block rounded-md px-3 py-2 text-base font-medium">Home</a>
          <a href="/about" class="{{ request()->is('about') ? 'bg-amber-900/15 text-amber-950 font-bold border-l-4 border-amber-800' : 'text-amber-900/80 hover:bg-amber-900/10 hover:text-amber-950' }} block rounded-md px-3 py-2 text-base font-medium">About</a>
          <a href="/contact" class="{{ request()->is('contact') ? 'bg-amber-900/15 text-amber-950 font-bold border-l-4 border-amber-800' : 'text-amber-900/80 hover:bg-amber-900/10 hover:text-amber-950' }} block rounded-md px-3 py-2 text-base font-medium">Contact</a>
          <a href="/blog" class="{{ request()->is('blog') ? 'bg-amber-900/15 text-amber-950 font-bold border-l-4 border-amber-800' : 'text-amber-900/80 hover:bg-amber-900/10 hover:text-amber-950' }} block rounded-md px-3 py-2 text-base font-medium">Blog</a>
          <a href="/contract" class="{{ request()->is('contract') ? 'bg-amber-900/15 text-amber-950 font-bold border-l-4 border-amber-800' : 'text-amber-900/80 hover:bg-amber-900/10 hover:text-amber-950' }} block rounded-md px-3 py-2 text-base font-medium">Katalog Keju</a>
        </div>
        <div class="border-t border-amber-900/10 pt-4 pb-3 bg-amber-900/5">
          <div class="flex items-center px-5">
            <div class="shrink-0">
              <img src="{{ asset('foto/images.jpg') }}" alt="User Avatar" class="size-10 rounded-full border border-amber-800/40" />
            </div>
            <div class="ml-3">
              <div class="text-base font-medium text-amber-950">Chesta Mahardika</div>
              <div class="text-xs font-semibold text-amber-800 tracking-wider">MEMBER VIP</div>
            </div>
          </div>
          <div class="mt-3 space-y-1 px-2">
            <a href="#" class="block rounded-md px-3 py-2 text-base font-medium text-amber-900/80 hover:bg-amber-900/10 hover:text-amber-950">Profil Kamu</a>
            <a href="#" class="block rounded-md px-3 py-2 text-base font-medium text-amber-900/80 hover:bg-amber-900/10 hover:text-amber-950">Pengaturan</a>
            <a href="#" class="block rounded-md px-3 py-2 text-base font-medium text-red-700 hover:bg-red-50">Keluar</a>
          </div>
        </div>
      </div>
    </nav>