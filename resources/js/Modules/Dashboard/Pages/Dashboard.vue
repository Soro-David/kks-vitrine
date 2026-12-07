<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    ArrowRight,
    BriefcaseBusiness,
    Building2,
    ExternalLink,
    FolderKanban,
    Handshake,
    Home,
    Layers,
    Mail,
    MessageSquareText,
    ShieldCheck,
} from '@lucide/vue';
import { computed } from 'vue';
import { Badge } from '@/Shared/ui/badge';
import { dashboard } from '@/routes';
import {
    accompagnement,
    accueil,
    apropos,
    contact,
    realisations,
    services,
} from '@/routes/admin';
import { index as messagesIndex } from '@/routes/messages';

interface PageStats {
    sections: number;
    fields: number;
    items: number;
}

interface MessagesStats {
    total: number;
    unread: number;
}

const props = withDefaults(
    defineProps<{
        statsByPage?: Record<string, PageStats>;
        messagesStats?: MessagesStats;
    }>(),
    {
        statsByPage: () => ({}),
        messagesStats: () => ({ total: 0, unread: 0 }),
    },
);

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Tableau de bord',
                href: dashboard(),
            },
        ],
    },
});

const page = usePage();
const userName = computed(() => page.props.auth.user?.name ?? 'Administrateur');

const vitrinePages = computed(() => [
    {
        slug: 'accueil',
        title: 'Accueil',
        description:
            'Hero, repères clés, 3 piliers, engagement, vitrine interactive, vision & méthode et bandeau CTA.',
        adminHref: accueil(),
        publicHref: '/',
        publicPath: '/',
        stats: props.statsByPage['accueil'] ?? {
            sections: 0,
            fields: 0,
            items: 0,
        },
        icon: Home,
    },
    {
        slug: 'services',
        title: 'Services',
        description:
            'Hero services, 4 expertises interactives (Web, Mobile, Consulting IT, Support) et piliers.',
        adminHref: services(),
        publicHref: '/services',
        publicPath: '/services',
        stats: props.statsByPage['services'] ?? {
            sections: 0,
            fields: 0,
            items: 0,
        },
        icon: BriefcaseBusiness,
    },
    {
        slug: 'realisations',
        title: 'Réalisations',
        description:
            'Hero portfolio et galerie complète des projets réalisés avec tags, clients et visuels.',
        adminHref: realisations(),
        publicHref: '/realisations',
        publicPath: '/realisations',
        stats: props.statsByPage['realisations'] ?? {
            sections: 0,
            fields: 0,
            items: 0,
        },
        icon: FolderKanban,
    },
    {
        slug: 'accompagnement',
        title: 'Accompagnement',
        description:
            'Hero accompagnement et cartes comparatives des formules (Essentiel, Professionnel…).',
        adminHref: accompagnement(),
        publicHref: '/conseil-support',
        publicPath: '/conseil-support',
        stats: props.statsByPage['accompagnement'] ?? {
            sections: 0,
            fields: 0,
            items: 0,
        },
        icon: Handshake,
    },
    {
        slug: 'contact',
        title: 'Contact',
        description:
            'Coordonnées directes, engagements, configuration du formulaire multi-étapes et demandes.',
        adminHref: contact(),
        publicHref: '/contact',
        publicPath: '/contact',
        stats: props.statsByPage['contact'] ?? {
            sections: 0,
            fields: 0,
            items: 0,
        },
        icon: Mail,
    },
    {
        slug: 'a-propos',
        title: 'À propos',
        description:
            'Notre histoire depuis 2018, 3 valeurs, équipe KKS, chiffres clés et bandeau final.',
        adminHref: apropos(),
        publicHref: '/a-propos',
        publicPath: '/a-propos',
        stats: props.statsByPage['a-propos'] ?? {
            sections: 0,
            fields: 0,
            items: 0,
        },
        icon: Building2,
    },
]);

const totalSections = computed(() =>
    vitrinePages.value.reduce((sum, item) => sum + item.stats.sections, 0),
);
const totalElements = computed(() =>
    vitrinePages.value.reduce(
        (sum, item) => sum + item.stats.fields + item.stats.items,
        0,
    ),
);
</script>

<template>
    <Head title="Tableau de bord" />

    <div class="flex h-full flex-1 flex-col gap-6 p-6">
        <!-- Welcome Banner -->
        <div
            class="relative overflow-hidden rounded-2xl bg-[#131b2e] p-6 text-white sm:p-8"
        >
            <div
                class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_90%_20%,rgba(54,72,133,0.65),transparent_55%)]"
            />
            <div
                class="relative z-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end"
            >
                <div>
                    <p
                        class="text-xs font-medium tracking-[0.2em] text-[#9eb4ff] uppercase"
                    >
                        KKS TECHNOLOGIES · ADMINISTRATION
                    </p>
                    <h1 class="mt-2 text-2xl font-semibold tracking-tight">
                        Bienvenue, {{ userName }}
                    </h1>
                    <p class="mt-1.5 max-w-2xl text-sm text-white/75">
                        Modifiez librement les textes, images et services
                        dynamiques de vos 6 pages vitrines. Les icônes et le
                        design restent préservés.
                    </p>
                </div>

                <a
                    href="/"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex w-fit items-center gap-2 rounded-xl border border-white/15 bg-white/10 px-4 py-2 text-xs font-medium text-white transition-colors hover:bg-white/20"
                >
                    <span>Ouvrir le site vitrine</span>
                    <ExternalLink class="size-3.5" />
                </a>
            </div>
        </div>

        <!-- KPI Strip -->
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div
                class="rounded-2xl border border-sidebar-border/70 bg-card p-5"
            >
                <div class="flex items-center justify-between">
                    <span
                        class="text-xs font-medium tracking-wider text-muted-foreground uppercase"
                    >
                        Pages vitrines
                    </span>
                    <Layers class="size-4 text-[#364885]" />
                </div>
                <p class="mt-2 text-2xl font-semibold">
                    {{ vitrinePages.length }}
                </p>
                <p class="mt-1 text-xs text-muted-foreground">
                    Toutes éditables en temps réel
                </p>
            </div>

            <div
                class="rounded-2xl border border-sidebar-border/70 bg-card p-5"
            >
                <div class="flex items-center justify-between">
                    <span
                        class="text-xs font-medium tracking-wider text-muted-foreground uppercase"
                    >
                        Sections &amp; contenus
                    </span>
                    <FolderKanban class="size-4 text-[#364885]" />
                </div>
                <p class="mt-2 text-2xl font-semibold">
                    {{ totalSections }} sections
                </p>
                <p class="mt-1 text-xs text-muted-foreground">
                    {{ totalElements }} champs &amp; lignes enregistrés en base
                </p>
            </div>

            <Link
                :href="messagesIndex()"
                class="group rounded-2xl border border-sidebar-border/70 bg-card p-5 transition-all hover:border-[#364885]/40 hover:shadow-sm"
            >
                <div class="flex items-center justify-between">
                    <span
                        class="text-xs font-medium tracking-wider text-muted-foreground uppercase"
                    >
                        Messages reçus
                    </span>
                    <MessageSquareText class="size-4 text-[#364885]" />
                </div>
                <div class="mt-2 flex items-baseline gap-2">
                    <p class="text-2xl font-semibold text-foreground">
                        {{ messagesStats.total }}
                    </p>
                    <Badge
                        v-if="messagesStats.unread > 0"
                        class="bg-[#364885] text-[11px] text-white"
                    >
                        {{ messagesStats.unread }} non lu(s)
                    </Badge>
                </div>
                <p
                    class="mt-1 inline-flex items-center gap-1 text-xs text-[#364885] dark:text-[#9eb4ff]"
                >
                    <span>Ouvrir la messagerie</span>
                    <ArrowRight
                        class="size-3 transition-transform group-hover:translate-x-0.5"
                    />
                </p>
            </Link>

            <div
                class="rounded-2xl border border-sidebar-border/70 bg-card p-5"
            >
                <div class="flex items-center justify-between">
                    <span
                        class="text-xs font-medium tracking-wider text-muted-foreground uppercase"
                    >
                        Compte administrateur
                    </span>
                    <ShieldCheck class="size-4 text-emerald-600" />
                </div>
                <p class="mt-2 text-lg font-semibold text-emerald-600">
                    Connecté &amp; vérifié
                </p>
                <p class="mt-1 text-xs text-muted-foreground">
                    {{ page.props.auth.user?.email }}
                </p>
            </div>
        </div>

        <!-- 6 Vitrine Pages Grid -->
        <div>
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-foreground">
                        Gestion des pages du site vitrine
                    </h2>
                    <p class="text-xs text-muted-foreground">
                        Sélectionnez une page pour modifier ses textes, images
                        et services en direct sur le site vitrine.
                    </p>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                <div
                    v-for="item in vitrinePages"
                    :key="item.slug"
                    class="group flex flex-col justify-between rounded-2xl border border-sidebar-border/70 bg-card p-5 transition-all hover:border-[#364885]/40 hover:shadow-sm"
                >
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div
                                class="flex size-10 items-center justify-center rounded-xl bg-[#131b2e]/8 text-[#131b2e] transition-colors group-hover:bg-[#131b2e] group-hover:text-white dark:bg-[#364885]/25 dark:text-[#9eb4ff] dark:group-hover:bg-[#364885] dark:group-hover:text-white"
                            >
                                <component :is="item.icon" class="size-5" />
                            </div>
                            <Badge
                                variant="secondary"
                                class="font-mono text-[11px]"
                            >
                                {{ item.stats.sections }} section(s)
                            </Badge>
                        </div>

                        <h3
                            class="mt-4 text-base font-semibold text-foreground"
                        >
                            {{ item.title }}
                        </h3>
                        <p
                            class="mt-1 text-xs leading-relaxed text-muted-foreground"
                        >
                            {{ item.description }}
                        </p>
                        <p class="mt-2.5 text-[11px] text-muted-foreground">
                            {{ item.stats.fields }} champ(s) ·
                            {{ item.stats.items }} ligne(s)
                        </p>
                    </div>

                    <div
                        class="mt-4 flex items-center justify-between border-t border-sidebar-border/60 pt-4"
                    >
                        <Link
                            :href="item.adminHref"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#364885] transition-colors hover:text-[#131b2e] dark:text-[#9eb4ff] dark:hover:text-white"
                        >
                            <span>Modifier les textes</span>
                            <ArrowRight class="size-3.5" />
                        </Link>

                        <a
                            :href="item.publicHref"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1 font-mono text-[11px] text-muted-foreground transition-colors hover:text-foreground"
                        >
                            <span>{{ item.publicPath }}</span>
                            <ExternalLink class="size-3" />
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
