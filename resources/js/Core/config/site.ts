export interface VitrineNavItem {
    label: string;
    href: string;
    description?: string;
}

export interface KksServiceItem {
    id: string;
    badge: string;
    title: string;
    description: string;
    deliverables: string[];
    metrics: string;
}

export interface KksProjectItem {
    id: string;
    title: string;
    category: string;
    client: string;
    summary: string;
    impact: string;
    tags: string[];
}

export const siteConfig = {
    name: 'KKS Technologies',
    upperName: 'KKS-TECHNOLOGIES',
    badgeLabel: 'KKS TECHNOLOGIES',
    heroTitle: 'Sites, applications,\nconseil & support.',
    heroDescription:
        'KKS Technologies conçoit et maintient les solutions numériques qui simplifient votre activité, servent vos clients et accompagnent durablement votre croissance.',
    reassurance: 'Réponse sous 24 h · Premier échange sans engagement',
    partnerTitle: 'Un partenaire technologique de confiance',
    partnerSubtext: 'WhatsApp ou appel direct · Ligne internationale +225',
    contact: {
        phoneDisplay: '+33 6 99 44 96 19',
        phoneHref: 'tel:+33699449619',
        whatsappHref:
            'https://wa.me/33699449619?text=Bonjour%20KKS%20Technologies%2C%20je%20souhaite%20parler%20de%20mon%20projet.',
        email: 'kks-technologies@outlook.com',
        location: 'Abidjan, Côte d’Ivoire & International',
    },
    navItems: [
        { label: 'Accueil', href: '/' },
        { label: 'Services', href: '/services' },
        { label: 'Réalisations', href: '/realisations' },
        { label: 'Accompagnement', href: '/conseil-support' },
        { label: 'Contact', href: '/contact' },
    ] satisfies VitrineNavItem[],
    services: [
        {
            id: 'sites',
            badge: '01 · SITES & PLATEFORMES',
            title: 'Sites vitrines & portails institutionnels haute performance',
            description:
                'Des expériences web sur mesure, rapides, accessibles et optimisées pour convertir vos visiteurs en clients durables.',
            deliverables: [
                'Design UI/UX exécutif & identité digitale',
                'Architecture SEO technique & temps de chargement < 1s',
                'Back-office intuitif et hébergement sécurisé',
            ],
            metrics: '99.9% de disponibilité garantie',
        },
        {
            id: 'applications',
            badge: '02 · APPLICATIONS MÉTIER & MOBILES',
            title: 'Applications web, SaaS & mobiles sur mesure',
            description:
                'Nous digitalisons vos processus critiques avec des applications robustes, évolutives et connectées à votre écosystème.',
            deliverables: [
                'Applications Laravel / Vue / TypeScript & Mobile',
                'Tableaux de bord décisionnels & automatisations',
                'Intégrations API, paiement mobile & ERP/CRM',
            ],
            metrics: '-45% de temps opérationnel en moyenne',
        },
        {
            id: 'conseil',
            badge: '03 · CONSEIL & INGÉNIERIE',
            title: 'Audit, architecture logicielle & accompagnement produit',
            description:
                'Un regard stratégique et technique pour cadrer vos projets, sécuriser vos choix technologiques et maîtriser vos budgets.',
            deliverables: [
                'Cadrage fonctionnel & cahier des charges',
                'Audit de sécurité, performance et scalabilité',
                'Direction technique externalisée (CTO as a Service)',
            ],
            metrics: 'Feuille de route claire dès la 1re semaine',
        },
        {
            id: 'support',
            badge: '04 · SUPPORT & MAINTENANCE',
            title: 'Infogérance, maintenance évolutive & support réactif',
            description:
                'Vos équipes se concentrent sur votre cœur de métier pendant que nous veillons sur la stabilité et l’évolution de vos outils.',
            deliverables: [
                'Monitoring 24/7 & sauvegardes automatisées',
                'Mises à jour de sécurité et correctifs prioritaires',
                'Support dédié par WhatsApp, téléphone et ticket',
            ],
            metrics: 'Prise en charge critique < 2h',
        },
    ] satisfies KksServiceItem[],
    projects: [
        {
            id: 'fintech-portal',
            title: 'Portail Client & Gestion des Opérations Financières',
            category: 'Application Métier',
            client: 'Groupe Financier Régional',
            summary:
                'Conception d’une plateforme centralisée pour le suivi temps réel des flux, la gestion documentaire et l’espace client sécurisé.',
            impact: '+60% de rapidité de traitement des dossiers',
            tags: ['Laravel', 'Vue 3', 'Sécurité 2FA', 'API Banking'],
        },
        {
            id: 'corporate-platform',
            title: 'Écosystème Digital & Site Institutionnel Multilingue',
            category: 'Site & Plateforme',
            client: 'Holding Industrielle Afrique de l’Ouest',
            summary:
                'Refonte complète de l’identité numérique, portail recrutement et catalogue interactif des filiales du groupe.',
            impact: '×3,2 de demandes qualifiées en 4 mois',
            tags: ['Design System', 'SSR Inertia', 'SEO International'],
        },
        {
            id: 'logistics-suite',
            title: 'Suite Logistique, Traçabilité & Support 24/7',
            category: 'Application & Support',
            client: 'Opérateur Logistique & Transit',
            summary:
                'Déploiement d’un outil de suivi des expéditions avec notifications WhatsApp automatisées et contrat de support continu.',
            impact: '99,98% de continuité de service sur 24 mois',
            tags: ['Temps Réel', 'WhatsApp API', 'Infogérance'],
        },
    ] satisfies KksProjectItem[],
};

