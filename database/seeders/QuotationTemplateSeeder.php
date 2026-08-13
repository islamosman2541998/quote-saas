<?php

namespace Database\Seeders;

use App\Models\QuotationTemplate;
use Illuminate\Database\Seeder;

class QuotationTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'key' => 'corporate-classic',
                'name' => 'Corporate Classic',
                'description' => 'A traditional, formal layout with a bordered header and structured sections — suited to established B2B companies.',
                'sort_order' => 1,
            ],
            [
                'key' => 'modern-professional',
                'name' => 'Modern Professional',
                'description' => 'A clean, contemporary layout with a bold color header band and card-style totals — suited to tech and service companies.',
                'sort_order' => 2,
            ],
            [
                'key' => 'minimal-executive',
                'name' => 'Minimal Executive',
                'description' => 'A spacious, typography-led layout with minimal chrome — suited to consultancies and high-end services.',
                'sort_order' => 3,
            ],
        ];

        foreach ($templates as $template) {
            QuotationTemplate::updateOrCreate(['key' => $template['key']], $template);
        }
    }
}
