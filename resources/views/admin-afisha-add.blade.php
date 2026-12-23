<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($afisha) ? 'Редактировать афишу' : 'Новая афиша' }} — СНАМИ</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600&family=Newsreader:wght@500&display=swap"
          rel="stylesheet">
    <link rel="stylesheet" href="{{asset("css/admin.css")}}">
</head>
<body>
<div class="app">
    <aside>
        <a class="logo" href="/">СНАМИ</a>
        <a href="/admin" class="on">Афиши</a>
        <a href="/admin/spectacles">Репертуар</a>
        <a href="/admin/members">Состав</a>
        <a href="/admin/rewards">Награды</a>
        <a href="/admin/reviews">Отзывы</a>
        <a href="/" target="_blank">Открыть сайт</a>

        <form action="/admin/logout" method="POST" style="display: inline;">
            @csrf
            <button type="submit" style="background: none; border: none; color: inherit; cursor: pointer; padding: 0; font: inherit;">Выйти</button>
        </form>
    </aside>
    <main>

        @php
            $dateValue = old('date', isset($afisha) && $afisha->date
                ? \Carbon\Carbon::parse($afisha->date)->format('Y-m-d')
                : '');

            $timeValue = old('time', isset($afisha) && $afisha->time
                ? \Carbon\Carbon::parse($afisha->time)->format('H:i')
                : '');
        @endphp
        <div class="top">
            <h1>{{ isset($afisha) ? 'Редактировать афишу' : 'Новая афиша' }}</h1>
            <a class="btn g" href="/admin">К списку</a>
        </div>

        @include('admin.feedback', ['hasFiles' => false])

        <form data-editor class="panel" method="POST" action="{{ isset($afisha) ? "/admin/afishes/$afisha->id/edit" : "/admin/afishes" }}">
            @csrf
            @if(isset($afisha))
                @method('PATCH')
            @endif

            <div class="f">
                <div class="full">
                    <label for="play">Спектакль *</label>
                    @if($spectacles->isEmpty())
                        <p>Сначала <a href="/admin/spectacles/create">добавьте спектакль</a>, чтобы назначить показ.</p>
                    @endif
                    <select id="play" name="spectacle_id" required>
                        <option value="">Выберите спектакль</option>
                        @foreach($spectacles as $spectacle)
                            <option value="{{ $spectacle->id }}" {{ old('spectacle_id', $afisha->spectacle_id ?? '') == $spectacle->id ? 'selected' : '' }}>
                                {{ $spectacle->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="d">Дата *</label>
                    <input id="d" type="date" name="date" value="{{ $dateValue }}" required>
                </div>
                <div>
                    <label for="t">Время *</label>
                    <input id="t" type="time" name="time" value="{{ $timeValue }}" required>
                </div>
                <div>
                    <label for="v">Площадка *</label>
                    <input id="v" name="address" value="{{ old('address', $afisha->address ?? '') }}" required>
                </div>
                <div>
                    <label for="pr">Цена, ₽ *</label>
                    <input id="pr" type="number" min="0" name="price" value="{{ old('price', $afisha->price ?? '') }}" required>
                </div>
                <div>
                    <label for="city">Город *</label>
                    <input id="city" name="city" value="{{ old('city', $afisha->city ?? '') }}" required>
                </div>
                <div>
                    <label for="st">Статус *</label>
                    <select id="st" name="status">
                        <option value="active" {{ old('status', $afisha->status ?? '') == 'active' ? 'selected' : '' }}>Опубликована</option>
                        <option value="pending" {{ old('status', $afisha->status ?? '') == 'pending' ? 'selected' : '' }}>Черновик</option>
                        <option value="cancelled" {{ old('status', $afisha->status ?? '') == 'cancelled' ? 'selected' : '' }}>Отменена</option>
                        <option value="completed" {{ old('status', $afisha->status ?? '') == 'completed' ? 'selected' : '' }}>Завершена</option>
                    </select>
                </div>
                <div>
                    <label for="ticket_url">Ссылка на покупку билета *</label>
                    <input type="url" placeholder="https://" name="ticket_url" id="ticket_url" required value="{{ old('ticket_url', $afisha->ticket_url ?? '') }}">
                </div>
                <div class="full">
                    <label for="ds">Описание показа</label>
                    <textarea id="ds" name="desc" aria-describedby="desc-count">{{ old('desc', $afisha->desc ?? '') }}</textarea>
                    <small id="desc-count" class="counter">До 255 символов</small>
                </div>
            </div>
            <div class="save-bar">
                <button class="btn" type="submit">Сохранить афишу</button>
            </div>
        </form>
    </main>
</div>
</body>
</html>
