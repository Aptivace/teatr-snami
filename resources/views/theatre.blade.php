<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — Театр СНАМи</title>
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
        <a class="logo" href="/">Театр СНАМи</a>
        <button class="burger" aria-controls="menu" aria-expanded="false">Меню</button>
        <nav id="menu" aria-label="Основное меню">
            @foreach($links as $path => $label)
                <a href="/{{ $path }}" @if(request()->is($path, $path.'/*')) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
    </div>
</header>
<main>
    @yield('content')
</main>
<footer>
    <div class="wrap">
        <div class="g">
            <a class="logo" href="/">Театр СНАМи</a>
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
