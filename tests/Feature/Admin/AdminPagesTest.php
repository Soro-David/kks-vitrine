<?php

namespace Tests\Feature\Admin;

use App\Models\SiteSection;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\SiteSectionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AdminPagesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<int, string>
     */
    private function adminRouteNames(): array
    {
        return [
            'admin.accueil',
            'admin.services',
            'admin.realisations',
            'admin.accompagnement',
            'admin.contact',
            'admin.apropos',
        ];
    }

    public function test_guests_are_redirected_from_admin_pages_to_login(): void
    {
        foreach ($this->adminRouteNames() as $routeName) {
            $this->get(route($routeName))->assertRedirect(route('login'));
        }
    }

    public function test_verified_users_can_visit_all_admin_section_pages(): void
    {
        $user = User::factory()->create();

        foreach ($this->adminRouteNames() as $routeName) {
            $this->actingAs($user)
                ->get(route($routeName))
                ->assertOk();
        }
    }

    public function test_admin_seeder_creates_verified_admin_that_can_log_in(): void
    {
        $this->seed(AdminUserSeeder::class);

        $response = $this->post(route('login.store'), [
            'email' => 'admin@gmail.com',
            'password' => 'Kks-technologies@2026',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));

        $this->get(route('dashboard'))->assertOk();
        $this->get(route('admin.accueil'))->assertOk();
    }

    public function test_admin_can_update_only_text_content_and_changes_appear_on_vitrine(): void
    {
        $this->seed(SiteSectionSeeder::class);
        $user = User::factory()->create();

        $section = SiteSection::query()
            ->where('page_slug', 'contact')
            ->where('section_key', 'statement-cards')
            ->firstOrFail();

        $this->actingAs($user)
            ->put(route('admin.sections.update', $section), [
                'title' => 'Tentative de renommage technique',
                'fields' => [
                    [
                        'id' => 'cnt-st-1',
                        'key' => 'hacked_key',
                        'type' => 'image',
                        'value' => 'Parlons de votre idée dès aujourd’hui ?',
                    ],
                ],
                'items' => [
                    [
                        'id' => 'reponse',
                        'title' => 'Réponse express sous 12h',
                        'description' => 'Notre équipe vous rappelle très vite.',
                        'image' => '/images/hacked.png',
                    ],
                ],
            ])
            ->assertRedirect();

        $section->refresh();

        // Structure & section metadata remain untouched
        $this->assertSame('Déclaration, E-mail & 3 Engagements', $section->title);

        $firstField = collect($section->fields)->firstWhere('id', 'cnt-st-1');
        $this->assertSame('statement_line_1', $firstField['key']);
        $this->assertSame('text', $firstField['type']);
        $this->assertSame('Parlons de votre idée dès aujourd’hui ?', $firstField['value']);

        $firstItem = collect($section->items)->firstWhere('id', 'reponse');
        $this->assertSame('Réponse express sous 12h', $firstItem['title']);
        $this->assertSame('Notre équipe vous rappelle très vite.', $firstItem['description']);
        $this->assertArrayNotHasKey('image', $firstItem);

        // Updated texts are served live to the public Contact page
        $this->get(route('vitrine.contact'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('vitrine/Contact')
                ->where('pageContent.statement-cards.fields.statement_line_1', 'Parlons de votre idée dès aujourd’hui ?')
                ->where('pageContent.statement-cards.items.reponse.title', 'Réponse express sous 12h')
            );
    }

    public function test_all_public_vitrine_pages_render_with_seeded_text_content(): void
    {
        $this->seed(SiteSectionSeeder::class);

        $publicRoutes = [
            'home',
            'vitrine.services',
            'vitrine.realisations',
            'vitrine.conseil',
            'vitrine.accompagnement',
            'vitrine.apropos',
            'vitrine.contact',
        ];

        foreach ($publicRoutes as $routeName) {
            $this->get(route($routeName))
                ->assertOk()
                ->assertInertia(fn (Assert $page) => $page->has('pageContent'));
        }
    }

    public function test_admin_can_add_a_fifth_service_and_update_dynamic_images(): void
    {
        $this->seed(SiteSectionSeeder::class);
        $user = User::factory()->create();

        $servicesSection = SiteSection::query()
            ->where('page_slug', 'services')
            ->where('section_key', 'interactive-showcase')
            ->firstOrFail();

        $items = $servicesSection->items;
        $items[] = [
            'id' => 'service-ia-5',
            'title' => 'Intelligence Artificielle',
            'description' => 'Automatisation et assistants IA métier.',
            'subtitle' => 'Équipes produit & opérations',
            'meta' => 'POC rapide en 2 semaines',
            'points' => "Agents IA sur mesure\nIntégration sécurisée",
            'image' => '/storage/site-images/custom-ia.png',
        ];

        $this->actingAs($user)
            ->put(route('admin.sections.update', $servicesSection), [
                'fields' => $servicesSection->fields,
                'items' => $items,
            ])
            ->assertRedirect();

        $servicesSection->refresh();
        $this->assertCount(5, $servicesSection->items);

        // Both /services and / receive all 5 services (01/05 -> 05/05)
        $this->get(route('vitrine.services'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('pageContent.interactive-showcase.itemsList', 5)
                ->where('pageContent.interactive-showcase.itemsList.4.title', 'Intelligence Artificielle')
                ->where('pageContent.interactive-showcase.itemsList.4.image', '/storage/site-images/custom-ia.png')
            );

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('pageContent.interactive-showcase.itemsList', 5)
                ->where('pageContent.interactive-showcase.itemsList.4.title', 'Intelligence Artificielle')
            );
    }

    public function test_admin_can_add_a_completed_project_in_realisations(): void
    {
        $this->seed(SiteSectionSeeder::class);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.realisations'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Realisations')
                ->where('sections.1.section_key', 'portfolio')
                ->where('sections.1.allow_add_items', true)
            );

        $portfolioSection = SiteSection::query()
            ->where('page_slug', 'realisations')
            ->where('section_key', 'portfolio')
            ->firstOrFail();

        $items = $portfolioSection->items;
        $items[] = [
            'id' => 'kks-pay-7',
            'title' => 'KKS Pay',
            'subtitle' => 'MOBILE · FINTECH',
            'description' => 'Simplifier les paiements marchands sur mobile.',
            'meta' => 'Encaissements instantanés et suivi comptable en temps réel.',
            'image' => '/storage/site-images/kks-pay.png',
        ];

        $this->actingAs($user)
            ->put(route('admin.sections.update', $portfolioSection), [
                'fields' => $portfolioSection->fields,
                'items' => $items,
            ])
            ->assertRedirect();

        $portfolioSection->refresh();
        $this->assertCount(7, $portfolioSection->items);

        // Both /realisations and / receive all 7 projects and updated benchmark count
        $this->get(route('vitrine.realisations'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('pageContent.portfolio.itemsList', 7)
                ->where('pageContent.portfolio.itemsList.6.title', 'KKS Pay')
                ->where('pageContent.portfolio.itemsList.6.subtitle', 'MOBILE · FINTECH')
                ->where('pageContent.portfolio.itemsList.6.image', '/storage/site-images/kks-pay.png')
            );

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('pageContent.portfolio-preview.itemsList', 7)
                ->where('pageContent.portfolio-preview.itemsList.6.title', 'KKS Pay')
                ->where('pageContent.benchmarks.items.bench-2.title', '07')
            );
    }

    public function test_admin_can_create_user_with_immediate_dashboard_access(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('users.store'), [
                'name' => 'Jean Kouassi',
                'email' => 'jean.kouassi@kks-technologies.com',
                'password' => 'SecretPass123!',
            ])
            ->assertRedirect();

        $created = User::query()->where('email', 'jean.kouassi@kks-technologies.com')->first();
        $this->assertNotNull($created);
        $this->assertNotNull($created->email_verified_at);

        // Log out admin and log in as the newly created user
        $this->post(route('logout'));

        $this->post(route('login.store'), [
            'email' => 'jean.kouassi@kks-technologies.com',
            'password' => 'SecretPass123!',
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->get(route('dashboard'))->assertOk();
    }
}
