<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { FolderKanban } from '@lucide/vue';
import PageSectionsShell from '@/Modules/Admin/Components/PageSectionsShell.vue';
import type { SiteSectionData } from '@/Modules/Admin/types';
import { dashboard } from '@/routes';
import { realisations } from '@/routes/admin';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Tableau de bord', href: dashboard() },
            { title: 'Réalisations', href: realisations() },
        ],
    },
});

defineProps<{
    sections: SiteSectionData[];
}>();
</script>

<template>
    <Head title="Admin · Réalisations" />

    <PageSectionsShell
        page-slug="realisations"
        page-title="Page Réalisations"
        page-description="Ajoutez, réordonnez ou modifiez vos projets réalisés, leurs textes et leurs visuels du portfolio."
        public-url="/realisations"
        public-url-label="/realisations"
        :icon="FolderKanban"
        :sections="sections"
    />
</template>
