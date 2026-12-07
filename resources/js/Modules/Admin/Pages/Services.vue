<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { BriefcaseBusiness } from '@lucide/vue';
import PageSectionsShell from '@/Modules/Admin/Components/PageSectionsShell.vue';
import type { SiteSectionData } from '@/Modules/Admin/types';
import { dashboard } from '@/routes';
import { services } from '@/routes/admin';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Tableau de bord', href: dashboard() },
            { title: 'Services', href: services() },
        ],
    },
});

defineProps<{
    sections: SiteSectionData[];
}>();
</script>

<template>
    <Head title="Admin · Services" />

    <PageSectionsShell
        page-slug="services"
        page-title="Page Services"
        page-description="Modifiez les textes, images et ajoutez librement des services (numérotation 01/04, 01/05… automatique)."
        public-url="/services"
        public-url-label="/services"
        :icon="BriefcaseBusiness"
        :sections="sections"
    />
</template>
