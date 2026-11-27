<?php

namespace Database\Seeders;

use App\Models\Widget;
use Illuminate\Database\Seeder;

class SqnsWidgetSeeder extends Seeder
{
    public function run(): void
    {
        Widget::query()->firstOrCreate(['slug' => 'sqns'], [
            'title' => 'Интеграция SQNS и amoCRM',
            'short_description' => 'Визиты и статусы из SQNS в amoCRM: контакты пациентов, сделки, услуги и стоимость в выбранных полях CRM.',
            'full_content' => 'Интеграция передает визиты из SQNS в amoCRM, находит или создает контакты и сделки, обновляет этапы и выбранные поля. Доступны настройка воронок, ответственного и история обработки визитов.',
            'platform_compatibility' => 'SQNS, amoCRM',
            'price_text' => '2 990 руб. за месяц',
            'seo_title' => 'Интеграция SQNS и amoCRM для клиник | CleverCRM',
            'seo_description' => 'Свяжите SQNS и amoCRM: передача визитов, контактов пациентов и статусов записи, настройка полей и воронок. Возможности, стоимость и подключение интеграции CleverCRM.',
            'status' => 'published',
            'sort_order' => 5,
        ]);
    }
}
