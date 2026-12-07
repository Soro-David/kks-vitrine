<?php

namespace App\Http\Controllers;

use App\Models\SiteSection;
use Inertia\Inertia;
use Inertia\Response;

class VitrinePageController extends Controller
{
    public function home(): Response
    {
        $content = SiteSection::vitrineContentForPage('accueil');

        // Share the unified dynamic services showcase (01/04 -> 01/05 -> ...) between Services & Accueil
        $servicesShowcase = SiteSection::query()
            ->where('page_slug', 'services')
            ->where('section_key', 'interactive-showcase')
            ->first();

        if ($servicesShowcase) {
            $content['interactive-showcase'] = $servicesShowcase->toVitrinePayload();
        }

        $portfolioSection = SiteSection::query()
            ->where('page_slug', 'realisations')
            ->where('section_key', 'portfolio')
            ->first();

        if ($portfolioSection) {
            $content['portfolio-preview'] = $portfolioSection->toVitrinePayload();
        }

        return Inertia::render('vitrine/Home', [
            'pageContent' => $content,
        ]);
    }

    public function services(): Response
    {
        return Inertia::render('vitrine/Services', [
            'pageContent' => SiteSection::vitrineContentForPage('services'),
        ]);
    }

    public function realisations(): Response
    {
        return Inertia::render('vitrine/Realisations', [
            'pageContent' => SiteSection::vitrineContentForPage('realisations'),
        ]);
    }

    public function accompagnement(): Response
    {
        return Inertia::render('vitrine/ConseilSupport', [
            'pageContent' => SiteSection::vitrineContentForPage('accompagnement'),
        ]);
    }

    public function aPropos(): Response
    {
        return Inertia::render('vitrine/APropos', [
            'pageContent' => SiteSection::vitrineContentForPage('a-propos'),
        ]);
    }

    public function contact(): Response
    {
        return Inertia::render('vitrine/Contact', [
            'pageContent' => SiteSection::vitrineContentForPage('contact'),
        ]);
    }
}
