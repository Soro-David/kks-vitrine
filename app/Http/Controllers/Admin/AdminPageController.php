<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\SiteSection;
use Inertia\Inertia;
use Inertia\Response;

class AdminPageController extends Controller
{
    public function dashboard(): Response
    {
        $allSections = SiteSection::query()->get();

        $statsByPage = [];
        foreach (SiteSection::PAGE_SLUGS as $slug) {
            $pageSections = $allSections->where('page_slug', $slug);

            $statsByPage[$slug] = [
                'sections' => $pageSections->count(),
                'fields' => $pageSections->sum(fn (SiteSection $section): int => count($section->fields ?? [])),
                'items' => $pageSections->sum(fn (SiteSection $section): int => count($section->items ?? [])),
            ];
        }

        return Inertia::render('Dashboard', [
            'statsByPage' => $statsByPage,
            'messagesStats' => [
                'total' => ContactMessage::query()->count(),
                'unread' => ContactMessage::query()->whereNull('read_at')->count(),
            ],
        ]);
    }

    public function accueil(): Response
    {
        $accueilSections = SiteSection::forPage('accueil')->get();
        $sharedShowcase = SiteSection::query()
            ->where('page_slug', 'services')
            ->where('section_key', 'interactive-showcase')
            ->first();

        $sections = collect();
        $insertedShowcase = false;

        foreach ($accueilSections as $section) {
            if (! $insertedShowcase && $sharedShowcase && $section->sort_order > 4) {
                $sections->push($sharedShowcase);
                $insertedShowcase = true;
            }
            $sections->push($section);
        }

        if (! $insertedShowcase && $sharedShowcase) {
            $sections->push($sharedShowcase);
        }

        return Inertia::render('Admin/Accueil', [
            'sections' => $sections
                ->map(fn (SiteSection $section): array => $section->toAdminPayload())
                ->values()
                ->all(),
        ]);
    }

    public function services(): Response
    {
        return $this->renderPage('Admin/Services', 'services');
    }

    public function realisations(): Response
    {
        return $this->renderPage('Admin/Realisations', 'realisations');
    }

    public function accompagnement(): Response
    {
        return $this->renderPage('Admin/Accompagnement', 'accompagnement');
    }

    public function contact(): Response
    {
        return $this->renderPage('Admin/Contact', 'contact');
    }

    public function aPropos(): Response
    {
        return $this->renderPage('Admin/APropos', 'a-propos');
    }

    private function renderPage(string $component, string $pageSlug): Response
    {
        $sections = SiteSection::forPage($pageSlug)
            ->get()
            ->map(fn (SiteSection $section): array => $section->toAdminPayload())
            ->values()
            ->all();

        return Inertia::render($component, [
            'sections' => $sections,
        ]);
    }
}
