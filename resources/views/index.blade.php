@extends('theatre')
@section('title')Главная@endsection

@section('content')
    <section class="hero">
        <div class="wrap">
            <div class="intro">
                <h1>СНАМи</h1>
                <p>Театральный союз актёров и режиссёров.<br>Камерные и большие спектакли</p>
                <div class="acts">
                    <a class="btn" href="/afisha">Выбрать спектакль</a>
                    <a class="ghost" href="/repertuar">Весь репертуар</a>
                </div>
            </div>
            <div class="stage" aria-hidden="true">
                <img class="light" src="{{ asset('assets/light.svg') }}" alt="">
                <img class="actors" src="{{ asset('assets/silueti.png') }}" alt="">
            </div>
        </div>
    </section>
    <section class="sec alt">
        <div class="wrap">
            <div class="sec-h"><h2>Ближайшие показы</h2><a href="/afisha">Вся афиша</a></div>
            @forelse($afishes as $afisha)
                <a class="date" href="/afisha/{{$afisha->id}}">
                    <div class="d">{{ \Carbon\Carbon::parse($afisha->date)->locale('ru')->translatedFormat('d M') }}</div>
                    <div class="i"><b>{{$afisha->spectacle->name}}</b><span class="mut">{{$afisha->city}}, {{$afisha->time}} · {{$afisha->address}}</span>
                    </div>
                    <span class="btn">Билеты</span></a>
            @empty
                <p class="mut">Новых дат пока нет.</p>
            @endforelse
        </div>
    </section>
    <section class="sec">
        <div class="wrap">
            <div class="sec-h"><h2>Репертуар</h2><a href="/repertuar">Все спектакли</a></div>
            @include('play-list')
        </div>
    </section>
    <section class="sec alt">
        <div class="wrap {{ $rewards->isNotEmpty() ? 'split' : '' }}">
            <div><h2>О театре</h2>
                <p class="lead">В труппе — актёры разных поколений, а в
                    репертуаре — классика, современная драматургия и экспериментальные постановки. Мы любим, когда зал дышит вместе со сценой.</p><a
                    class="ghost" href="/members">Познакомиться с труппой</a></div>
            <div>
                @if($rewards->isNotEmpty())
                <h3>Награды</h3>
                @foreach($rewards->take(3) as $reward)
                    <div class="award"><b>{{ $reward->name }}</b><span
                            class="mut">{{ $reward->year }}, {{ $reward->festival_name }}{{ $reward->spectacle ? " · «{$reward->spectacle->name}»" : '' }}</span>
                    </div>
                @endforeach
                @if($rewards->count() > 3)
                    <details class="awards-more">
                        <summary>Показать все ({{ $rewards->count() }})</summary>
                        @foreach($rewards->slice(3) as $reward)
                            <div class="award"><b>{{ $reward->name }}</b><span
                                    class="mut">{{ $reward->year }}, {{ $reward->festival_name }}{{ $reward->spectacle ? " · «{$reward->spectacle->name}»" : '' }}</span>
                            </div>
                        @endforeach
                    </details>
                @endif
                @endif
            </div>
        </div>
    </section>
    @if($reviews->isNotEmpty())
    <section class="sec">
        <div class="wrap">
            <div class="sec-h"><h2>Говорят зрители</h2><a href="/reviews">Все отзывы</a></div>
            <div class="grid">
                @foreach($reviews as $review)
                    <figure class="quote"><p>{{$review->text}}</p>
                        <figcaption class="mut">{{$review->username}}</figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endsection
