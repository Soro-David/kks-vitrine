<?php

namespace Database\Seeders;

use App\Models\SiteSection;
use Illuminate\Database\Seeder;

class SiteSectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->defaultSections() as $section) {
            SiteSection::query()->firstOrCreate(
                [
                    'page_slug' => $section['page_slug'],
                    'section_key' => $section['section_key'],
                ],
                $section,
            );
        }
    }

    /**
     * Default text-only sections matching the 6 vitrine pages (no icons, no images, no technical settings).
     *
     * @return array<int, array<string, mixed>>
     */
    private function defaultSections(): array
    {
        return [
            // =================================================================
            // 1. ACCUEIL (/)
            // =================================================================
            [
                'page_slug' => 'accueil',
                'section_key' => 'hero',
                'sort_order' => 1,
                'title' => 'Hero Accueil',
                'component' => 'HeroSection.vue',
                'kind' => 'section',
                'description' => 'Textes d’ouverture de la page d’accueil : titre principal, accroche, boutons et carte partenaire.',
                'is_active' => true,
                'fields' => [
                    ['id' => 'acc-hero-1', 'key' => 'headline_line_1', 'label' => 'Titre principal — Ligne 1', 'type' => 'text', 'value' => 'Sites, applications,'],
                    ['id' => 'acc-hero-2', 'key' => 'headline_line_2', 'label' => 'Titre principal — Ligne 2', 'type' => 'text', 'value' => 'conseil & support.'],
                    ['id' => 'acc-hero-3', 'key' => 'description', 'label' => 'Description d’accroche', 'type' => 'textarea', 'value' => 'KKS Technologies conçoit et maintient les solutions numériques qui simplifient votre activité, servent vos clients et accompagnent durablement votre croissance.'],
                    ['id' => 'acc-hero-4', 'key' => 'primary_cta_label', 'label' => 'Bouton principal', 'type' => 'text', 'value' => 'Parler de mon projet'],
                    ['id' => 'acc-hero-5', 'key' => 'secondary_cta_label', 'label' => 'Lien secondaire', 'type' => 'text', 'value' => 'Voir nos réalisations'],
                    ['id' => 'acc-hero-6', 'key' => 'reassurance', 'label' => 'Mention de réassurance', 'type' => 'text', 'value' => 'Réponse sous 24 h · Premier échange sans engagement'],
                    ['id' => 'acc-hero-7', 'key' => 'partner_title', 'label' => 'Carte partenaire — Titre', 'type' => 'text', 'value' => 'Un partenaire technologique de confiance'],
                    ['id' => 'acc-hero-8', 'key' => 'partner_subtext', 'label' => 'Carte partenaire — Sous-texte', 'type' => 'text', 'value' => 'WhatsApp ou appel direct · Ligne internationale +225'],
                    ['id' => 'acc-hero-9', 'key' => 'background_image', 'label' => 'Image de fond (Hero)', 'type' => 'image', 'value' => '/images/hero-kks.jpg'],
                ],
                'items' => [],
            ],
            [
                'page_slug' => 'accueil',
                'section_key' => 'benchmarks',
                'sort_order' => 2,
                'title' => 'Repères concrets & Aperçu Réalisations',
                'component' => 'ServicesBenchmarksSection.vue',
                'kind' => 'collection',
                'description' => 'Sur-titre, phrase éditoriale et les 4 chiffres repères de la page d’accueil.',
                'is_active' => true,
                'fields' => [
                    ['id' => 'acc-bench-1', 'key' => 'eyebrow', 'label' => 'Sur-titre', 'type' => 'text', 'value' => 'DES REPÈRES CONCRETS'],
                    ['id' => 'acc-bench-2', 'key' => 'statement', 'label' => 'Phrase éditoriale', 'type' => 'textarea', 'value' => 'Une expertise construite sur des projets réels, au service d’organisations qui veulent avancer avec clarté.'],
                    ['id' => 'acc-bench-3', 'key' => 'projects_heading', 'label' => 'Titre du bloc réalisations', 'type' => 'text', 'value' => 'RÉALISATIONS'],
                ],
                'items' => [
                    ['id' => 'bench-1', 'title' => '2018', 'subtitle' => 'Année de création', 'labels' => ['title' => 'Repère affiché', 'subtitle' => 'Libellé']],
                    ['id' => 'bench-2', 'title' => '06', 'subtitle' => 'Projets présentés', 'labels' => ['title' => 'Repère affiché', 'subtitle' => 'Libellé']],
                    ['id' => 'bench-3', 'title' => '24 h', 'subtitle' => 'Délai de réponse', 'labels' => ['title' => 'Repère affiché', 'subtitle' => 'Libellé']],
                    ['id' => 'bench-4', 'title' => 'Abidjan', 'subtitle' => 'Angré 8e Tranche', 'labels' => ['title' => 'Repère affiché', 'subtitle' => 'Libellé']],
                ],
            ],
            [
                'page_slug' => 'accueil',
                'section_key' => 'pillars',
                'sort_order' => 3,
                'title' => 'Les 3 Piliers de valeur',
                'component' => 'ServicesEngagementSection.vue',
                'kind' => 'shared',
                'description' => 'Textes des 3 cartes piliers (les icônes restent fixes).',
                'is_active' => true,
                'fields' => [],
                'items' => [
                    ['id' => 'sur-mesure', 'title' => 'Sur mesure', 'description' => 'Des solutions pensées pour vos besoins réels.', 'labels' => ['title' => 'Titre du pilier', 'description' => 'Description']],
                    ['id' => 'design', 'title' => 'Design moderne et élégant', 'description' => 'Des interfaces claires qui facilitent l’usage et inspirent confiance.', 'labels' => ['title' => 'Titre du pilier', 'description' => 'Description']],
                    ['id' => 'performance', 'title' => 'Performance et fiabilité', 'description' => 'Des systèmes rapides, sécurisés et suivis dans le temps.', 'labels' => ['title' => 'Titre du pilier', 'description' => 'Description']],
                ],
            ],
            [
                'page_slug' => 'accueil',
                'section_key' => 'engagement-statement',
                'sort_order' => 4,
                'title' => 'Notre Engagement',
                'component' => 'ServicesEngagementSection.vue',
                'kind' => 'section',
                'description' => 'Déclaration centrale centrée sur la sérénité et l’atteinte des objectifs.',
                'is_active' => true,
                'fields' => [
                    ['id' => 'acc-eng-1', 'key' => 'eyebrow', 'label' => 'Sur-titre', 'type' => 'text', 'value' => 'NOTRE ENGAGEMENT'],
                    ['id' => 'acc-eng-2', 'key' => 'headline_line_1', 'label' => 'Accroche — Ligne 1', 'type' => 'text', 'value' => 'Avancez sereinement.'],
                    ['id' => 'acc-eng-3', 'key' => 'headline_line_2', 'label' => 'Accroche — Ligne 2', 'type' => 'text', 'value' => 'Atteignez vos objectifs.'],
                ],
                'items' => [],
            ],
            [
                'page_slug' => 'accueil',
                'section_key' => 'vision-methode',
                'sort_order' => 5,
                'title' => 'Notre Vision & Notre Méthode',
                'component' => 'VisionMethodeSection.vue',
                'kind' => 'collection',
                'description' => 'Bloc Vision, introduction Méthode et les 4 étapes de conduite de projet (les icônes restent fixes).',
                'is_active' => true,
                'fields' => [
                    ['id' => 'acc-vis-1', 'key' => 'vision_eyebrow', 'label' => 'Sur-titre Vision', 'type' => 'text', 'value' => 'NOTRE VISION'],
                    ['id' => 'acc-vis-2', 'key' => 'vision_statement', 'label' => 'Texte Vision', 'type' => 'textarea', 'value' => 'Au-delà du code, nous suivons vos performances, optimisons votre quotidien et construisons avec vous des solutions qui durent.'],
                    ['id' => 'acc-vis-3', 'key' => 'methode_eyebrow', 'label' => 'Sur-titre Méthode', 'type' => 'text', 'value' => 'NOTRE MÉTHODE'],
                    ['id' => 'acc-vis-4', 'key' => 'methode_headline_1', 'label' => 'Titre Méthode — Ligne 1', 'type' => 'text', 'value' => 'Un cadre clair.'],
                    ['id' => 'acc-vis-5', 'key' => 'methode_headline_2', 'label' => 'Titre Méthode — Ligne 2', 'type' => 'text', 'value' => 'À chaque étape.'],
                    ['id' => 'acc-vis-6', 'key' => 'methode_description', 'label' => 'Description Méthode', 'type' => 'textarea', 'value' => 'Vous savez ce que nous faisons, pourquoi nous le faisons et ce qui vient ensuite. Du premier échange au suivi de votre solution.'],
                    ['id' => 'acc-vis-7', 'key' => 'bottom_highlight', 'label' => 'Mention finale (gras)', 'type' => 'text', 'value' => 'Un interlocuteur dédié.'],
                    ['id' => 'acc-vis-8', 'key' => 'bottom_text', 'label' => 'Mention finale (suite)', 'type' => 'text', 'value' => 'Des décisions expliquées simplement, sans zone d’ombre.'],
                    ['id' => 'acc-vis-9', 'key' => 'cta_label', 'label' => 'Texte du bouton', 'type' => 'text', 'value' => 'Parler de mon projet'],
                ],
                'items' => [
                    ['id' => 'meth-1', 'subtitle' => 'ÉTAPE 01', 'title' => 'Écouter & cadrer', 'description' => 'Nous clarifions vos objectifs, vos utilisateurs, vos priorités et les contraintes réelles du projet.', 'labels' => ['subtitle' => 'Libellé d’étape', 'title' => 'Titre de l’étape', 'description' => 'Description']],
                    ['id' => 'meth-2', 'subtitle' => 'ÉTAPE 02', 'title' => 'Concevoir la solution', 'description' => 'Nous définissons les parcours, l’architecture et les choix techniques avant de construire.', 'labels' => ['subtitle' => 'Libellé d’étape', 'title' => 'Titre de l’étape', 'description' => 'Description']],
                    ['id' => 'meth-3', 'subtitle' => 'ÉTAPE 03', 'title' => 'Développer & tester', 'description' => 'Nous avançons par étapes visibles, avec des validations régulières et un contrôle qualité continu.', 'labels' => ['subtitle' => 'Libellé d’étape', 'title' => 'Titre de l’étape', 'description' => 'Description']],
                    ['id' => 'meth-4', 'subtitle' => 'ÉTAPE 04', 'title' => 'Déployer & accompagner', 'description' => 'Nous préparons la mise en ligne, suivons la solution et restons disponibles après la livraison.', 'labels' => ['subtitle' => 'Libellé d’étape', 'title' => 'Titre de l’étape', 'description' => 'Description']],
                ],
            ],
            [
                'page_slug' => 'accueil',
                'section_key' => 'marquee-cta',
                'sort_order' => 6,
                'title' => 'Bandeau Défilant & CTA Final',
                'component' => 'ServicesMarqueeCtaSection.vue',
                'kind' => 'shared',
                'description' => 'Textes du double bandeau défilant et du grand bouton d’appel à l’action.',
                'is_active' => true,
                'fields' => [
                    ['id' => 'acc-cta-1', 'key' => 'top_marquee', 'label' => 'Texte défilant supérieur', 'type' => 'text', 'value' => 'IMAGINONS · CONSTRUISONS · ÉCHANGEONS · AVANÇONS ·'],
                    ['id' => 'acc-cta-2', 'key' => 'bottom_marquee', 'label' => 'Texte défilant inférieur', 'type' => 'text', 'value' => 'UN IMPACT DURABLE · VOTRE PROJET · NOTRE EXPERTISE ·'],
                    ['id' => 'acc-cta-3', 'key' => 'cta_label', 'label' => 'Libellé du bouton CTA', 'type' => 'text', 'value' => 'PARLONS DE VOTRE PROJET'],
                ],
                'items' => [],
            ],

            // =================================================================
            // 2. SERVICES (/services)
            // =================================================================
            [
                'page_slug' => 'services',
                'section_key' => 'hero',
                'sort_order' => 1,
                'title' => 'Hero Services',
                'component' => 'ServicesHeroSection.vue',
                'kind' => 'section',
                'description' => 'En-tête « Nos Services », texte introductif, boutons et carte partenaire.',
                'is_active' => true,
                'fields' => [
                    ['id' => 'srv-hero-1', 'key' => 'headline_line_1', 'label' => 'Titre principal — Ligne 1', 'type' => 'text', 'value' => 'Nos'],
                    ['id' => 'srv-hero-2', 'key' => 'headline_line_2', 'label' => 'Titre principal — Ligne 2', 'type' => 'text', 'value' => 'Services'],
                    ['id' => 'srv-hero-3', 'key' => 'subtitle', 'label' => 'Texte d’introduction', 'type' => 'textarea', 'value' => 'Du premier atelier au support quotidien, KKS réunit stratégie, design et ingénierie pour transformer vos ambitions en solutions fiables.'],
                    ['id' => 'srv-hero-4', 'key' => 'primary_cta_label', 'label' => 'Bouton principal', 'type' => 'text', 'value' => 'Démarrer un projet'],
                    ['id' => 'srv-hero-5', 'key' => 'secondary_cta_label', 'label' => 'Lien secondaire', 'type' => 'text', 'value' => 'Voir nos réalisations'],
                    ['id' => 'srv-hero-6', 'key' => 'reassurance', 'label' => 'Mention de réassurance', 'type' => 'text', 'value' => 'Réponse sous 24 h · Premier échange sans engagement'],
                    ['id' => 'srv-hero-7', 'key' => 'partner_title', 'label' => 'Carte partenaire — Titre', 'type' => 'text', 'value' => 'Un partenaire technologique de confiance'],
                    ['id' => 'srv-hero-8', 'key' => 'partner_subtext', 'label' => 'Carte partenaire — Sous-texte', 'type' => 'text', 'value' => 'WhatsApp professionnel · ligne internationale +33'],
                    ['id' => 'srv-hero-9', 'key' => 'background_image', 'label' => 'Image de fond (Hero)', 'type' => 'image', 'value' => '/images/hero-kks.jpg'],
                ],
                'items' => [],
            ],
            [
                'page_slug' => 'services',
                'section_key' => 'interactive-showcase',
                'sort_order' => 2,
                'title' => 'Expertises Interactives (Services)',
                'component' => 'ServicesInteractiveShowcase.vue',
                'kind' => 'collection',
                'description' => 'Gérez vos services (textes et images). Vous pouvez ajouter, réordonner ou supprimer un service : la numérotation (01/04, 01/05…) s’ajuste automatiquement sur Accueil et Services.',
                'is_active' => true,
                'fields' => [
                    ['id' => 'srv-exp-1', 'key' => 'ideal_for_label', 'label' => 'Libellé de l’encadré', 'type' => 'text', 'value' => 'IDÉAL POUR'],
                ],
                'items' => [
                    [
                        'id' => 'show-1',
                        'title' => 'Développement Web',
                        'description' => 'Sites vitrines, plateformes et applications web performantes, rapides et sécurisées, conçues pour convertir et durer.',
                        'subtitle' => 'Entreprises, institutions et nouveaux services',
                        'meta' => 'Périmètre et planning définis après cadrage',
                        'points' => "Architecture robuste et évolutive\nInterfaces rapides et accessibles\nSécurité, SEO technique et performance",
                        'image' => '/images/service-pc-kks.svg',
                        'labels' => SiteSection::serviceItemLabels(),
                    ],
                    [
                        'id' => 'show-2',
                        'title' => 'Développement Mobile',
                        'description' => 'Applications iOS et Android fluides, intuitives, pensées pour l’usage quotidien de vos clients.',
                        'subtitle' => 'Services clients, opérations terrain et nouveaux usages',
                        'meta' => 'Première feuille de route après l’atelier initial',
                        'points' => "Expérience iOS et Android fluide\nDesign centré sur les usages\nDéploiement et suivi sur les stores",
                        'image' => '/images/service-phone-project.svg',
                        'labels' => SiteSection::serviceItemLabels(),
                    ],
                    [
                        'id' => 'show-3',
                        'title' => 'Consulting IT',
                        'description' => 'Audit, conseil et accompagnement stratégique pour faire les bons choix technologiques et structurer votre transformation digitale.',
                        'subtitle' => 'Directions, porteurs de projet et équipes techniques',
                        'meta' => 'Mission ponctuelle ou accompagnement continu',
                        'points' => "Audit technique et recommandations\nFeuille de route pragmatique\nAccompagnement des équipes",
                        'image' => '/images/service-pc-kks.svg',
                        'labels' => SiteSection::serviceItemLabels(),
                    ],
                    [
                        'id' => 'show-4',
                        'title' => 'Maintenance & Support',
                        'description' => 'Surveillance, mises à jour et assistance réactive pour garder vos systèmes disponibles et sécurisés.',
                        'subtitle' => 'Systèmes déjà en production et infrastructures critiques',
                        'meta' => 'Suivi préventif, ponctuel ou continu',
                        'points' => "Surveillance proactive\nMises à jour de sécurité\nAssistance technique et support réactif",
                        'image' => '/images/service-phone-monitoring.svg',
                        'labels' => SiteSection::serviceItemLabels(),
                    ],
                ],
            ],
            [
                'page_slug' => 'services',
                'section_key' => 'pillars',
                'sort_order' => 3,
                'title' => 'Piliers d’Engagement',
                'component' => 'ServicesEngagementSection.vue',
                'kind' => 'shared',
                'description' => 'Textes des 3 cartes blanches de garantie qualité affichées après les 4 services (icônes fixes).',
                'is_active' => true,
                'fields' => [],
                'items' => [
                    ['id' => 'sur-mesure', 'title' => 'Sur mesure', 'description' => 'Des solutions pensées pour vos besoins réels.', 'labels' => ['title' => 'Titre du pilier', 'description' => 'Description']],
                    ['id' => 'design', 'title' => 'Design moderne et élégant', 'description' => 'Des interfaces claires qui facilitent l’usage et inspirent confiance.', 'labels' => ['title' => 'Titre du pilier', 'description' => 'Description']],
                    ['id' => 'performance', 'title' => 'Performance et fiabilité', 'description' => 'Des systèmes rapides, sécurisés et suivis dans le temps.', 'labels' => ['title' => 'Titre du pilier', 'description' => 'Description']],
                ],
            ],
            [
                'page_slug' => 'services',
                'section_key' => 'marquee-cta',
                'sort_order' => 4,
                'title' => 'Bandeau Défilant & CTA Final',
                'component' => 'ServicesMarqueeCtaSection.vue',
                'kind' => 'shared',
                'description' => 'Textes du double bandeau défilant et du bouton d’appel à l’action.',
                'is_active' => true,
                'fields' => [
                    ['id' => 'srv-cta-1', 'key' => 'top_marquee', 'label' => 'Texte défilant supérieur', 'type' => 'text', 'value' => 'IMAGINONS · CONSTRUISONS · ÉCHANGEONS · AVANÇONS ·'],
                    ['id' => 'srv-cta-2', 'key' => 'bottom_marquee', 'label' => 'Texte défilant inférieur', 'type' => 'text', 'value' => 'UN IMPACT DURABLE · VOTRE PROJET · NOTRE EXPERTISE ·'],
                    ['id' => 'srv-cta-3', 'key' => 'cta_label', 'label' => 'Libellé du bouton CTA', 'type' => 'text', 'value' => 'PARLONS DE VOTRE PROJET'],
                ],
                'items' => [],
            ],

            // =================================================================
            // 3. RÉALISATIONS (/realisations)
            // =================================================================
            [
                'page_slug' => 'realisations',
                'section_key' => 'hero',
                'sort_order' => 1,
                'title' => 'Hero Réalisations',
                'component' => 'RealisationsHeroSection.vue',
                'kind' => 'section',
                'description' => 'Textes d’ouverture « Nos Réalisations », introduction et carte partenaire.',
                'is_active' => true,
                'fields' => [
                    ['id' => 'real-hero-1', 'key' => 'headline_line_1', 'label' => 'Titre principal — Ligne 1', 'type' => 'text', 'value' => 'Nos'],
                    ['id' => 'real-hero-2', 'key' => 'headline_line_2', 'label' => 'Titre principal — Ligne 2', 'type' => 'text', 'value' => 'Réalisations'],
                    ['id' => 'real-hero-3', 'key' => 'subtitle', 'label' => 'Texte d’introduction', 'type' => 'textarea', 'value' => 'Des produits numériques utiles, pensés avec nos clients et mesurés par leur impact concret.'],
                    ['id' => 'real-hero-4', 'key' => 'primary_cta_label', 'label' => 'Bouton principal', 'type' => 'text', 'value' => 'Démarrer un projet'],
                    ['id' => 'real-hero-5', 'key' => 'secondary_cta_label', 'label' => 'Lien secondaire', 'type' => 'text', 'value' => 'Découvrir la suite'],
                    ['id' => 'real-hero-6', 'key' => 'partner_title', 'label' => 'Carte partenaire — Titre', 'type' => 'text', 'value' => 'Un partenaire technologique de confiance'],
                    ['id' => 'real-hero-7', 'key' => 'partner_subtext', 'label' => 'Carte partenaire — Sous-texte', 'type' => 'text', 'value' => 'WhatsApp professionnel · ligne internationale +33'],
                    ['id' => 'real-hero-8', 'key' => 'background_image', 'label' => 'Image de fond (Hero)', 'type' => 'image', 'value' => '/images/hero-kks.jpg'],
                ],
                'items' => [],
            ],
            [
                'page_slug' => 'realisations',
                'section_key' => 'portfolio',
                'sort_order' => 2,
                'title' => 'Galerie des Projets (Portfolio)',
                'component' => 'RealisationsShowcaseSection.vue',
                'kind' => 'collection',
                'description' => 'Ajoutez, réordonnez, modifiez ou supprimez vos projets présentés dans le portfolio (laissez l’image vide pour conserver la maquette d’origine ou une carte KKS).',
                'is_active' => true,
                'fields' => [
                    ['id' => 'real-port-1', 'key' => 'note', 'label' => 'Mention à côté des filtres', 'type' => 'text', 'value' => 'Consulting & support · références sur demande'],
                    ['id' => 'real-port-2', 'key' => 'explore_label', 'label' => 'Texte d’indication de défilement', 'type' => 'text', 'value' => 'GLISSER POUR EXPLORER'],
                ],
                'items' => [
                    ['id' => 'plateau-apps', 'title' => 'Plateau Apps', 'subtitle' => 'WEB · SERVICES PUBLICS', 'description' => 'Centraliser les services municipaux et simplifier les démarches des citoyens du Plateau.', 'meta' => 'Un portail citoyen unifié, accessible 24h/24 sur web et mobile.', 'image' => '', 'labels' => SiteSection::portfolioItemLabels()],
                    ['id' => 'car225', 'title' => 'CAR225', 'subtitle' => 'MOBILE · TRANSPORT', 'description' => 'Simplifier la recherche de trajets et la réservation en ligne de billets de car.', 'meta' => 'Réservation rapide partout en Côte d’Ivoire avec billets numériques instantanés.', 'image' => '', 'labels' => SiteSection::portfolioItemLabels()],
                    ['id' => 'plateau-park', 'title' => 'Plateau Park', 'subtitle' => 'MOBILE · MOBILITÉ', 'description' => 'Lutter contre le stationnement anarchique et guider les conducteurs vers les parkings disponibles.', 'meta' => 'Fluidification de la circulation et réservation de places en temps réel.', 'image' => '', 'labels' => SiteSection::portfolioItemLabels()],
                    ['id' => 'gemma', 'title' => 'GEMMA', 'subtitle' => 'WEB · SANTÉ', 'description' => 'Faciliter l’accès aux professionnels de santé grâce à la télémédecine et à la téléconsultation.', 'meta' => 'Prise de rendez-vous et suivi médical sécurisé à distance pour les patients.', 'image' => '', 'labels' => SiteSection::portfolioItemLabels()],
                    ['id' => 'amour-du-prochain', 'title' => 'Amour du Prochain', 'subtitle' => 'WEB · SOLIDARITÉ', 'description' => 'Accompagner et soutenir les personnes en situation de handicap grâce à une plateforme solidaire.', 'meta' => 'Mobilisation facilitée des donateurs, bénévoles et partenaires autour des actions terrain.', 'image' => '', 'labels' => SiteSection::portfolioItemLabels()],
                    ['id' => 'nexora', 'title' => 'NEXORA', 'subtitle' => 'WEB · SOLUTIONS DIGITALES', 'description' => 'Présenter clairement l’expertise et les solutions digitales de l’entreprise sur une plateforme moderne.', 'meta' => 'Une vitrine digitale claire et performante qui valorise le savoir-faire de l’entreprise.', 'image' => '', 'labels' => SiteSection::portfolioItemLabels()],
                ],
            ],
            [
                'page_slug' => 'realisations',
                'section_key' => 'marquee-cta',
                'sort_order' => 3,
                'title' => 'Bandeau Défilant & Barre de statut',
                'component' => 'ServicesMarqueeCtaSection.vue',
                'kind' => 'shared',
                'description' => 'Textes des bandeaux défilants, bouton principal et barre de statut inférieure.',
                'is_active' => true,
                'fields' => [
                    ['id' => 'real-cta-1', 'key' => 'top_marquee', 'label' => 'Texte défilant supérieur', 'type' => 'text', 'value' => 'IMAGINONS · CONSTRUISONS · ÉCHANGEONS · AVANÇONS ·'],
                    ['id' => 'real-cta-2', 'key' => 'bottom_marquee', 'label' => 'Texte défilant inférieur', 'type' => 'text', 'value' => 'UN IMPACT DURABLE · VOTRE PROJET · NOTRE EXPERTISE ·'],
                    ['id' => 'real-cta-3', 'key' => 'cta_label', 'label' => 'Libellé du bouton CTA', 'type' => 'text', 'value' => 'PARLONS DE VOTRE PROJET'],
                    ['id' => 'real-cta-4', 'key' => 'bottom_left_text', 'label' => 'Barre de statut — Texte gauche', 'type' => 'text', 'value' => 'KKS TECHNOLOGIES — ABIDJAN'],
                    ['id' => 'real-cta-5', 'key' => 'bottom_right_text', 'label' => 'Barre de statut — Texte droite', 'type' => 'text', 'value' => 'Disponible sur WhatsApp'],
                ],
                'items' => [],
            ],

            // =================================================================
            // 4. ACCOMPAGNEMENT (/conseil-support)
            // =================================================================
            [
                'page_slug' => 'accompagnement',
                'section_key' => 'hero',
                'sort_order' => 1,
                'title' => 'Hero Accompagnement',
                'component' => 'AccompagnementHeroSection.vue',
                'kind' => 'section',
                'description' => 'En-tête « Choisissez votre accompagnement », badges confiance et carte partenaire.',
                'is_active' => true,
                'fields' => [
                    ['id' => 'accomp-hero-1', 'key' => 'headline_line_1', 'label' => 'Titre principal — Ligne 1', 'type' => 'text', 'value' => 'Choisissez votre'],
                    ['id' => 'accomp-hero-2', 'key' => 'headline_line_2', 'label' => 'Titre principal — Ligne 2', 'type' => 'text', 'value' => 'accompagnement'],
                    ['id' => 'accomp-hero-3', 'key' => 'subtitle', 'label' => 'Texte d’introduction', 'type' => 'textarea', 'value' => 'Des formules lisibles, adaptées à la criticité de vos systèmes et à votre rythme.'],
                    ['id' => 'accomp-hero-4', 'key' => 'primary_cta_label', 'label' => 'Bouton principal', 'type' => 'text', 'value' => 'Voir les accompagnements'],
                    ['id' => 'accomp-hero-5', 'key' => 'reassurance', 'label' => 'Mention sous le bouton', 'type' => 'text', 'value' => 'Chaque proposition est ajustée à votre infrastructure.'],
                    ['id' => 'accomp-hero-6', 'key' => 'pill_1', 'label' => 'Pastille confiance 1', 'type' => 'text', 'value' => 'Devis sous 24 h'],
                    ['id' => 'accomp-hero-7', 'key' => 'pill_2', 'label' => 'Pastille confiance 2', 'type' => 'text', 'value' => 'Sans engagement'],
                    ['id' => 'accomp-hero-8', 'key' => 'partner_title', 'label' => 'Carte partenaire — Titre', 'type' => 'text', 'value' => 'Un partenaire technologique de confiance'],
                    ['id' => 'accomp-hero-9', 'key' => 'partner_subtext', 'label' => 'Carte partenaire — Sous-texte', 'type' => 'text', 'value' => 'WhatsApp professionnel · ligne internationale +33'],
                    ['id' => 'accomp-hero-10', 'key' => 'background_image', 'label' => 'Image de fond (Hero)', 'type' => 'image', 'value' => '/images/hero-kks.jpg'],
                ],
                'items' => [],
            ],
            [
                'page_slug' => 'accompagnement',
                'section_key' => 'formulas',
                'sort_order' => 2,
                'title' => 'Formules d’Accompagnement',
                'component' => 'AccompagnementFormulasSection.vue',
                'kind' => 'collection',
                'description' => 'Textes des formules Essentiel et Professionnel et libellés des prestations comparées (icônes fixes).',
                'is_active' => true,
                'fields' => [
                    ['id' => 'accomp-form-1', 'key' => 'price_subtext', 'label' => 'Sous-texte sous le tarif', 'type' => 'text', 'value' => 'selon votre infrastructure'],
                    ['id' => 'accomp-form-2', 'key' => 'cta_label', 'label' => 'Texte du bouton de devis', 'type' => 'text', 'value' => 'Demander un devis'],
                    ['id' => 'accomp-form-3', 'key' => 'features_list', 'label' => 'Prestations comparées (1 par ligne, 7 lignes)', 'type' => 'textarea', 'value' => "Surveillance des systèmes\nMises à jour de sécurité\nSupport par e-mail\nSupport WhatsApp prioritaire\nInterventions sur site\nRapport mensuel de performance\nConseil technique"],
                ],
                'items' => [
                    ['id' => 'essentiel', 'title' => 'Essentiel', 'subtitle' => 'POUR DÉMARRER', 'description' => 'La sérénité nécessaire pour maintenir vos outils essentiels en condition.', 'meta' => 'Sur devis', 'labels' => ['title' => 'Nom de la formule', 'subtitle' => 'Badge en haut à droite', 'description' => 'Description', 'meta' => 'Tarif affiché']],
                    ['id' => 'professionnel', 'title' => 'Professionnel', 'subtitle' => 'LE PLUS CHOISI', 'description' => 'Un accompagnement complet pour les systèmes au cœur de votre activité.', 'meta' => 'Sur devis', 'labels' => ['title' => 'Nom de la formule', 'subtitle' => 'Badge en haut à droite', 'description' => 'Description', 'meta' => 'Tarif affiché']],
                ],
            ],
            [
                'page_slug' => 'accompagnement',
                'section_key' => 'marquee-cta',
                'sort_order' => 3,
                'title' => 'Bandeau Défilant & CTA Final',
                'component' => 'ServicesMarqueeCtaSection.vue',
                'kind' => 'shared',
                'description' => 'Textes du double bandeau défilant et du bouton d’appel à l’action.',
                'is_active' => true,
                'fields' => [
                    ['id' => 'accomp-cta-1', 'key' => 'top_marquee', 'label' => 'Texte défilant supérieur', 'type' => 'text', 'value' => 'IMAGINONS · CONSTRUISONS · ÉCHANGEONS · AVANÇONS ·'],
                    ['id' => 'accomp-cta-2', 'key' => 'bottom_marquee', 'label' => 'Texte défilant inférieur', 'type' => 'text', 'value' => 'UN IMPACT DURABLE · VOTRE PROJET · NOTRE EXPERTISE ·'],
                    ['id' => 'accomp-cta-3', 'key' => 'cta_label', 'label' => 'Libellé du bouton CTA', 'type' => 'text', 'value' => 'PARLONS DE VOTRE PROJET'],
                ],
                'items' => [],
            ],

            // =================================================================
            // 5. CONTACT (/contact)
            // =================================================================
            [
                'page_slug' => 'contact',
                'section_key' => 'hero',
                'sort_order' => 1,
                'title' => 'Hero Contact & Accès Direct',
                'component' => 'ContactHeroSection.vue',
                'kind' => 'section',
                'description' => 'En-tête « Parlons de votre projet », texte d’accroche et carte de contact direct.',
                'is_active' => true,
                'fields' => [
                    ['id' => 'cnt-hero-1', 'key' => 'headline_line_1', 'label' => 'Titre principal — Ligne 1', 'type' => 'text', 'value' => 'Parlons de'],
                    ['id' => 'cnt-hero-2', 'key' => 'headline_line_2', 'label' => 'Titre principal — Ligne 2', 'type' => 'text', 'value' => 'votre projet'],
                    ['id' => 'cnt-hero-3', 'key' => 'subtitle', 'label' => 'Texte d’introduction', 'type' => 'textarea', 'value' => 'Racontez-nous votre ambition. Notre équipe vous aide à préciser le besoin et à choisir le meilleur chemin pour avancer.'],
                    ['id' => 'cnt-hero-4', 'key' => 'primary_cta_label', 'label' => 'Bouton principal', 'type' => 'text', 'value' => 'Décrire mon projet'],
                    ['id' => 'cnt-hero-5', 'key' => 'whatsapp_cta_label', 'label' => 'Lien WhatsApp', 'type' => 'text', 'value' => 'Écrire sur WhatsApp'],
                    ['id' => 'cnt-hero-6', 'key' => 'card_title', 'label' => 'Titre de la carte contact', 'type' => 'text', 'value' => 'Parlons maintenant'],
                    ['id' => 'cnt-hero-7', 'key' => 'phone', 'label' => 'Numéro de téléphone / WhatsApp', 'type' => 'text', 'value' => '+33 6 99 44 96 19'],
                    ['id' => 'cnt-hero-8', 'key' => 'background_image', 'label' => 'Image de fond (Hero)', 'type' => 'image', 'value' => '/images/hero-kks.jpg'],
                ],
                'items' => [],
            ],
            [
                'page_slug' => 'contact',
                'section_key' => 'statement-cards',
                'sort_order' => 2,
                'title' => 'Déclaration, E-mail & 3 Engagements',
                'component' => 'ContactStatementCardsSection.vue',
                'kind' => 'section',
                'description' => 'Phrase d’accroche, e-mail de contact et textes des 3 cartes d’engagement (icônes fixes).',
                'is_active' => true,
                'fields' => [
                    ['id' => 'cnt-st-1', 'key' => 'statement_line_1', 'label' => 'Phrase d’accroche — Ligne 1', 'type' => 'text', 'value' => 'Une idée, un besoin, un problème à résoudre ?'],
                    ['id' => 'cnt-st-2', 'key' => 'statement_line_2', 'label' => 'Phrase d’accroche — Ligne 2', 'type' => 'text', 'value' => 'Parlez-nous-en, nous vous répondrons sous 24 h.'],
                    ['id' => 'cnt-st-3', 'key' => 'email', 'label' => 'Adresse e-mail affichée', 'type' => 'email', 'value' => 'kks-technologies@outlook.com'],
                    ['id' => 'cnt-st-4', 'key' => 'whatsapp_note', 'label' => 'Mention sous l’e-mail', 'type' => 'text', 'value' => 'WhatsApp professionnel : +33 6 99 44 96 19 · ligne internationale'],
                ],
                'items' => [
                    ['id' => 'reponse', 'title' => 'Réponse sous 24h', 'description' => 'Votre demande est lue et traitée rapidement par notre équipe.', 'labels' => ['title' => 'Titre de l’engagement', 'description' => 'Description']],
                    ['id' => 'devis', 'title' => 'Devis clair et sans engagement', 'description' => 'Un périmètre précis, un budget transparent, aucune surprise.', 'labels' => ['title' => 'Titre de l’engagement', 'description' => 'Description']],
                    ['id' => 'interlocuteur', 'title' => 'Un interlocuteur dédié', 'description' => 'Une personne qui connaît votre projet et suit chaque étape.', 'labels' => ['title' => 'Titre de l’engagement', 'description' => 'Description']],
                ],
            ],
            [
                'page_slug' => 'contact',
                'section_key' => 'multi-step-form',
                'sort_order' => 3,
                'title' => 'Formulaire Multi-étapes (01/03 à 03/03)',
                'component' => 'ContactMultiStepFormSection.vue',
                'kind' => 'collection',
                'description' => 'Textes d’introduction du formulaire et intitulés des 3 étapes.',
                'is_active' => true,
                'fields' => [
                    ['id' => 'cnt-frm-1', 'key' => 'availability_badge', 'label' => 'Pastille de disponibilité', 'type' => 'text', 'value' => 'UN CRÉNEAU DISPONIBLE CE MOIS-CI'],
                    ['id' => 'cnt-frm-2', 'key' => 'eyebrow', 'label' => 'Sur-titre colonne gauche', 'type' => 'text', 'value' => 'VOTRE PROJET'],
                    ['id' => 'cnt-frm-3', 'key' => 'title_line_1', 'label' => 'Titre — Ligne 1', 'type' => 'text', 'value' => 'Parlons de'],
                    ['id' => 'cnt-frm-4', 'key' => 'title_line_2', 'label' => 'Titre — Ligne 2', 'type' => 'text', 'value' => 'votre projet.'],
                    ['id' => 'cnt-frm-5', 'key' => 'email', 'label' => 'Adresse e-mail affichée', 'type' => 'email', 'value' => 'kks-technologies@outlook.com'],
                    ['id' => 'cnt-frm-6', 'key' => 'description', 'label' => 'Texte explicatif', 'type' => 'textarea', 'value' => 'Trois étapes, deux minutes. Nous étudions chaque demande avec attention et revenons vers vous sous 24h ouvrées.'],
                    ['id' => 'cnt-frm-7', 'key' => 'reassurance', 'label' => 'Mention confidentialité', 'type' => 'text', 'value' => '01 — 03 · SIMPLE ET CONFIDENTIEL'],
                ],
                'items' => [
                    ['id' => 'step-1', 'meta' => 'QUI ÊTES-VOUS ?', 'subtitle' => 'FAISONS CONNAISSANCE', 'title' => 'À qui avons-nous le plaisir de parler ?', 'labels' => ['meta' => 'Tag en haut à droite', 'subtitle' => 'Sur-titre', 'title' => 'Question de l’étape']],
                    ['id' => 'step-2', 'meta' => 'VOTRE PROJET', 'subtitle' => 'CADRONS VOTRE BESOIN', 'title' => 'Quel projet souhaitez-vous faire avancer ?', 'labels' => ['meta' => 'Tag en haut à droite', 'subtitle' => 'Sur-titre', 'title' => 'Question de l’étape']],
                    ['id' => 'step-3', 'meta' => 'NOUS SOMMES CURIEUX', 'subtitle' => 'UNE DERNIÈRE CHOSE', 'title' => 'Racontez-nous ce que vous avez en tête.', 'labels' => ['meta' => 'Tag en haut à droite', 'subtitle' => 'Sur-titre', 'title' => 'Question de l’étape']],
                ],
            ],

            // =================================================================
            // 6. À PROPOS (/a-propos)
            // =================================================================
            [
                'page_slug' => 'a-propos',
                'section_key' => 'hero',
                'sort_order' => 1,
                'title' => 'Hero Notre Histoire',
                'component' => 'AProposHeroSection.vue',
                'kind' => 'section',
                'description' => 'Textes d’ouverture « Notre Histoire », introduction et carte partenaire.',
                'is_active' => true,
                'fields' => [
                    ['id' => 'ap-hero-1', 'key' => 'headline_line_1', 'label' => 'Titre principal — Ligne 1', 'type' => 'text', 'value' => 'Notre'],
                    ['id' => 'ap-hero-2', 'key' => 'headline_line_2', 'label' => 'Titre principal — Ligne 2', 'type' => 'text', 'value' => 'Histoire'],
                    ['id' => 'ap-hero-3', 'key' => 'subtitle', 'label' => 'Texte d’introduction', 'type' => 'textarea', 'value' => 'Une équipe ivoirienne qui associe regard stratégique, culture du détail et maîtrise technologique.'],
                    ['id' => 'ap-hero-4', 'key' => 'primary_cta_label', 'label' => 'Bouton principal', 'type' => 'text', 'value' => 'Démarrer un projet'],
                    ['id' => 'ap-hero-5', 'key' => 'secondary_cta_label', 'label' => 'Lien secondaire', 'type' => 'text', 'value' => 'Découvrir la suite'],
                    ['id' => 'ap-hero-6', 'key' => 'partner_title', 'label' => 'Carte partenaire — Titre', 'type' => 'text', 'value' => 'Un partenaire technologique de confiance'],
                    ['id' => 'ap-hero-7', 'key' => 'partner_subtext', 'label' => 'Carte partenaire — Sous-texte', 'type' => 'text', 'value' => 'WhatsApp professionnel · ligne internationale +33'],
                    ['id' => 'ap-hero-8', 'key' => 'background_image', 'label' => 'Image de fond (Hero)', 'type' => 'image', 'value' => '/images/hero-kks.jpg'],
                ],
                'items' => [],
            ],
            [
                'page_slug' => 'a-propos',
                'section_key' => 'story-values',
                'sort_order' => 2,
                'title' => 'Histoire & 3 Valeurs',
                'component' => 'AProposStoryValuesSection.vue',
                'kind' => 'collection',
                'description' => 'Texte manifeste de KKS Technologies et les 3 cartes valeurs.',
                'is_active' => true,
                'fields' => [
                    ['id' => 'ap-val-1', 'key' => 'story_before', 'label' => 'Histoire — Début du texte', 'type' => 'textarea', 'value' => 'Fondée par M. Kadio Kouamé Serge en 2018 et basée à Angré 8e Tranche, Abidjan, KKS Technologies accompagne les organisations qui veulent construire mieux. Notre mission,'],
                    ['id' => 'ap-val-2', 'key' => 'story_highlight', 'label' => 'Histoire — Expression mise en valeur', 'type' => 'text', 'value' => 'Innovation & Excellence'],
                    ['id' => 'ap-val-3', 'key' => 'story_after', 'label' => 'Histoire — Suite du texte', 'type' => 'textarea', 'value' => ', guide chaque choix, de la première idée au suivi quotidien.'],
                ],
                'items' => [
                    ['id' => 'val-1', 'title' => 'Clarté', 'description' => 'Nous expliquons les choix, les délais et les enjeux sans complexité inutile.', 'labels' => ['title' => 'Nom de la valeur', 'description' => 'Description']],
                    ['id' => 'val-2', 'title' => 'Exigence', 'description' => "Chaque détail compte lorsqu'il s'agit de créer des solutions qui durent.", 'labels' => ['title' => 'Nom de la valeur', 'description' => 'Description']],
                    ['id' => 'val-3', 'title' => 'Proximité', 'description' => 'Nous avançons à vos côtés, avec écoute, disponibilité et responsabilité.', 'labels' => ['title' => 'Nom de la valeur', 'description' => 'Description']],
                ],
            ],
            [
                'page_slug' => 'a-propos',
                'section_key' => 'team',
                'sort_order' => 3,
                'title' => 'L’Équipe KKS Technologies',
                'component' => 'AProposTeamSection.vue',
                'kind' => 'collection',
                'description' => 'Gérez les membres de l’équipe (nom, rôle, présentation et photo portrait). Vous pouvez ajouter, réordonner ou supprimer des membres librement.',
                'is_active' => true,
                'fields' => [
                    ['id' => 'ap-team-1', 'key' => 'eyebrow', 'label' => 'Sur-titre', 'type' => 'text', 'value' => "L'ÉQUIPE"],
                    ['id' => 'ap-team-2', 'key' => 'heading', 'label' => 'Phrase d’accroche', 'type' => 'textarea', 'value' => 'Des profils complémentaires, réunis par la même exigence.'],
                    ['id' => 'ap-team-3', 'key' => 'count_label', 'label' => 'Compteur affiché', 'type' => 'text', 'value' => '04 PROFILS'],
                    ['id' => 'ap-team-4', 'key' => 'explore_label', 'label' => 'Texte d’indication de défilement', 'type' => 'text', 'value' => 'GLISSER POUR EXPLORER'],
                ],
                'items' => [
                    ['id' => 'founder', 'title' => 'Kadio Kouamé Serge', 'meta' => 'PRÉSIDENT-FONDATEUR', 'subtitle' => 'Direction générale & vision stratégique', 'description' => 'Fondateur de KKS Technologies en 2018 à Abidjan, il pilote la vision stratégique et veille à l’exigence de qualité sur chaque projet accompagné.', 'image' => '/images/team-founder.jpg', 'labels' => ['title' => 'Nom', 'meta' => 'Badge rôle', 'subtitle' => 'Fonction', 'description' => 'Présentation', 'image' => 'Photo du profil']],
                    ['id' => 'engineering', 'title' => 'Ingénierie & Produit', 'subtitle' => 'Architecture logicielle, Web & Mobile', 'description' => 'Nos développeurs et architectes conçoivent des plateformes robustes, rapides et évolutives, pensées pour durer et supporter votre croissance.', 'image' => '/images/team-engineering.jpg', 'labels' => ['title' => 'Nom du pôle', 'subtitle' => 'Spécialité', 'description' => 'Présentation', 'image' => 'Photo du pôle']],
                    ['id' => 'strategy', 'title' => 'Conseil & Stratégie', 'subtitle' => 'Cadrage métier, audit & gouvernance IT', 'description' => 'Nous traduisons vos enjeux opérationnels en feuilles de route claires, avec des choix technologiques maîtrisés et adaptés à votre organisation.', 'image' => '/images/team-strategy.jpg', 'labels' => ['title' => 'Nom du pôle', 'subtitle' => 'Spécialité', 'description' => 'Présentation', 'image' => 'Photo du pôle']],
                    ['id' => 'design', 'title' => 'Design & Expérience', 'subtitle' => 'Identité digitale, UI/UX & clarté d’usage', 'description' => 'Chaque interface est dessinée avec soin pour offrir une expérience fluide, moderne et immédiatement compréhensible par vos utilisateurs.', 'image' => '/images/team-design.jpg', 'labels' => ['title' => 'Nom du pôle', 'subtitle' => 'Spécialité', 'description' => 'Présentation', 'image' => 'Photo du pôle']],
                ],
            ],
            [
                'page_slug' => 'a-propos',
                'section_key' => 'metrics',
                'sort_order' => 4,
                'title' => 'Chiffres Clés',
                'component' => 'AProposMetricsSection.vue',
                'kind' => 'collection',
                'description' => 'Les 4 chiffres clés affichés en bas de la page À propos.',
                'is_active' => true,
                'fields' => [],
                'items' => [
                    ['id' => 'met-1', 'title' => '2018', 'subtitle' => 'Année de création', 'labels' => ['title' => 'Chiffre / Valeur', 'subtitle' => 'Libellé']],
                    ['id' => 'met-2', 'title' => '24h', 'subtitle' => 'Délai de réponse', 'labels' => ['title' => 'Chiffre / Valeur', 'subtitle' => 'Libellé']],
                    ['id' => 'met-3', 'title' => '99,9%', 'subtitle' => 'Objectif de disponibilité', 'labels' => ['title' => 'Chiffre / Valeur', 'subtitle' => 'Libellé']],
                    ['id' => 'met-4', 'title' => 'Abidjan', 'subtitle' => "Angré 8e Tranche, Côte d'Ivoire", 'labels' => ['title' => 'Chiffre / Valeur', 'subtitle' => 'Libellé']],
                ],
            ],
            [
                'page_slug' => 'a-propos',
                'section_key' => 'marquee-cta',
                'sort_order' => 5,
                'title' => 'Bandeau Défilant & Barre de statut',
                'component' => 'ServicesMarqueeCtaSection.vue',
                'kind' => 'shared',
                'description' => 'Textes des bandeaux défilants, bouton principal et barre de statut inférieure.',
                'is_active' => true,
                'fields' => [
                    ['id' => 'ap-cta-1', 'key' => 'top_marquee', 'label' => 'Texte défilant supérieur', 'type' => 'text', 'value' => 'CONSTRUISONS · AVANÇONS · ÉCHANGEONS · IMAGINONS ·'],
                    ['id' => 'ap-cta-2', 'key' => 'bottom_marquee', 'label' => 'Texte défilant inférieur', 'type' => 'text', 'value' => 'UN IMPACT DURABLE · VOTRE VISION · NOTRE EXPERTISE ·'],
                    ['id' => 'ap-cta-3', 'key' => 'cta_label', 'label' => 'Libellé du bouton CTA', 'type' => 'text', 'value' => 'PARLONS DE VOTRE PROJET'],
                    ['id' => 'ap-cta-4', 'key' => 'bottom_left_text', 'label' => 'Barre de statut — Texte gauche', 'type' => 'text', 'value' => 'KKS TECHNOLOGIES — ABIDJAN'],
                    ['id' => 'ap-cta-5', 'key' => 'bottom_right_text', 'label' => 'Barre de statut — Texte droite', 'type' => 'text', 'value' => 'Disponible sur WhatsApp'],
                ],
                'items' => [],
            ],
        ];
    }
}
