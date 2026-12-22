@extends('theatre')
@section('title')Репертуар@endsection

@section('content')
    <section class="sec">
        <div class="wrap">
            <h1>Репертуар</h1>
            <p class="lead">Спектакли, которые мы играем сейчас.</p>
            @include('play-list')
        </div>
    </section>
@endsection
