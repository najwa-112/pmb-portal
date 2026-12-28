<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Masuk ke halaman pengelola Portal Informasi Penerimaan Mahasiswa Baru Politeknik Negeri Banjarmasin.">
    <title>Masuk Pengelola — PMB Poliban</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Text:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-beige-soft text-navy">
    <header class="bg-navy text-offwhite border-b border-offwhite/15">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg h-[72px] flex items-center justify-between gap-gutter-md">
            <a href="{{ route('public.home') }}" class="flex items-center gap-gutter-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-beige rounded">
                <div class="w-10 h-10 rounded bg-beige text-navy flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">school</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-display text-[16px] leading-tight font-semibold">PMB Poliban</span>
                    <span class="font-body text-[12px] leading-tight text-beige">Halaman Pengelola</span>
                </div>
            </a>

            <a href="{{ route('public.home') }}" class="inline-flex items-center gap-gutter-xs font-body text-[14px] font-semibold text-beige hover:text-offwhite">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Situs Publik</span>
            </a>
        </div>
    </header>

    <main id="konten-utama" class="flex-1 flex items-center justify-center px-gutter-md py-section-md">
        <div class="w-full max-w-md bg-white border border-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <span class="inline-flex w-fit items-center px-2.5 py-0.5 rounded-full bg-terracotta-tint text-navy border border-terracotta/25 font-body text-[12px] font-semibold">
                    Akses Pengelola
                </span>
                <h1 class="font-display text-[28px] leading-[36px] font-bold text-navy">Masuk ke Halaman Admin</h1>
                <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty">
                    Gunakan akun Admin atau Editor untuk mengelola informasi Penerimaan Mahasiswa Baru Poliban.
                </p>
            </div>

            @if (session('status'))
                <div role="status" class="rounded-md bg-beige-soft border border-outline-variant p-gutter-md font-body text-[13px] text-navy">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="rounded-md bg-terracotta-tint border border-terracotta p-gutter-md flex items-start gap-gutter-sm">
                    <span class="material-symbols-outlined text-[20px] text-terracotta shrink-0 mt-0.5" aria-hidden="true">error</span>
                    <ul class="list-disc pl-4 flex flex-col gap-gutter-xs font-body text-[13px] text-navy">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-gutter-lg">
                @csrf

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-body text-[13px] font-semibold text-navy">Email <span class="text-terracotta">*</span></span>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        autocomplete="username"
                        required
                        autofocus
                        placeholder="nama@poliban.test"
                        class="w-full rounded border border-outline-variant bg-offwhite px-gutter-md py-2.5 font-body text-[14px] text-navy placeholder:text-ink-muted focus:border-navy focus:ring-2 focus:ring-navy/20 focus:outline-none"
                    >
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-body text-[13px] font-semibold text-navy">Password <span class="text-terracotta">*</span></span>
                    <input
                        type="password"
                        name="password"
                        autocomplete="current-password"
                        required
                        placeholder="Masukkan password"
                        class="w-full rounded border border-outline-variant bg-offwhite px-gutter-md py-2.5 font-body text-[14px] text-navy placeholder:text-ink-muted focus:border-navy focus:ring-2 focus:ring-navy/20 focus:outline-none"
                    >
                </label>

                <label class="inline-flex items-center gap-gutter-sm font-body text-[13px] text-ink-muted cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-outline text-terracotta focus:ring-navy/20">
                    <span>Ingat saya pada perangkat ini</span>
                </label>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-gutter-xs bg-terracotta text-navy-deep px-gutter-lg py-3 rounded font-body text-[14px] font-semibold hover:opacity-95 transition-colors duration-150"
                >
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">login</span>
                    <span>Masuk</span>
                </button>
            </form>

            <div class="pt-gutter-md border-t border-outline-variant flex items-start gap-gutter-sm">
                <span class="material-symbols-outlined text-[20px] text-terracotta shrink-0 mt-0.5" aria-hidden="true">info</span>
                <p class="font-body text-[12px] leading-[18px] text-ink-muted text-pretty">
                    Akun pengelola dibuat oleh Administrator melalui seeder dengan kredensial dari environment. Jika lupa password, hubungi Administrator sistem.
                </p>
            </div>
        </div>
    </main>

    <footer class="bg-navy text-beige border-t border-offwhite/15 py-gutter-md">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg flex flex-col sm:flex-row items-center justify-between gap-gutter-sm font-body text-[12px]">
            <span>Portal Informasi PMB Poliban — Halaman Pengelola</span>
            <span>Politeknik Negeri Banjarmasin</span>
        </div>
    </footer>
</body>
</html>
