@extends('site.layouts.app', [
    'title' => $widget->seo_title ?: $widget->title,
    'metaDescription' => $widget->seo_description ?: $widget->short_description,
    'canonical' => route('site.widgets.show', $widget->slug),
])

@php
    $plans = [
        ['period' => '1 месяц', 'price' => 2990],
        ['period' => '3 месяца', 'price' => 7990],
        ['period' => '6 месяцев', 'price' => 14900],
        ['period' => '12 месяцев', 'price' => 24900],
        ['period' => '24 месяца', 'price' => 39900],
    ];
    $features = [
        ['title' => 'Контакты пациентов', 'text' => 'Находит контакт по телефону или email. Если пациента еще нет в amoCRM, создает новый контакт.'],
        ['title' => 'Сделки по визитам', 'text' => 'Связывает визит со сделкой. Передает дату, время, услуги и стоимость. Если подходящей сделки нет, создает новую.'],
        ['title' => 'Обновление этапов', 'text' => 'Пациент записался, подтвердил визит, пришел или отменил запись. Сделка переходит на нужный этап amoCRM. Удаление записи тоже учитывается.'],
        ['title' => 'Ваши поля и воронки', 'text' => 'Вы выбираете воронки, этапы и поля, с которыми будет работать интеграция.'],
        ['title' => 'Загрузка визитов за период', 'text' => 'Выберите даты в кабинете Clever. Интеграция загрузит визиты из SQNS и создаст или обновит сделки в amoCRM.'],
        ['title' => 'Журнал выгрузок', 'text' => 'В кабинете Clever видно, какие визиты выгрузились в amoCRM и где возникла ошибка. Неудачную выгрузку можно запустить повторно.'],
    ];
    $faqs = [
        ['question' => 'Нужно менять привычную работу в SQNS?', 'answer' => 'Нет. Расписание и визиты остаются в SQNS. В amoCRM передаются данные для работы с пациентами и сделками.'],
        ['question' => 'Можно создавать записи в SQNS из amoCRM?', 'answer' => 'Эта интеграция передает данные из SQNS в amoCRM. Создание записи в SQNS из карточки amoCRM нужно обсуждать отдельно.'],
        ['question' => 'Как подключиться?', 'answer' => 'Начните с консультации. Разберём, как вы работаете в SQNS и amoCRM, поможем настроить воронки, этапы и поля и проверим передачу на тестовом визите.'],
    ];
    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'SoftwareApplication',
                '@id' => route('site.widgets.show', 'sqns').'#software',
                'name' => $widget->title,
                'description' => $widget->short_description,
                'url' => route('site.widgets.show', 'sqns'),
                'applicationCategory' => 'BusinessApplication',
                'operatingSystem' => 'Web',
                'publisher' => ['@id' => url('/').'#organization'],
                'offers' => array_map(static fn (array $plan): array => [
                    '@type' => 'Offer',
                    'name' => 'Интеграция SQNS и amoCRM: '.$plan['period'],
                    'price' => $plan['price'],
                    'priceCurrency' => 'RUB',
                    'url' => route('site.widgets.show', 'sqns').'#sqns-pricing',
                ], $plans),
            ],
            [
                '@type' => 'FAQPage',
                'mainEntity' => array_map(static fn (array $faq): array => [
                    '@type' => 'Question',
                    'name' => $faq['question'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer']],
                ], $faqs),
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Главная', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Виджеты', 'item' => route('site.widgets.index')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $widget->title, 'item' => route('site.widgets.show', 'sqns')],
                ],
            ],
        ],
    ];
@endphp

@push('meta')
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $widget->seo_title ?: $widget->title }}">
    <meta property="og:description" content="{{ $widget->seo_description ?: $widget->short_description }}">
    <meta property="og:url" content="{{ route('site.widgets.show', 'sqns') }}">
    <meta name="twitter:card" content="summary">
    <style>
        .sqns-demo-placeholder {
            display: grid;
            place-items: center;
            max-width: 720px;
            aspect-ratio: 16 / 9;
            margin-top: 20px;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            background: #f8fafc;
            color: #475569;
            text-align: center;
        }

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

        .sqns-pricing-layout {
            display: grid;
            grid-template-columns: minmax(0, 5fr) minmax(0, 7fr);
            grid-template-rows: auto 1fr;
            grid-template-areas: "intro prices" "action prices";
            align-items: start;
            gap: 24px clamp(32px, 6vw, 80px);
        }
        .sqns-pricing-intro { grid-area: intro; }
        .sqns-pricing-intro .site-subtitle { max-width: 38ch; }
        .sqns-pricing-table {
            grid-area: prices;
            width: 100%;
            border-bottom: 1px solid var(--site-border, #e1e4e5);
            color: var(--site-text, #17191b);
            text-align: left;
        }
        .sqns-pricing-table th,
        .sqns-pricing-table td { padding: 12px 0; }
        .sqns-pricing-table thead th {
            color: var(--site-text-muted, #646b71);
            font-size: 14px;
            font-weight: 500;
        }
        .sqns-pricing-table tbody th,
        .sqns-pricing-table tbody td {
            border-top: 1px solid var(--site-border, #e1e4e5);
            font-weight: 600;
        }
        .sqns-pricing-table :is(th, td):last-child {
            padding-left: 16px;
            text-align: right;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }
        .sqns-pricing-action { grid-area: action; }

        .sqns-feedback-panel {
            display: grid;
            grid-template-columns: minmax(0, .95fr) minmax(0, 1.05fr);
            align-items: start;
            gap: 32px;
            padding: 52px;
            border-radius: 38px;
            background: #111;
            color: #fff;
            box-shadow: 0 24px 70px rgb(0 0 0 / 18%);
        }
        .sqns-feedback-title {
            margin-top: 20px;
            font-family: 'Manrope', system-ui, sans-serif;
            font-size: clamp(36px, 5vw, 64px);
            font-weight: 700;
            line-height: 1;
        }
        .sqns-feedback-title span { color: #ff6a00; }
        .sqns-feedback-card { padding: 32px; border-radius: 30px; background: #fff; color: #0f0f0f; }
        .sqns-feedback-form { display: grid; gap: 16px; }
        .sqns-feedback-label {
            display: block;
            margin-bottom: 8px;
            color: #6f6f6f;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .sqns-feedback-input {
            display: block;
            width: 100%;
            padding: 16px 18px;
            border: 1px solid rgb(15 15 15 / 10%);
            border-radius: 18px;
            background: #fcfcfc;
            font-size: 15px;
            line-height: 1.5;
        }
        .sqns-feedback-input::placeholder { color: #666; }
        textarea.sqns-feedback-input { resize: vertical; }
        .sqns-feedback-form .lh-btn-primary { width: 100%; min-height: 58px; }
        .sqns-feedback-input[aria-invalid="true"] { border-color: #b91c1c; }
        .sqns-feedback-status { margin-bottom: 16px; }
        .sqns-feedback-error { margin-top: 4px; color: #b91c1c; font-size: 14px; }
        .sqns-feedback-note { color: var(--site-text-muted, #646b71); font-size: 13px; text-decoration: underline; }

        @media (max-width: 1100px) {
            .sqns-feedback-panel { grid-template-columns: minmax(0, 1fr); padding: 32px; }
            .sqns-feedback-title { margin-top: 0; }
        }

        @media (max-width: 767px) {
            .sqns-pricing-layout {
                grid-template-columns: minmax(0, 1fr);
                grid-template-rows: auto;
                grid-template-areas: "intro" "prices" "action";
                gap: 20px;
            }
            .sqns-feedback-panel { padding: 24px 16px; gap: 20px; border-radius: 24px; }
            .sqns-feedback-title { font-size: 28px; line-height: 1.1; }
            .sqns-feedback-card { padding: 20px; border-radius: 20px; }
            .sqns-feedback-input { font-size: 16px; }
            .sqns-feedback-form .lh-btn-primary { min-height: 48px; }
        }
    </style>
@endpush

@push('schema')
    <script type="application/ld+json" nonce="{{ request()->attributes->get('csp_nonce') }}">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endpush

@section('content')
    <div class="container-wrap landing-shell">
        @include('site.landings.sections.hero', ['landing' => null, 'section' => [
            'heading' => 'Интеграция SQNS с amoCRM для клиник',
            'lead' => 'Записи пациентов из SQNS появляются в amoCRM. Контакты, сделки и этапы обновляются автоматически. При первом подключении 7 дней бесплатно.',
            'breadcrumb' => ['url' => route('site.widgets.index'), 'label' => 'Виджеты', 'current' => 'Интеграция SQNS с amoCRM'],
            'primary_cta' => [
                'label' => 'Получить консультацию',
                'url' => route('site.contacts'),
                'offer' => 'Подключение SQNS и amoCRM',
            ],
            'secondary_cta' => ['label' => 'Стоимость', 'url' => '#sqns-pricing'],
            'show_info_panel' => false,
        ]])
    </div>

    <section class="landing-section" id="sqns-demo" aria-labelledby="sqns-demo-title">
        <div class="container-wrap">
            <h2 class="lc-title" id="sqns-demo-title">Демо интеграции</h2>
            <p class="site-subtitle"><a class="site-link" href="#sqns-setup">Инструкция по подключению</a></p>
            <p class="sqns-demo-placeholder">Видео скоро появится</p>
        </div>
    </section>

    <div class="container-wrap landing-shell">
        @include('site.landings.sections.cards', ['section' => [
            'title' => 'Что умеет интеграция',
            'columns' => 2,
            'items' => $features,
        ]])
    </div>

    <section class="landing-section" id="sqns-setup" aria-labelledby="sqns-setup-title">
        <div class="container-wrap">
            <div class="sqns-setup-content">
                <h2 class="lc-title" id="sqns-setup-title">Как подключить SQNS к amoCRM</h2>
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
            </div>
        </div>
    </section>

    <section class="landing-section" id="sqns-pricing" aria-labelledby="sqns-pricing-title">
        <div class="container-wrap sqns-pricing-layout">
            <div class="sqns-pricing-intro">
                <h2 class="lc-title" id="sqns-pricing-title">Стоимость интеграции</h2>
                <p class="site-subtitle">Цены указаны за одно подключение к аккаунту amoCRM. Лицензии SQNS и amoCRM оплачиваются отдельно.</p>
            </div>

            <table class="sqns-pricing-table" aria-labelledby="sqns-pricing-title">
                <thead>
                    <tr>
                        <th scope="col">Период</th>
                        <th scope="col">Стоимость</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($plans as $plan)
                        <tr>
                            <th scope="row">{{ $plan['period'] }}</th>
                            <td>{{ number_format($plan['price'], 0, '.', ' ') }} руб.</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="sqns-pricing-action">
                <button type="button" class="lh-btn-primary" data-lead-open data-lead-offer="Подключение SQNS и amoCRM">Получить консультацию</button>
            </div>
        </div>
    </section>

    <div class="container-wrap landing-shell">
        @include('site.landings.sections.faq', ['section' => [
            'title' => 'Вопросы о подключении',
            'items' => $faqs,
        ]])
    </div>

    <section class="landing-section" id="sqns-feedback" aria-labelledby="sqns-feedback-title">
        <div class="container-wrap">
            <div class="sqns-feedback-panel">
                <h2 class="sqns-feedback-title" id="sqns-feedback-title">Обсудим подключение <span>SQNS</span></h2>

                <div class="sqns-feedback-card">
                    @if(session('landing_form_success'))
                        <p class="sqns-feedback-status" role="status">{{ session('landing_form_success') }}</p>
                    @endif

                    <form action="{{ route('site.inquiries.store') }}" method="POST" class="sqns-feedback-form">
                        @csrf
                        <input type="hidden" name="name" value="Заявка со страницы SQNS">
                        <input type="hidden" name="landing_title" value="{{ $widget->title }}">
                        <input type="hidden" name="offer_type" value="Подключение SQNS и amoCRM">
                        <input type="hidden" name="page_url" value="{{ route('site.widgets.show', $widget->slug) }}">
                        <input type="hidden" name="form_anchor" value="sqns-feedback">

                        <div>
                            <label class="sqns-feedback-label" for="sqns-feedback-contact">Контакт</label>
                            <input class="sqns-feedback-input" id="sqns-feedback-contact" name="contact" type="text"
                                value="{{ old('form_anchor') === 'sqns-feedback' ? old('contact') : '' }}"
                                placeholder="Телефон, Telegram или email" maxlength="190" required
                                @error('contact', 'sqnsFeedback') aria-invalid="true" aria-describedby="sqns-feedback-contact-error" @enderror>
                            @error('contact', 'sqnsFeedback')
                                <p class="sqns-feedback-error" id="sqns-feedback-contact-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="sqns-feedback-label" for="sqns-feedback-message">Сообщение (необязательно)</label>
                            <textarea class="sqns-feedback-input" id="sqns-feedback-message" name="message" rows="3" maxlength="3000"
                                @error('message', 'sqnsFeedback') aria-invalid="true" aria-describedby="sqns-feedback-message-error" @enderror>{{ old('form_anchor') === 'sqns-feedback' ? old('message') : '' }}</textarea>
                            @error('message', 'sqnsFeedback')
                                <p class="sqns-feedback-error" id="sqns-feedback-message-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <button class="lh-btn-primary" type="submit">Отправить</button>
                        <p><a class="sqns-feedback-note" href="{{ route('site.policy') }}">Политика обработки персональных данных</a></p>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
