@php
    $user = auth()->user();
    $contentMenu = [
        ['label' => 'Berita', 'route' => 'admin.news.index', 'icon' => 'article'],
        ['label' => 'Pengumuman', 'route' => 'admin.announcements.index', 'icon' => 'campaign'],
        ['label' => 'Program Studi', 'route' => 'admin.study-programs.index', 'icon' => 'school'],
        ['label' => 'Fasilitas', 'route' => 'admin.facilities.index', 'icon' => 'apartment'],
    ];
    $adminMenu = [
        ['label' => 'Jalur Seleksi', 'route' => 'admin.admission-paths.index', 'icon' => 'route'],
        ['label' => 'Data Minat Calon Mahasiswa', 'route' => 'admin.inquiries.index', 'icon' => 'assignment'],
        ['label' => 'Manajemen Pengguna', 'route' => 'admin.users.index', 'icon' => 'manage_accounts'],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title.' — ' : '' }}Admin PMB Poliban</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Text:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-beige-soft text-navy flex flex-col lg:flex-row">
    <a href="#konten-admin" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded focus:bg-beige focus:px-4 focus:py-2 focus:text-navy">
        Lompat ke konten admin
    </a>

    <aside class="bg-navy text-offwhite lg:w-64 shrink-0 flex flex-col">
        <div class="p-gutter-lg border-b border-offwhite/15 flex items-center gap-gutter-sm">
            <div class="w-10 h-10 rounded bg-beige text-navy flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">school</span>
            </div>
            <div class="flex flex-col">
                <span class="font-display text-[16px] leading-tight font-semibold">PMB Poliban</span>
                <span class="font-body text-[12px] leading-tight text-beige">Panel Pengelola</span>
            </div>
        </div>

        <nav aria-label="Navigasi Admin" class="p-gutter-md flex flex-col gap-gutter-sm flex-1">
            <a
                href="{{ route('admin.access') }}"
                @if(request()->routeIs('admin.access')) aria-current="page" @endif
                class="inline-flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded font-body text-[14px] font-semibold {{ request()->routeIs('admin.access') ? 'bg-beige text-navy' : 'text-offwhite/85 hover:bg-white/10' }}"
            >
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">dashboard</span>
                <span>Dashboard</span>
            </a>

            <p class="pt-gutter-md px-gutter-md font-body text-[11px] font-semibold uppercase tracking-wide text-beige/80">Konten</p>
            @foreach ($contentMenu as $item)
                <a
                    href="{{ route($item['route']) }}"
                    @if(request()->routeIs($item['route'])) aria-current="page" @endif
                    class="inline-flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded font-body text-[14px] font-semibold {{ request()->routeIs($item['route']) ? 'bg-beige text-navy' : 'text-offwhite/85 hover:bg-white/10' }}"
                >
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $item['icon'] }}</span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach

            @if ($user?->isAdmin())
                <p class="pt-gutter-md px-gutter-md font-body text-[11px] font-semibold uppercase tracking-wide text-beige/80">Administrasi</p>
                @foreach ($adminMenu as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        @if(request()->routeIs($item['route'])) aria-current="page" @endif
                        class="inline-flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded font-body text-[14px] font-semibold {{ request()->routeIs($item['route']) ? 'bg-beige text-navy' : 'text-offwhite/85 hover:bg-white/10' }}"
                    >
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $item['icon'] }}</span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            @endif
        </nav>

        <div class="p-gutter-md border-t border-offwhite/15 flex flex-col gap-gutter-sm">
            <div class="flex flex-col">
                <span class="font-body text-[13px] font-semibold text-offwhite">{{ $user?->name }}</span>
                <span class="font-body text-[12px] text-beige">{{ $user?->isAdmin() ? 'Admin' : 'Editor' }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="w-full inline-flex items-center justify-center gap-gutter-xs bg-white/10 hover:bg-white/20 text-offwhite px-gutter-md py-2.5 rounded font-body text-[13px] font-semibold"
                >
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-outline-variant px-gutter-md lg:px-gutter-xl py-gutter-md flex flex-wrap items-center justify-between gap-gutter-sm">
            <h1 class="font-display text-[20px] leading-[28px] font-semibold text-navy">{{ $title ?? 'Halaman Pengelola' }}</h1>
            <a href="{{ route('public.home') }}" class="inline-flex items-center gap-gutter-xs font-body text-[13px] font-semibold text-navy hover:underline">
                <span class="material-symbols-outlined text-[18px] text-terracotta" aria-hidden="true">open_in_new</span>
                <span>Lihat Situs Publik</span>
            </a>
        </header>

        <main id="konten-admin" class="flex-1 p-gutter-md lg:p-gutter-xl">
            {{ $slot }}
        </main>
    </div>
</body>
</html>
