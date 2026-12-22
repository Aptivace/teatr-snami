<div class="grid">
    @forelse($repertuar as $play)
        <a class="card" href="/repertuar/{{ $play->id }}">
            @if($image = $play->images[1] ?? $play->images[0] ?? null)
                <div class="ph w"><img loading="lazy" src="{{ asset('storage/'.$image) }}" alt=""></div>
            @endif
            <div class="b">
                <span class="tag">{{ $play->genre }} · {{ $play->age }}+</span>
                <h3>{{ $play->name }}</h3>
                <span class="director">Режиссёр — {{ $play->director }}</span>
                <span class="mut">{{ $play->short_desc }}</span>
            </div>
        </a>
    @empty
        <p class="mut">Постановки пока не опубликованы.</p>
    @endforelse
</div>
