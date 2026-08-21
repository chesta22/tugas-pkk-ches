<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-100">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  @vite('resources/css/app.css')
  <title class>Home</title>
</head>

<body class="h-full bg-[#faf7f2] text-amber-950 font-serif antialiased selection:bg-amber-900 selection:text-amber-100">

  <div class="min-h-full bg-[#faf7f2]">
    <!-- Navbar Gelap (Slate/Dark Gray) -->
    <x-navbar></x-navbar>

   
   <x-header>{{ $title }}</x-header>

    <!-- Isi Konten Utama -->
    <main>
      <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
   {{ $slot }}
      </div>
    </main>
  </div>

</body>

</html>