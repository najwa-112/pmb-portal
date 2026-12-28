<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $description ?? 'Portal informasi Penerimaan Mahasiswa Baru Politeknik Negeri Banjarmasin: jalur seleksi, program studi, fasilitas, berita, dan formulir minat calon mahasiswa.' }}">
    <title>{{ isset($title) ? $title.' — ' : '' }}PMB Poliban</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Text:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-offwhite text-navy">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded focus:bg-beige focus:px-4 focus:py-2 focus:text-navy">
        Lompat ke konten utama
    </a>

    <x-public.navbar />

    <main id="konten-utama" class="flex-1">
        {{ $slot }}
    </main>

    <x-public.footer />

    @stack('scripts')
</body>
</html>
