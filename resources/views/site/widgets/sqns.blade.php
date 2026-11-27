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
