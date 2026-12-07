<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSiteSectionRequest;
use App\Models\SiteSection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;

class SiteSectionController extends Controller
{
    public function update(UpdateSiteSectionRequest $request, SiteSection $siteSection): RedirectResponse
    {
        /** @var array<string, mixed> $validated */
        $validated = $request->validated();

        $submittedFieldsById = [];
        foreach ($validated['fields'] ?? [] as $field) {
            if (is_array($field) && isset($field['id'])) {
                $submittedFieldsById[(string) $field['id']] = (string) ($field['value'] ?? '');
            }
        }

        $updatedFields = [];
        foreach ($siteSection->fields ?? [] as $existingField) {
            if (! is_array($existingField)) {
                continue;
            }
            $fieldId = (string) ($existingField['id'] ?? '');
            if ($fieldId !== '' && array_key_exists($fieldId, $submittedFieldsById)) {
                $existingField['value'] = $submittedFieldsById[$fieldId];
            }
            $updatedFields[] = $existingField;
        }

        if ($siteSection->section_key === 'team') {
            $updatedItems = $this->syncDynamicTeamItems(
                $validated['items'] ?? [],
                $siteSection->items ?? [],
            );

            $memberCount = count($updatedItems);
            $autoCountLabel = str_pad((string) $memberCount, 2, '0', STR_PAD_LEFT).' '.($memberCount > 1 ? 'PROFILS' : 'PROFIL');
            foreach ($updatedFields as $idx => $field) {
                if (($field['key'] ?? null) === 'count_label' && preg_match('/^\d+\s+PROFILS?$/i', trim((string) ($field['value'] ?? '')))) {
                    $updatedFields[$idx]['value'] = $autoCountLabel;
                }
            }
        } elseif ($siteSection->section_key === 'portfolio') {
            $updatedItems = $this->syncDynamicPortfolioItems(
                $validated['items'] ?? [],
                $siteSection->items ?? [],
            );

            $this->syncPortfolioBenchmarkCount(count($updatedItems));
        } elseif ($siteSection->allowsDynamicItems()) {
            $updatedItems = $this->syncDynamicServiceItems(
                $validated['items'] ?? [],
                $siteSection->items ?? [],
            );
        } else {
            $updatedItems = $this->syncFixedItems(
                $validated['items'] ?? [],
                $siteSection->items ?? [],
            );
        }

        $siteSection->update([
            'fields' => $updatedFields,
            'items' => $updatedItems,
        ]);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Modifications enregistrées avec succès.',
        ]);

        return back();
    }

    public function uploadImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => [
                'required',
                'file',
                'max:5120',
                'extensions:jpg,jpeg,png,webp,gif,svg',
                'mimetypes:image/jpeg,image/png,image/webp,image/gif,image/svg+xml',
            ],
        ]);

        $file = $request->file('image');
        $path = Storage::disk('public')->putFile('site-images', $file);

        return response()->json([
            'url' => '/storage/'.$path,
        ]);
    }

    /**
     * Update only allowed text/image properties on existing fixed items (no add/delete).
     *
     * @param  array<int, mixed>  $submittedItems
     * @param  array<int, array<string, mixed>>  $existingItems
     * @return array<int, array<string, mixed>>
     */
    private function syncFixedItems(array $submittedItems, array $existingItems): array
    {
        $submittedById = [];
        foreach ($submittedItems as $item) {
            if (is_array($item) && isset($item['id'])) {
                $submittedById[(string) $item['id']] = $item;
            }
        }

        $updatedItems = [];
        foreach ($existingItems as $existingItem) {
            if (! is_array($existingItem)) {
                continue;
            }
            $itemId = (string) ($existingItem['id'] ?? '');
            if ($itemId !== '' && isset($submittedById[$itemId])) {
                $incoming = $submittedById[$itemId];
                foreach (SiteSection::ITEM_EDITABLE_KEYS as $key) {
                    if (array_key_exists($key, $existingItem) && array_key_exists($key, $incoming)) {
                        $existingItem[$key] = (string) ($incoming[$key] ?? '');
                    }
                }
            }
            $updatedItems[] = $existingItem;
        }

        return $updatedItems;
    }

    /**
     * Allow adding, reordering, editing, and removing services dynamically (01/04 -> 01/05 -> ...).
     *
     * @param  array<int, mixed>  $submittedItems
     * @param  array<int, array<string, mixed>>  $existingItems
     * @return array<int, array<string, mixed>>
     */
    private function syncDynamicServiceItems(array $submittedItems, array $existingItems): array
    {
        $labels = SiteSection::serviceItemLabels();
        $result = [];

        foreach ($submittedItems as $index => $incoming) {
            if (! is_array($incoming)) {
                continue;
            }

            $id = trim((string) ($incoming['id'] ?? ''));
            if ($id === '') {
                $id = 'service-'.($index + 1).'-'.Str::lower(Str::random(5));
            }

            $title = trim((string) ($incoming['title'] ?? ''));
            if ($title === '') {
                $title = 'Nouveau service '.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
            }

            $image = trim((string) ($incoming['image'] ?? ''));
            if ($image === '') {
                $image = '/images/service-pc-kks.svg';
            }

            $result[] = [
                'id' => $id,
                'title' => $title,
                'description' => (string) ($incoming['description'] ?? ''),
                'subtitle' => (string) ($incoming['subtitle'] ?? ''),
                'meta' => (string) ($incoming['meta'] ?? ''),
                'points' => (string) ($incoming['points'] ?? ''),
                'image' => $image,
                'labels' => $labels,
            ];
        }

        // Always keep at least 1 service so the interactive showcase never breaks
        return count($result) > 0 ? $result : $existingItems;
    }

    /**
     * Allow adding, reordering, editing, and removing team members dynamically.
     *
     * @param  array<int, mixed>  $submittedItems
     * @param  array<int, array<string, mixed>>  $existingItems
     * @return array<int, array<string, mixed>>
     */
    private function syncDynamicTeamItems(array $submittedItems, array $existingItems): array
    {
        $labels = SiteSection::teamItemLabels();
        $result = [];

        foreach ($submittedItems as $index => $incoming) {
            if (! is_array($incoming)) {
                continue;
            }

            $id = trim((string) ($incoming['id'] ?? ''));
            if ($id === '') {
                $id = 'member-'.($index + 1).'-'.Str::lower(Str::random(5));
            }

            $title = trim((string) ($incoming['title'] ?? ''));
            if ($title === '') {
                $title = 'Membre '.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
            }

            $image = trim((string) ($incoming['image'] ?? ''));
            if ($image === '') {
                $image = '/images/team-engineering.jpg';
            }

            $result[] = [
                'id' => $id,
                'title' => $title,
                'meta' => trim((string) ($incoming['meta'] ?? '')),
                'subtitle' => trim((string) ($incoming['subtitle'] ?? '')),
                'description' => trim((string) ($incoming['description'] ?? '')),
                'image' => $image,
                'labels' => $labels,
            ];
        }

        // Always keep at least 1 team profile so the carousel never breaks
        return count($result) > 0 ? $result : $existingItems;
    }

    /**
     * Allow adding, reordering, editing, and removing portfolio projects dynamically.
     *
     * @param  array<int, mixed>  $submittedItems
     * @param  array<int, array<string, mixed>>  $existingItems
     * @return array<int, array<string, mixed>>
     */
    private function syncDynamicPortfolioItems(array $submittedItems, array $existingItems): array
    {
        $labels = SiteSection::portfolioItemLabels();
        $result = [];

        foreach ($submittedItems as $index => $incoming) {
            if (! is_array($incoming)) {
                continue;
            }

            $title = trim((string) ($incoming['title'] ?? ''));
            if ($title === '') {
                $title = 'Projet '.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
            }

            $id = trim((string) ($incoming['id'] ?? ''));
            if ($id === '') {
                $slug = Str::slug($title);
                $id = ($slug !== '' ? $slug : 'project-'.($index + 1)).'-'.Str::lower(Str::random(5));
            }

            $subtitle = trim((string) ($incoming['subtitle'] ?? ''));
            if ($subtitle === '') {
                $subtitle = 'WEB · PROJET';
            }

            $result[] = [
                'id' => $id,
                'title' => $title,
                'subtitle' => $subtitle,
                'description' => trim((string) ($incoming['description'] ?? '')),
                'meta' => trim((string) ($incoming['meta'] ?? '')),
                'image' => trim((string) ($incoming['image'] ?? '')),
                'labels' => $labels,
            ];
        }

        // Always keep at least 1 project so the portfolio showcase never breaks
        return count($result) > 0 ? $result : $existingItems;
    }

    /**
     * Keep the Accueil "Projets présentés" numeric benchmark aligned with the portfolio count.
     */
    private function syncPortfolioBenchmarkCount(int $projectCount): void
    {
        $benchmarksSection = SiteSection::query()
            ->where('page_slug', 'accueil')
            ->where('section_key', 'benchmarks')
            ->first();

        if (! $benchmarksSection || ! is_array($benchmarksSection->items)) {
            return;
        }

        $items = $benchmarksSection->items;
        $updated = false;
        $formattedCount = str_pad((string) $projectCount, 2, '0', STR_PAD_LEFT);

        foreach ($items as $idx => $item) {
            if (! is_array($item) || ($item['id'] ?? null) !== 'bench-2') {
                continue;
            }

            $currentValue = trim((string) ($item['title'] ?? ''));
            if (preg_match('/^\d+$/', $currentValue)) {
                $items[$idx]['title'] = $formattedCount;
                $updated = true;
            }
            break;
        }

        if ($updated) {
            $benchmarksSection->update(['items' => $items]);
        }
    }
}
