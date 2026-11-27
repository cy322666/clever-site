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
    ];
    $faqs = [
        ['question' => 'Нужно менять привычную работу в SQNS?', 'answer' => 'Нет. Расписание и визиты остаются в SQNS. В amoCRM передаются данные для работы с пациентами и сделками.'],
        ['question' => 'Можно создавать записи в SQNS из amoCRM?', 'answer' => 'Эта интеграция передает данные из SQNS в amoCRM. Создание записи в SQNS из карточки amoCRM нужно обсуждать отдельно.'],
        ['question' => 'Как подключиться?', 'answer' => 'Оставьте заявку. Проверим доступы к SQNS и amoCRM, настроим воронки, этапы и поля, затем проверим передачу на тестовом визите. Объем и стоимость настройки согласуем до начала работ.'],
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
    <link rel="stylesheet" href="{{ asset('assets/widgets/sqns.css') }}?v=20261127-3">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $widget->seo_title ?: $widget->title }}">
    <meta property="og:description" content="{{ $widget->seo_description ?: $widget->short_description }}">
    <meta property="og:url" content="{{ route('site.widgets.show', 'sqns') }}">
    <meta name="twitter:card" content="summary">
@endpush

@push('schema')
    <script type="application/ld+json" nonce="{{ request()->attributes->get('csp_nonce') }}">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endpush

@section('content')
    <div class="sqns-page">
        <section class="sqns-hero">
            <div class="container-wrap">
                <nav class="sqns-breadcrumb" aria-label="Хлебные крошки">
                    <a href="{{ route('site.home') }}">Главная</a><span aria-hidden="true">/</span><a href="{{ route('site.widgets.index') }}">Виджеты</a><span aria-hidden="true">/</span><span>SQNS</span>
                </nav>
                <div class="sqns-hero-grid">
                    <div>
                        <p class="sqns-kicker">Интеграция для клиник</p>
                        <h1 class="lh-title">Интеграция<br>SQNS и <span>amoCRM</span></h1>
                        <p class="sqns-lead">Записи пациентов из SQNS появляются в amoCRM. Контакты, сделки и этапы обновляются автоматически.</p>
                        <div class="sqns-hero-actions">
                            <button type="button" class="sqns-button lh-btn-primary" data-lead-open data-lead-offer="Подключение SQNS и amoCRM">Подключить интеграцию</button>
                            <a href="#sqns-pricing" class="sqns-button sqns-button-secondary lh-btn-outline">Стоимость</a>
                        </div>
                    </div>
                    <dl class="sqns-summary" aria-label="Об интеграции">
                        <div><dt>Направление обмена</dt><dd>Из SQNS в amoCRM</dd></div>
                        <div><dt>Данные</dt><dd>Визиты, контакты пациентов и статусы</dd></div>
                        <div><dt>Настройка</dt><dd>Ваши поля, этапы и воронки</dd></div>
                    </dl>
                </div>
            </div>
        </section>

        <div class="container-wrap">
            @include('site.landings.sections.cards', ['section' => [
                'kicker' => 'Возможности',
                'title' => 'Что умеет интеграция',
                'columns' => 2,
                'items' => $features,
            ]])

            <section class="sqns-section sqns-pricing-grid" id="sqns-pricing" aria-labelledby="sqns-pricing-title">
                <div class="sqns-section-copy">
                    <p class="sqns-kicker">Стоимость</p>
                    <h2 class="sqns-section-title" id="sqns-pricing-title">Стоимость интеграции</h2>
                    <p class="sqns-section-description">Выберите удобный срок использования. Возможности интеграции одинаковы для всех периодов.</p>
                </div>
                <div class="sqns-pricing lc-card">
                    <p class="sqns-price"><strong>2 990</strong> <span>руб. в месяц</span></p>
                    <p class="sqns-price-caption">За использование интеграции SQNS и amoCRM.</p>
                    <details class="sqns-periods">
                        <summary>Стоимость за несколько месяцев</summary>
                        <table><caption class="sqns-sr-only">Стоимость интеграции по периодам</caption><thead><tr><th scope="col">Период</th><th scope="col">Стоимость</th></tr></thead><tbody>
                            @foreach(array_slice($plans, 1) as $plan)
                                <tr><th scope="row">{{ $plan['period'] }}</th><td>{{ number_format($plan['price'], 0, '.', ' ') }} руб.</td></tr>
                            @endforeach
                        </tbody></table>
                    </details>
                    <p class="sqns-terms">Лицензии SQNS и amoCRM оплачиваются отдельно. Настройку и доработки согласуем перед подключением.</p>
                    <button type="button" class="sqns-button lh-btn-primary" data-lead-open data-lead-offer="Подключение SQNS и amoCRM">Обсудить подключение</button>
                </div>
            </section>

            <section class="sqns-section sqns-faq-section" aria-labelledby="sqns-faq-title">
                <p class="sqns-kicker">FAQ</p>
                <h2 class="sqns-section-title" id="sqns-faq-title">Вопросы о подключении</h2>
                <div class="sqns-faq">
                    @foreach($faqs as $faq)
                        <details><summary>{{ $faq['question'] }}<span class="sqns-faq-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></span></summary><p>{{ $faq['answer'] }}</p></details>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
@endsection
