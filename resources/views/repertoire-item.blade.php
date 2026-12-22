@extends('theatre')
@section('title'){{$play->name}}@endsection

@section('content')
    <section class="sec">
        <div class="wrap split">
            @if(!empty($play->images[0]))
            <div class="ph">
                <img src="{{asset('storage/' . $play->images[0])}}" alt="{{$play->name}}">
            </div>
            @endif
            <div>
                <h1>{{$play->name}}</h1>
                <div class="facts">
                    <div><span>Режиссёр</span>{{$play->director}}</div>
                    <div><span>Жанр</span>{{$play->genre}}</div>
                    <div><span>Длительность</span>{{$play->duration_text}}</div>
                    <div><span>Возраст</span>{{$play->age}}+</div>
                </div>
                <div class="desc">{{ \App\Support\Text::rich($play->desc) }}</div>
                <a class="btn" href="#dates">Ближайшие показы</a>
            </div>
        </div>
    </section>
    @php $gallery = collect($play->images)->slice(1)->values(); @endphp
    @if($gallery->isNotEmpty())
        <section class="sec alt">
            <div class="wrap">
                <h2>Фотографии</h2>
                <div class="gallery">
                    @foreach($gallery as $i => $img)
                        <button type="button" class="gallery-item" aria-label="Открыть фото {{ $i + 1 }}">
                            <img src="{{ asset('storage/' . $img) }}" alt="{{ $play->name }}, фото {{ $i + 1 }}" loading="lazy">
                        </button>
                    @endforeach
                </div>
            </div>
        </section>
        <dialog id="lightbox" class="lightbox">
            <button type="button" class="lb-close" aria-label="Закрыть">✕</button>
            <button type="button" class="lb-nav lb-prev" aria-label="Назад">‹</button>
            <img id="lb-img" alt="">
            <button type="button" class="lb-nav lb-next" aria-label="Вперёд">›</button>
            <div class="lb-count" id="lb-count"></div>
        </dialog>
    @endif
    @if($actors->isNotEmpty())
    <section class="sec">
        <div class="wrap">
            <h2>В ролях</h2>
            <div class="grid people">
                @foreach($actors as $actor)
                    <article class="person">
                        <div class="ph sq"><img src="{{asset('storage/' . $actor->image)}}" alt="{{$actor->name}}"></div>
                        <h3>{{$actor->name}}</h3><span class="mut">{{$actor->role}}</span></article>
                @endforeach
            </div>
        </div>
    </section>
    @endif
    <section class="sec alt">
        <div class="wrap split">
            <div id="dates"><h2>Ближайшие показы</h2>
                @forelse($afishes as $afisha)
                    <a class="date" href="/afisha/{{$afisha->id}}">
                        <div class="d">{{ \Carbon\Carbon::parse($afisha->date)->locale('ru')->translatedFormat('d M') }}</div>
                        <div class="i"><b>{{$afisha->time}}</b><span class="mut">{{$afisha->city}}</span></div>
                        <span class="btn">Билеты</span></a>
                @empty
                    <p class="mut">Новых дат пока нет.</p>
                @endforelse
            </div>
            @if($rewards->isNotEmpty())
            <div><h2>Награды спектакля</h2>
                @foreach($rewards as $reward)
                    <a href="{{asset('storage/' . $reward->url)}}" target="_blank">
                        <div class="award"><b>{{$reward->name}}</b><span class="mut">{{$reward->year}}, {{$reward->festival_name}}</span></div>
                    </a>
                @endforeach
            </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<script>
    (() => {
        const dlg = document.getElementById('lightbox');
        if (!dlg) return;

        const items = [...document.querySelectorAll('.gallery-item')];
        const img = document.getElementById('lb-img');
        const counter = document.getElementById('lb-count');
        let cur = 0;

        const show = (i) => {
            cur = (i + items.length) % items.length;
            const src = items[cur].querySelector('img');
            img.src = src.src;
            img.alt = src.alt;
            if (dlg.open && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
                img.animate([{clipPath:'inset(0 50%)'}, {clipPath:'inset(0 0)'}], {duration:360, easing:'ease-out'});
            }
            counter.textContent = `${cur + 1} / ${items.length}`;
        };

        items.forEach((btn, i) => btn.addEventListener('click', () => {
            show(i);
            dlg.showModal();
        }));

        dlg.querySelector('.lb-close').addEventListener('click', () => dlg.close());
        dlg.querySelector('.lb-prev').addEventListener('click', () => show(cur - 1));
        dlg.querySelector('.lb-next').addEventListener('click', () => show(cur + 1));

        // клик по тёмному фону закрывает
        dlg.addEventListener('click', (e) => {
            if (e.target === dlg) dlg.close();
        });

        // стрелки на клавиатуре (Esc закрывает сам dialog)
        dlg.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') show(cur - 1);
            if (e.key === 'ArrowRight') show(cur + 1);
        });

        // свайп на телефоне
        let x0 = null;
        dlg.addEventListener('touchstart', (e) => { x0 = e.touches[0].clientX; }, {passive: true});
        dlg.addEventListener('touchend', (e) => {
            if (x0 === null) return;
            const dx = e.changedTouches[0].clientX - x0;
            if (Math.abs(dx) > 50) show(cur + (dx < 0 ? 1 : -1));
            x0 = null;
        });
    })();
</script>
@endpush
