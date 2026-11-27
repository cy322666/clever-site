<?php

namespace Tests\Feature\Public;

use App\Models\Widget;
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
            ->assertSee('<link rel="canonical" href="'.route('site.widgets.show', 'sqns').'">', false);

        $this->get('/widgets')->assertOk()->assertSee('href="'.route('site.widgets.show', 'sqns').'"', false);
        $this->get('/sitemap.xml')->assertOk()->assertSee(route('site.widgets.show', 'sqns'));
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
