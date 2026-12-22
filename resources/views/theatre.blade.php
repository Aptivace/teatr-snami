<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — Театр СНАМи</title>
    <link rel="icon" href="{{ asset('assets/seal.svg') }}">
    <script>
        // Apply the browser preference before the first paint.
        const systemTheme = window.matchMedia('(prefers-color-scheme: dark)');
        function applyTheme(mode) {
            const root = document.documentElement;
            root.dataset.themeMode = mode === 'dark' || mode === 'light' ? mode : 'system';
            root.dataset.theme = root.dataset.themeMode === 'system'
                ? (systemTheme.matches ? 'dark' : 'light')
                : root.dataset.themeMode;
        }
        let savedTheme;
        try { savedTheme = localStorage.getItem('snami-theme'); } catch {}
        applyTheme(savedTheme);
    </script>
    <link rel="preload" href="{{ asset('assets/fonts/aubrey.ttf') }}" as="font" type="font/ttf" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <script defer src="{{ asset('js/theatre.js') }}"></script>
</head>
<body>
@php
    $links = ['afisha' => 'Афиша', 'repertuar' => 'Репертуар', 'members' => 'Состав', 'reviews' => 'Отзывы'];
@endphp
<header>
    <div class="wrap bar">
        <a class="logo" href="/"><img width="48" height="48" src="{{ asset('assets/seal.svg') }}" alt="">Театр СНАМи</a>
        <div class="theme">
            <select aria-label="Тема оформления">
                <option value="system">Как в системе</option>
                <option value="light">Светлая</option>
                <option value="dark">Тёмная</option>
            </select>
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true">
                <g class="monitor"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M12 17v4M8 21h8"/></g>
                <path class="moon" d="M21 13A9 9 0 0 1 11 3a9 9 0 1 0 10 10Z"/>
                <g class="sun"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1 1m12 12 1 1M5 19l1-1M18 6l1-1"/></g>
            </svg>
        </div>
        <button class="burger" aria-controls="menu" aria-expanded="false">Меню</button>
        <nav id="menu" aria-label="Основное меню">
            @foreach($links as $path => $label)
                <a href="/{{ $path }}" @if(request()->is($path, $path.'/*')) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
        <a class="header-link btn" href="/afisha">Выбрать дату</a>
    </div>
</header>
<main>
    @yield('content')
</main>
<footer>
    <div class="wrap">
        <div class="g">
            <a class="logo" href="/"><img width="48" height="48" src="{{ asset('assets/seal.svg') }}" alt="">Театр СНАМи</a>
            <nav aria-label="Разделы сайта">
                @foreach($links as $path => $label)
                    <a href="/{{ $path }}">{{ $label }}</a>
                @endforeach
            </nav>
            <div>
                <a href="tel:+79172393436">+7 917 239-34-36</a>
                <a href="mailto:teatrsnami@gmail.com">teatrsnami@gmail.com</a>
            </div>
        </div>
        <small>© {{ now()->year }} Театр СНАМи</small>
    </div>
</footer>
@stack('scripts')
</body>
</html>
