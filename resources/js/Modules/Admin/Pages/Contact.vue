<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Mail } from '@lucide/vue';
import PageSectionsShell from '@/Modules/Admin/Components/PageSectionsShell.vue';
import type { SiteSectionData } from '@/Modules/Admin/types';
import { dashboard } from '@/routes';
import { contact } from '@/routes/admin';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Tableau de bord', href: dashboard() },
            { title: 'Contact', href: contact() },
        ],
    },
});

defineProps<{
    sections: SiteSectionData[];
}>();
</script>

<template>
    <Head title="Admin · Contact" />

    <PageSectionsShell
        page-slug="contact"
        page-title="Page Contact"
        page-description="Modifiez les textes, coordonnées, engagements et intitulés du formulaire Contact."
        public-url="/contact"
        public-url-label="/contact"
        :icon="Mail"
        :sections="sections"
    />
</template>
