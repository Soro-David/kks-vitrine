<script setup lang="ts">
import AppContent from '@/Layouts/Components/AppContent.vue';
import AppHeader from '@/Layouts/Components/AppHeader.vue';
import AppShell from '@/Layouts/Components/AppShell.vue';
import { Toaster } from '@/Shared/ui/sonner';
import type { BreadcrumbItem } from '@/Core/types';

type Props = {
    breadcrumbs?: BreadcrumbItem[];
};

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});
</script>

<template>
    <AppShell variant="header">
        <AppHeader :breadcrumbs="breadcrumbs" />
        <AppContent variant="header">
            <slot />
        </AppContent>
        <Toaster />
    </AppShell>
</template>
