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
    $demoStatuses = [
        ['status' => 'Записан', 'stage' => 'Новая запись'],
        ['status' => 'Подтвердил', 'stage' => 'Запись подтверждена'],
        ['status' => 'Пришёл', 'stage' => 'Визит состоялся'],
        ['status' => 'Отменил', 'stage' => 'Запись отменена'],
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
        #sqns-demo .sqns-demo-board {
            margin-top: 24px;
            padding: clamp(16px, 4vw, 32px);
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            background: #f8fafc;
        }
        #sqns-demo .sqns-demo-options { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 12px; }
        #sqns-demo .sqns-demo-options label { position: relative; cursor: pointer; }
        #sqns-demo .sqns-demo-options input { position: absolute; opacity: 0; width: 1px; height: 1px; }
        #sqns-demo .sqns-demo-options span {
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            padding: 8px 14px;
            border: 1px solid #dbe1e8;
            border-radius: 10px;
            background: #fff;
            color: #111;
        }
        #sqns-demo .sqns-demo-options input:checked + span { background: #ffedd5; border-color: #ea580c; }
        #sqns-demo .sqns-demo-options input:focus-visible + span { outline: 2px solid #c2410c; outline-offset: 2px; }
        #sqns-demo .sqns-demo-flow {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
            gap: 14px;
            align-items: center;
            margin-top: 20px;
        }
        #sqns-demo .sqns-demo-card {
            height: 100%;
            padding: 18px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #fff;
        }
        #sqns-demo .sqns-demo-card h3 { font-size: 16px; font-weight: 800; margin-bottom: 12px; }
        #sqns-demo .sqns-demo-card p { color: #475569; font-size: 14px; line-height: 1.6; }
        #sqns-demo .sqns-demo-card strong { color: #111; }
        #sqns-demo .sqns-demo-arrow { font-size: 24px; color: #c2410c; text-align: center; line-height: 1; }

        @media (max-width: 640px) {
            #sqns-demo .sqns-demo-flow { grid-template-columns: minmax(0, 1fr); gap: 8px; }
            #sqns-demo .sqns-demo-arrow { transform: rotate(90deg); }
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
            <h2 class="lc-title" id="sqns-demo-title">Как визит из SQNS появляется в amoCRM</h2>
            <p class="site-subtitle">Попробуйте на тестовом визите. Названия этапов сделки можно настроить под свою воронку.</p>

            <div class="sqns-demo-board">
                <fieldset data-sqns-demo-controls hidden>
                    <legend class="font-bold">Измените статус визита в SQNS</legend>
                    <div class="sqns-demo-options">
                        @foreach($demoStatuses as $demoStatus)
                            <label>
                                <input type="radio" name="sqns-demo-status" value="{{ $demoStatus['status'] }}" data-stage="{{ $demoStatus['stage'] }}" @checked($loop->first)>
                                <span>{{ $demoStatus['status'] }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <div class="sqns-demo-flow">
                    <div class="sqns-demo-card">
                        <h3>Визит в SQNS</h3>
                        <p>Тестовый пациент · Приём в 14:30</p>
                        <p>Статус визита <strong data-sqns-demo-status>{{ $demoStatuses[0]['status'] }}</strong></p>
                    </div>

                    <span class="sqns-demo-arrow" aria-hidden="true">→</span>

                    <div class="sqns-demo-card">
                        <h3>Сделка в amoCRM</h3>
                        <p>Тестовый пациент · Приём в 14:30</p>
                        <p aria-live="polite" aria-atomic="true">Этап сделки <strong data-sqns-demo-stage>{{ $demoStatuses[0]['stage'] }}</strong></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container-wrap landing-shell">
        @include('site.landings.sections.cards', ['section' => [
            'title' => 'Что умеет интеграция',
            'columns' => 2,
            'items' => $features,
        ]])
    </div>

    <section class="site-section" id="sqns-pricing" aria-labelledby="sqns-pricing-title">
        <div class="container-wrap">
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="grid gap-4 border-b border-slate-200 bg-slate-950 p-6 text-white md:grid-cols-[minmax(0,1fr)_auto] md:items-end md:p-8">
                    <h2 class="text-3xl font-black tracking-tight md:text-4xl" id="sqns-pricing-title">Стоимость интеграции</h2>
                    <p class="max-w-md text-sm leading-7 text-white/72">Цены указаны за одно подключение к аккаунту amoCRM. Лицензии SQNS и amoCRM оплачиваются отдельно.</p>
                </div>

                <table class="w-full text-left" aria-labelledby="sqns-pricing-title">
                    <thead class="bg-slate-50 text-xs font-extrabold uppercase tracking-[0.08em] text-slate-500">
                        <tr>
                            <th scope="col" class="px-5 py-4">Период</th>
                            <th scope="col" class="px-5 py-4 text-right">Стоимость</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach($plans as $plan)
                            <tr class="transition hover:bg-orange-50/40">
                                <th scope="row" class="px-5 py-5 text-lg font-black text-slate-950">{{ $plan['period'] }}</th>
                                <td class="px-5 py-5 text-right font-black text-slate-950">{{ number_format($plan['price'], 0, '.', ' ') }} руб.</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="border-t border-slate-200 p-6 md:p-8">
                    <button type="button" class="lh-btn-primary" data-lead-open data-lead-offer="Подключение SQNS и amoCRM">Получить консультацию</button>
                </div>
            </div>
        </div>
    </section>

    <div class="container-wrap landing-shell">
        @include('site.landings.sections.faq', ['section' => [
            'title' => 'Вопросы о подключении',
            'items' => $faqs,
        ]])
    </div>
@endsection

@push('scripts')
    <script nonce="{{ request()->attributes->get('csp_nonce') }}">
        (() => {
            const demo = document.getElementById('sqns-demo');
            const controls = demo.querySelector('[data-sqns-demo-controls]');
            const status = demo.querySelector('[data-sqns-demo-status]');
            const stage = demo.querySelector('[data-sqns-demo-stage]');

            controls.addEventListener('change', ({ target }) => {
                status.textContent = target.value;
                stage.textContent = target.dataset.stage;
            });
            controls.hidden = false;
        })();
    </script>
@endpush
