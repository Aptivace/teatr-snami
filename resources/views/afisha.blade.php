@extends('theatre')
@section('title')Афиша@endsection

@section('content')
    <section class="sec">
        <div class="wrap">
            <h1>Афиша</h1>
            <div class="chips">
                @if(count($availableMonths) > 0)
                    <a class="chip {{ !request('month') ? 'on' : '' }}" href="/afisha">Все</a>
                    @foreach($availableMonths as $monthNumber)
                        @php
                            // Получаем название месяца на русском языке через Carbon
                            $monthName = \Carbon\Carbon::create()->day(1)->month($monthNumber)->locale('ru')->translatedFormat('F');
                        @endphp
                        <a class="chip {{ request('month') == $monthNumber ? 'on' : '' }}"
                           href="{{ "/afisha?month=$monthNumber" }}">
                            {{ mb_convert_case($monthName, MB_CASE_TITLE, 'UTF-8') }}
                        </a>
                    @endforeach
                @endif
            </div>
            @forelse($pending_afishes as $afisha)
                <a class="date listing" href="{{ "/afisha/$afisha->id" }}">
                    <div class="d">
                        {{ \Carbon\Carbon::parse($afisha->date)->locale('ru')->translatedFormat('d M') }}
                    </div>
                    @if($image = $afisha->spectacle->images[1] ?? $afisha->spectacle->images[0] ?? null)
                        <img class="thumb" src="{{ asset('storage/'.$image) }}" loading="lazy" alt="">
                    @endif
                    <div class="i">
                        <b>{{ $afisha->spectacle->name }}</b>
                        <span class="mut">
                            {{ \Carbon\Carbon::parse($afisha->date)->locale('ru')->translatedFormat('l') }}, {{ $afisha->time }} · {{ $afisha->city }}, {{ $afisha->address }} · {{ $afisha->price > 0 ? "от {$afisha->price} ₽" : 'вход свободный' }}
                        </span>
                    </div>
                    <span class="btn">Подробнее</span>
                </a>
            @empty
                <p>На эти даты показов нет.</p>
            @endforelse
        </div>
    </section>
    <section class="sec alt">
        <div class="wrap">
            <div class="sec-h">
                <h2>Прошедшие показы</h2>
                <a href="/reviews">Отзывы зрителей</a>
            </div>
            <div class="grid">
                @forelse($expired_afishes as $expired)
                    <a class="card past" href="{{ "/afisha/$expired->id" }}">
                        @if($image = $expired->spectacle->images[1] ?? $expired->spectacle->images[0] ?? null)
                        <div class="ph w">
                            <img src="{{asset('storage/' . $image)}}"
                                 alt="{{$expired->spectacle->name}}">
                        </div>
                        @endif
                        <div class="b">
                            <span
                                class="tag">Состоялось {{ \Carbon\Carbon::parse($expired->date)->locale('ru')->translatedFormat('d F') }}</span>
                            <h3>{{ $expired->spectacle->name ?? 'Название спектакля' }}</h3>
                            <span class="mut">{{ $expired->address }}</span>
                        </div>
                    </a>
                @empty
                    <p>Прошедших событий пока нет.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
