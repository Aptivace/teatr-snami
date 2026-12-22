@extends('theatre')
@section('title')Репертуар@endsection

@section('content')
    <section class="sec repertoire">
        <div class="wrap">
            <h1>Репертуар</h1>
            @include('play-list')
        </div>
    </section>
@endsection
