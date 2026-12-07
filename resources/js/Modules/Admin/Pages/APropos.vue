<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Building2 } from '@lucide/vue';
import PageSectionsShell from '@/Modules/Admin/Components/PageSectionsShell.vue';
import type { SiteSectionData } from '@/Modules/Admin/types';
import { dashboard } from '@/routes';
import { apropos } from '@/routes/admin';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Tableau de bord', href: dashboard() },
            { title: 'À propos', href: apropos() },
        ],
    },
});

defineProps<{
    sections: SiteSectionData[];
}>();
</script>

<template>
    <Head title="Admin · À propos" />

    <PageSectionsShell
        page-slug="a-propos"
        page-title="Page À propos"
        page-description="Modifiez les textes de votre histoire, vos valeurs, les photos et profils d’équipe ainsi que les chiffres clés."
        public-url="/a-propos"
        public-url-label="/a-propos"
        :icon="Building2"
        :sections="sections"
    />
</template>
