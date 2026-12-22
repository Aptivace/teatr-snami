@extends('theatre')
@section('title')Отзывы@endsection

@section('content')
    <section class="sec">
        <div class="wrap">
            <h1>Отзывы</h1>
            <p class="lead">Что говорят зрители о наших спектаклях.</p>
            <div class="split">
                <div>
                    @forelse($reviews as $review)
                        <figure class="quote"><p>{{$review->text}}</p>
                            <figcaption class="mut">{{$review->username}} · <a
                                    href="/repertuar/{{$review->spectacle->id}}">{{$review->spectacle->name}}</a> ·
                                {{$review->created_at->format('d.m.Y')}}
                            </figcaption>
                        </figure>
                    @empty
                    <p class="mut">Здесь появятся первые отзывы зрителей.</p>
                @endforelse
                </div>
                <form class="quote" method="POST" action="/reviews">
                    @csrf
                    @if(session('success'))
                        <p role="status">{{ session('success') }}</p>
                    @endif
                    @if(isset($errors) && $errors->any())
                        <p role="alert">{{ $errors->first() }}</p>
                    @endif
                    <h3>Оставить отзыв</h3>
                    <p class="mut">Отзыв появится на сайте после проверки.</p>
                    <label for="n">Ваше имя</label><input id="n" name="username" required value="{{ old('username') }}">
                    <label for="p">Спектакль</label><select id="p" name="spectacle_id" required>
                        <option value="">Не выбран</option>
                        @foreach($repertuar as $play)
                            <option value="{{$play->id}}" @selected(old('spectacle_id') == $play->id)>{{$play->name}}</option>
                        @endforeach
                    </select>
                    <label for="t">Отзыв</label><textarea id="t" name="text" rows="5" required>{{ old('text') }}</textarea>
                    <button class="btn" type="submit">Отправить отзыв</button>
                </form>
            </div>
        </div>
    </section>
@endsection
