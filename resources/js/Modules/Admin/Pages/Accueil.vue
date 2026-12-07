<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Home } from '@lucide/vue';
import PageSectionsShell from '@/Modules/Admin/Components/PageSectionsShell.vue';
import type { SiteSectionData } from '@/Modules/Admin/types';
import { dashboard } from '@/routes';
import { accueil } from '@/routes/admin';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Tableau de bord', href: dashboard() },
            { title: 'Accueil', href: accueil() },
        ],
    },
});

defineProps<{
    sections: SiteSectionData[];
}>();
</script>

<template>
    <Head title="Admin · Accueil" />

    <PageSectionsShell
        page-slug="accueil"
        page-title="Page Accueil"
        page-description="Modifiez les textes, l’image de fond du Hero et la liste dynamique des services affichés sur la page d’accueil."
        public-url="/"
        public-url-label="/"
        :icon="Home"
        :sections="sections"
    />
</template>
