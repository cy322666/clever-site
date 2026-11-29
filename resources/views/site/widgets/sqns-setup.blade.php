@extends('site.layouts.app', [
    'title' => 'Как подключить SQNS к amoCRM | Clever',
    'metaDescription' => 'Как установить виджет Clever, настроить обмен между SQNS и amoCRM и проверить тестовый визит.',
    'canonical' => route('site.widgets.sqns.setup'),
])

@push('meta')
    <style>
        .sqns-setup-content { max-width: 760px; margin-inline: auto; }
        .sqns-setup-steps { margin-top: 24px; padding: 0; list-style: none; counter-reset: sqns-step; }
        .sqns-setup-steps > li {
            display: grid;
            grid-template-columns: 32px minmax(0, 1fr);
            gap: 12px;
            padding-block: 16px;
            border-top: 1px solid var(--site-border, #e1e4e5);
            counter-increment: sqns-step;
        }
        .sqns-setup-steps > li::before {
            content: counter(sqns-step);
            color: #b94d0b;
            font-weight: 700;
        }
        .sqns-setup-steps h3 { font-weight: 700; color: var(--site-text, #17191b); }
        .sqns-setup-steps p { margin-top: 6px; color: var(--site-text-soft, #53595f); line-height: 1.65; }
    </style>
@endpush

@section('content')
    <section class="landing-section" id="sqns-setup" aria-labelledby="sqns-setup-title">
        <div class="container-wrap">
            <div class="sqns-setup-content">
                <a class="site-link" href="{{ route('site.widgets.show', 'sqns') }}">← К интеграции SQNS</a>
                <h1 class="site-title" id="sqns-setup-title">Как подключить SQNS к amoCRM</h1>
                <p class="site-subtitle">Понадобятся доступ администратора amoCRM и email с паролем от аккаунта SQNS.</p>

                <ol class="sqns-setup-steps" role="list">
                    <li>
                        <div>
                            <h3>Установите виджет в amoCRM</h3>
                            <p>Откройте амоМаркет под администратором, найдите «Интеграция с SQNS» от Clever, установите виджет и подтвердите доступ к нужному аккаунту amoCRM.</p>
                        </div>
                    </li>
                    <li>
                        <div>
                            <h3>Откройте настройки SQNS в Clever</h3>
                            <p>В <a class="site-link" href="https://app.clevercrm.pro/panel/login">кабинете Clever</a> откройте «Интеграции» → «Отраслевые» → SQNS. Если доступна кнопка «Подключить amoCRM», подтвердите подключение аккаунта. Если интеграция выключена, нажмите «Включить».</p>
                        </div>
                    </li>
                    <li>
                        <div>
                            <h3>Выберите воронки, этапы и поля</h3>
                            <p>Введите email и пароль SQNS. Выберите воронки и укажите этапы amoCRM для пяти событий: запись, подтверждение, приход, отмена и удаление записи. При необходимости укажите ответственного и настройте «Соотношение полей amoCRM» во вкладках «Сделка» и «Контакт».</p>
                        </div>
                    </li>
                    <li>
                        <div>
                            <h3>Нажмите «Подключить SQNS»</h3>
                            <p>После подключения кабинет покажет сообщение «SQNS подключён, webhook зарегистрирован».</p>
                        </div>
                    </li>
                    <li>
                        <div>
                            <h3>Проверьте тестовую запись</h3>
                            <p>Создайте тестовую запись в SQNS. В кабинете Clever откройте «История», проверьте отметку «Выгружен» и перейдите в сделку amoCRM. Измените статус записи в SQNS и убедитесь, что сделка перешла на выбранный этап.</p>
                        </div>
                    </li>
                </ol>

                <p class="site-subtitle">Чтобы перенести прошлые записи, нажмите «Загрузить визиты» и укажите даты. Если отдельный визит завершился ошибкой, откройте «История» и нажмите «Повторить» рядом с ним.</p>
                <p class="site-subtitle"><a class="site-link" href="{{ route('site.widgets.show', 'sqns') }}#sqns-feedback">Получить помощь с подключением</a></p>
            </div>
        </div>
    </section>
@endsection
