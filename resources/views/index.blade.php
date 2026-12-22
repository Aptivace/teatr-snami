@extends('theatre')
@section('title')Главная@endsection

@section('content')
    <section class="overture">
        <div class="wing left" aria-hidden="true"></div>
        <div class="wing right" aria-hidden="true"></div>
        <h1 class="signature" aria-label="Театр СНАМи">
            <span class="letters" aria-hidden="true"></span>
            <span class="initial" aria-hidden="true"></span>
            <span class="ensemble" aria-hidden="true"></span>
        </h1>
        <a class="down" href="#programme">Ближайшие показы
            <svg width="18" height="20" viewBox="0 0 18 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M9 1v17m-6-6 6 6 6-6"/></svg>
        </a>
    </section>
    <section id="programme" class="sec">
        <div class="wrap">
            <div class="sec-h">
                <h2>Афиша</h2>
                <a href="/afisha">Все даты</a>
            </div>
            <div class="shows">
                @forelse($afishes->take(3) as $afisha)
                    @php($play = $afisha->spectacle)
                    <a class="show" href="/afisha/{{ $afisha->id }}">
                        <div class="when">
                            <time datetime="{{ $afisha->date->toDateString() }}">{{ $afisha->date->locale('ru')->isoFormat('D MMMM') }}</time>
                            <span>{{ $afisha->date->locale('ru')->isoFormat('dd') }} · {{ $afisha->time }}</span>
                        </div>
                        @if($image = $play->images[1] ?? $play->images[0] ?? null)
                            <div class="ph w"><img src="{{ asset('storage/'.$image) }}" alt=""></div>
                        @endif
                        <h3>{{ $play->name }}</h3>
                        <p>{{ $afisha->city }} · {{ $afisha->address }}</p>
                        <span class="mut">{{ $play->genre }} · {{ $play->age }}+</span>
                    </a>
                @empty
                    <p>Пока нет новых дат. <a class="ghost" href="/repertuar">Посмотреть спектакли</a></p>
                @endforelse
            </div>
        </div>
    </section>
    <section class="sec catalogue">
        <div class="wrap">
            <div class="sec-h"><h2>Репертуар</h2><a href="/repertuar">Все спектакли</a></div>
            @include('play-list')
        </div>
    </section>
    <section id="about" class="sec alt">
        <div class="wrap {{ $rewards->isNotEmpty() ? 'split' : '' }}">
            <div>
                <h2>О театре</h2>
                <p class="lead">«СНАМи» — союз актёров и режиссёров. Мы играем и в больших залах, и на камерных площадках, где до первого ряда всего пара шагов.</p>
                <a class="ghost" href="/members">Кто выходит на сцену</a>
            </div>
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
