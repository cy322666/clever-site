<?php

namespace Tests\Feature\Public;

use App\Models\SiteInquiry;
use App\Models\Widget;
use App\Services\TelegramNotifier;
use Database\Seeders\SqnsWidgetSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SqnsWidgetPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_sqns_page_is_published_in_the_widget_catalog_and_sitemap(): void
    {
        $this->seed(SqnsWidgetSeeder::class);

        $this->get('/widgets/sqns')
            ->assertOk()
            ->assertViewIs('site.widgets.sqns')
            ->assertSee('Интеграция SQNS и amoCRM для клиник | CleverCRM')
            ->assertSee('data-lead-offer="Подключение SQNS и amoCRM"', false)
            ->assertSee('action="'.route('site.inquiries.store').'"', false)
            ->assertSeeInOrder(['Вопросы о подключении', 'id="sqns-feedback"', 'name="form_anchor" value="sqns-feedback"'], false)
            ->assertSee('<link rel="canonical" href="'.route('site.widgets.show', 'sqns').'">', false);

        $this->get('/widgets')->assertOk()->assertSee('href="'.route('site.widgets.show', 'sqns').'"', false);
        $this->get('/sitemap.xml')->assertOk()->assertSee(route('site.widgets.show', 'sqns'));
    }

    public function test_sqns_landing_links_to_a_separate_setup_guide(): void
    {
        $this->seed(SqnsWidgetSeeder::class);
        $landing = route('site.widgets.show', 'sqns');
        $guide = route('site.widgets.sqns.setup');

        $this->get($landing)
            ->assertOk()
            ->assertSee('href="'.$guide.'"', false)
            ->assertDontSee('Выберите воронки, этапы и поля');

        $this->get($guide)
            ->assertOk()
            ->assertViewIs('site.widgets.sqns-setup')
            ->assertSee('Как подключить SQNS к amoCRM')
            ->assertSee('href="'.$landing.'"', false)
            ->assertSeeInOrder(['Установите виджет в amoCRM', 'Выберите воронки, этапы и поля', 'Проверьте тестовую запись']);

        Widget::query()->where('slug', 'sqns')->update(['status' => 'draft']);
        $this->get($guide)->assertNotFound();
    }

    public function test_sqns_feedback_is_saved_and_returns_to_the_inline_form(): void
    {
        $this->seed(SqnsWidgetSeeder::class);
        $widget = Widget::query()->where('slug', 'sqns')->firstOrFail();
        $page = route('site.widgets.show', 'sqns');
        $this->mock(TelegramNotifier::class)->shouldReceive('sendSiteInquiry')->once();

        $this->from($page)->post(route('site.inquiries.store'), [
            'name' => 'Заявка со страницы SQNS',
            'contact' => 'demo@example.com',
            'message' => 'Хотим подключить SQNS к amoCRM',
            'landing_title' => $widget->title,
            'offer_type' => 'Подключение SQNS и amoCRM',
            'page_url' => $page,
            'form_anchor' => 'sqns-feedback',
        ])->assertRedirect($page.'#sqns-feedback')->assertSessionHas('landing_form_success');

        $this->assertDatabaseHas(SiteInquiry::class, [
            'contact' => 'demo@example.com',
            'message' => 'Хотим подключить SQNS к amoCRM',
            'landing_title' => $widget->title,
            'offer_type' => 'Подключение SQNS и amoCRM',
            'page_url' => $page,
        ]);

        $this->get($page)->assertSee('Заявка отправлена.');
    }

    public function test_sqns_feedback_validation_does_not_open_the_shared_popup(): void
    {
        $this->seed(SqnsWidgetSeeder::class);
        $page = route('site.widgets.show', 'sqns');

        $this->from($page)->post(route('site.inquiries.store'), [
            'name' => 'Заявка со страницы SQNS',
            'contact' => '',
            'message' => 'Хочу узнать про подключение',
            'form_anchor' => 'sqns-feedback',
        ])->assertRedirect($page.'#sqns-feedback')->assertSessionHasErrorsIn('sqnsFeedback', 'contact');

        $this->get($page)
            ->assertSee('id="sqns-feedback-contact-error"', false)
            ->assertSee('Укажите телефон, Telegram или email')
            ->assertSee('Хочу узнать про подключение')
            ->assertDontSee('class="lead-popup is-open"', false);
    }

    public function test_sqns_schema_has_the_same_faq_and_prices_as_the_visible_page(): void
    {
        $this->seed(SqnsWidgetSeeder::class);
        $html = $this->get('/widgets/sqns')->assertOk()->getContent();
        preg_match_all('~<script[^>]*type="application/ld\+json"[^>]*>(.*?)</script>~s', $html, $matches);
        $schema = collect($matches[1])->map(fn (string $json): array => json_decode($json, true, flags: JSON_THROW_ON_ERROR))
            ->first(fn (array $item): bool => isset($item['@graph']));

        $this->assertNotNull($schema);
        [$software, $faq] = $schema['@graph'];
        $this->assertSame([2990, 7990, 14900, 24900, 39900], array_column($software['offers'], 'price'));

        foreach ($faq['mainEntity'] as $question) {
            $this->assertStringContainsString(e($question['name']), $html);
            $this->assertStringContainsString(e($question['acceptedAnswer']['text']), $html);
        }
    }

    public function test_reseeding_does_not_overwrite_existing_widget_or_publish_a_draft(): void
    {
        $this->seed(SqnsWidgetSeeder::class);
        Widget::query()->where('slug', 'sqns')->update(['title' => 'Название из админки', 'status' => 'draft']);
        $this->seed(SqnsWidgetSeeder::class);

        $this->assertSame(1, Widget::query()->where('slug', 'sqns')->count());
        $this->assertDatabaseHas('widgets', ['slug' => 'sqns', 'title' => 'Название из админки', 'status' => 'draft']);
        $this->get('/widgets/sqns')->assertNotFound();
        $this->get('/widgets')->assertDontSee('href="'.route('site.widgets.show', 'sqns').'"', false);
        $this->get('/sitemap.xml')->assertDontSee(route('site.widgets.show', 'sqns'));
    }
}
