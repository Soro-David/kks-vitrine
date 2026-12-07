<?php

use App\Models\SiteSection;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * @var array<string, string>
     */
    private const HERO_FIELD_IDS = [
        'services' => 'srv-hero-9',
        'realisations' => 'real-hero-8',
        'accompagnement' => 'accomp-hero-10',
        'contact' => 'cnt-hero-8',
        'a-propos' => 'ap-hero-8',
    ];

    public function up(): void
    {
        if (! Schema::hasTable('site_sections')) {
            return;
        }

        foreach (self::HERO_FIELD_IDS as $pageSlug => $fieldId) {
            $section = SiteSection::query()
                ->where('page_slug', $pageSlug)
                ->where('section_key', 'hero')
                ->first();

            if (! $section) {
                continue;
            }

            $fields = is_array($section->fields) ? $section->fields : [];
            $hasField = collect($fields)->contains(
                fn (mixed $field): bool => is_array($field) && ($field['key'] ?? null) === 'background_image',
            );

            if ($hasField) {
                continue;
            }

            $fields[] = [
                'id' => $fieldId,
                'key' => 'background_image',
                'label' => 'Image de fond (Hero)',
                'type' => 'image',
                'value' => '/images/hero-kks.jpg',
            ];

            $section->forceFill(['fields' => $fields])->save();
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('site_sections')) {
            return;
        }

        foreach (array_keys(self::HERO_FIELD_IDS) as $pageSlug) {
            $section = SiteSection::query()
                ->where('page_slug', $pageSlug)
                ->where('section_key', 'hero')
                ->first();

            if (! $section || ! is_array($section->fields)) {
                continue;
            }

            $filtered = array_values(array_filter(
                $section->fields,
                fn (mixed $field): bool => ! (is_array($field) && ($field['key'] ?? null) === 'background_image'),
            ));

            $section->forceFill(['fields' => $filtered])->save();
        }
    }
};

