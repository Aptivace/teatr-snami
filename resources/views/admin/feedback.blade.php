@if(session('success'))
    <div class="notice notice-ok" role="status">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M5 12l5 5L20 6"/>
        </svg>
        <span>{{ session('success') }}</span>
        <button type="button" aria-label="Закрыть уведомление" hidden>×</button>
    </div>
@endif
<div id="validation" class="notice notice-error" role="alert" tabindex="-1" @if(!$errors->any()) hidden @endif>
    @if($errors->any())
        <strong>Проверьте введённые данные</strong>
        <ul>
            @foreach($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
        @if(isset($hasFiles) && $hasFiles)
            <p>Если вы добавляли файлы, выберите их ещё раз.</p>
        @endif
    @endif
</div>
<script src="{{ asset('js/admin-feedback.js') }}" defer></script>
