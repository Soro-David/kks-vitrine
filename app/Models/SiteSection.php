<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $page_slug
 * @property string $section_key
 * @property int $sort_order
 * @property string $title
 * @property string|null $component
 * @property string $kind
 * @property string|null $description
 * @property bool $is_active
 * @property array<int, array<string, mixed>> $fields
 * @property array<int, array<string, mixed>> $items
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'page_slug',
    'section_key',
    'sort_order',
    'title',
    'component',
    'kind',
    'description',
    'is_active',
    'fields',
    'items',
])]
class SiteSection extends Model
{
    public const PAGE_SLUGS = [
        'accueil',
        'services',
        'realisations',
        'accompagnement',
        'contact',
        'a-propos',
    ];

    public const KINDS = [
        'section',
        'collection',
        'shared',
    ];

    public const EDITABLE_FIELD_TYPES = [
        'text',
        'textarea',
        'email',
        'image',
    ];

    public const ITEM_EDITABLE_KEYS = [
        'title',
        'subtitle',
        'meta',
        'description',
        'points',
        'image',
    ];

    public const DYNAMIC_ITEMS_SECTION_KEYS = [
        'interactive-showcase',
        'team',
        'portfolio',
    ];

    /**
     * Standard French labels for dynamic service items.
     *
     * @return array<string, string>
     */
    public static function serviceItemLabels(): array
    {
        return [
            'title' => 'Titre du service',
            'description' => 'Description',
            'subtitle' => 'Idéal pour — Cible',
            'meta' => 'Idéal pour — Précision',
            'points' => 'Points clés (1 par ligne)',
            'image' => 'Illustration / Image du service',
        ];
    }

    /**
     * Standard French labels for dynamic team member items.
     *
     * @return array<string, string>
     */
    public static function teamItemLabels(): array
    {
        return [
            'title' => 'Nom complet / Pôle',
            'meta' => 'Badge rôle (optionnel)',
            'subtitle' => 'Fonction / Spécialité',
            'description' => 'Présentation',
            'image' => 'Photo du membre (format portrait)',
        ];
    }

    /**
     * Standard French labels for dynamic portfolio project items.
     *
     * @return array<string, string>
     */
    public static function portfolioItemLabels(): array
    {
        return [
            'title' => 'Nom du projet',
            'subtitle' => 'Badge catégorie (WEB · ... ou MOBILE · ...)',
            'description' => 'Défi / Contexte',
            'meta' => 'Résultat',
            'image' => 'Image personnalisée (optionnel)',
        ];
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
            'fields' => 'array',
            'items' => 'array',
        ];
    }

    public function allowsDynamicItems(): bool
    {
        return in_array($this->section_key, self::DYNAMIC_ITEMS_SECTION_KEYS, true);
    }

    /**
     * Scope sections belonging to a specific page in display order.
     *
     * @param  Builder<SiteSection>  $query
     * @return Builder<SiteSection>
     */
    public function scopeForPage(Builder $query, string $pageSlug): Builder
    {
        return $query
            ->where('page_slug', $pageSlug)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /**
     * Convert this section into the frontend admin payload shape (text & dynamic images only, no icons).
     *
     * @return array<string, mixed>
     */
    public function toAdminPayload(): array
    {
        $fields = [];
        foreach ($this->fields ?? [] as $field) {
            if (! is_array($field)) {
                continue;
            }
            $type = (string) ($field['type'] ?? 'text');
            if (! in_array($type, self::EDITABLE_FIELD_TYPES, true)) {
                continue;
            }
            $fields[] = [
                'id' => (string) ($field['id'] ?? ''),
                'key' => (string) ($field['key'] ?? ''),
                'label' => (string) ($field['label'] ?? ''),
                'type' => $type,
                'value' => (string) ($field['value'] ?? ''),
            ];
        }

        $items = [];
        foreach ($this->items ?? [] as $item) {
            if (! is_array($item)) {
                continue;
            }
            $sanitized = [
                'id' => (string) ($item['id'] ?? ''),
            ];
            foreach (self::ITEM_EDITABLE_KEYS as $key) {
                if (array_key_exists($key, $item)) {
                    $sanitized[$key] = (string) ($item[$key] ?? '');
                }
            }
            if (isset($item['labels']) && is_array($item['labels'])) {
                $sanitized['labels'] = $item['labels'];
            }
            $items[] = $sanitized;
        }

        return [
            'id' => $this->id,
            'page_slug' => $this->page_slug,
            'section_key' => $this->section_key,
            'sort_order' => $this->sort_order,
            'title' => $this->title,
            'description' => $this->description ?? '',
            'allow_add_items' => $this->allowsDynamicItems(),
            'fields' => $fields,
            'items' => $items,
        ];
    }

    /**
     * Convert this section into a keyed lookup map + ordered list for public vitrine components.
     *
     * @return array{
     *     fields: array<string, string>,
     *     items: array<string, array<string, string>>,
     *     itemsList: array<int, array<string, string>>
     * }
     */
    public function toVitrinePayload(): array
    {
        $fields = [];
        foreach ($this->fields ?? [] as $field) {
            if (! is_array($field) || empty($field['key'])) {
                continue;
            }
            $fields[(string) $field['key']] = (string) ($field['value'] ?? '');
        }

        $items = [];
        $itemsList = [];
        foreach ($this->items ?? [] as $item) {
            if (! is_array($item) || empty($item['id'])) {
                continue;
            }
            $entry = ['id' => (string) $item['id']];
            foreach (self::ITEM_EDITABLE_KEYS as $key) {
                if (array_key_exists($key, $item)) {
                    $entry[$key] = (string) ($item[$key] ?? '');
                }
            }
            $items[$entry['id']] = $entry;
            $itemsList[] = $entry;
        }

        return [
            'fields' => $fields,
            'items' => $items,
            'itemsList' => $itemsList,
        ];
    }

    /**
     * Build the keyed page content map for a public vitrine page.
     *
     * @return array<string, array{
     *     fields: array<string, string>,
     *     items: array<string, array<string, string>>,
     *     itemsList: array<int, array<string, string>>
     * }>
     */
    public static function vitrineContentForPage(string $pageSlug): array
    {
        $content = [];

        foreach (self::forPage($pageSlug)->get() as $section) {
            $content[$section->section_key] = $section->toVitrinePayload();
        }

        return $content;
    }
}
