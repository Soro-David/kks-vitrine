<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Handshake } from '@lucide/vue';
import PageSectionsShell from '@/Modules/Admin/Components/PageSectionsShell.vue';
import type { SiteSectionData } from '@/Modules/Admin/types';
import { dashboard } from '@/routes';
import { accompagnement } from '@/routes/admin';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Tableau de bord', href: dashboard() },
            { title: 'Accompagnement', href: accompagnement() },
        ],
    },
});

defineProps<{
    sections: SiteSectionData[];
}>();
</script>

<template>
    <Head title="Admin · Accompagnement" />

    <PageSectionsShell
        page-slug="accompagnement"
        page-title="Page Accompagnement"
        page-description="Modifiez les textes des formules d’accompagnement et des prestations comparées."
        public-url="/conseil-support"
        public-url-label="/conseil-support"
        :icon="Handshake"
        :sections="sections"
    />
</template>
