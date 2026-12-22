@extends('theatre')
@section('title'){{ $afisha->spectacle->name ?? 'Спектакль' }}@endsection

@section('content')
    <section class="sec">
        <div class="wrap split">
            @if(!empty($afisha->spectacle->images[0]))
            <div class="ph">
                <img src="{{asset('storage/' . $afisha->spectacle->images[0])}}" alt="{{$afisha->spectacle->name}}">
            </div>
            @endif
            <div>
                <h1>
                    {{ $afisha->spectacle->name ?? 'Название спектакля' }}
                </h1>
                <div class="facts">
                    <div><span>Площадка</span>{{ $afisha->address }}</div>
                    <div><span>Стоимость</span>{{ $afisha->price > 0 ? "от {$afisha->price} ₽" : 'вход свободный' }}</div>
                    <div><span>Длительность</span>{{ $afisha->spectacle->duration_text}}</div>
                    <div><span>Возраст</span>{{ $afisha->spectacle->age }}+</div>
                    <div><span>Город</span>{{ $afisha->city }}</div>
                    <div><span>Дата и время</span>{{ $afisha->date->locale('ru')->translatedFormat('d F, l') }}, {{ $afisha->time }}</div>
                </div>
                <div class="desc">
                    {{ App\Support\Text::rich($afisha->desc ?? $afisha->spectacle->desc) }}
                </div>
                <div class="acts">
                    @if($afisha->ticket_url)
                        <a class="btn" href="{{ $afisha->ticket_url }}" target="_blank">Купить билет</a>
                    @endif
                    @if($afisha->spectacle)
                        <a class="ghost" href="{{ "/repertuar/{$afisha->spectacle->id}" }}">О спектакле</a>
                    @endif
                </div>
            </div>
        </div>
    </section>
    @if(isset($otherDates) && $otherDates->isNotEmpty())
        <section class="sec alt">
            <div class="wrap">
                <h2>Другие даты</h2>
                @foreach($otherDates as $other)
                    <a class="date" href="{{ "/afisha/$other->id" }}">
                        <div class="d">{{ \Carbon\Carbon::parse($other->date)->locale('ru')->translatedFormat('d M') }}</div>
                        <div class="i">
                            <b>{{ $other->spectacle->name }}</b>
                            <span class="mut">{{ \Carbon\Carbon::parse($other->date)->locale('ru')->translatedFormat('l') }}, {{ $other->time }} </span>
                        </div>
                        <span class="btn">Подробнее</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
@endsection
