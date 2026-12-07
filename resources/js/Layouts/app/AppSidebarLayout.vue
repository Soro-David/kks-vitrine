<script setup lang="ts">
import AppContent from '@/Layouts/Components/AppContent.vue';
import AppShell from '@/Layouts/Components/AppShell.vue';
import AppSidebar from '@/Layouts/Components/AppSidebar.vue';
import AppSidebarHeader from '@/Layouts/Components/AppSidebarHeader.vue';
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
    <AppShell variant="sidebar">
        <AppSidebar />
        <AppContent variant="sidebar" class="min-w-0 overflow-x-clip">
            <AppSidebarHeader :breadcrumbs="breadcrumbs" />
            <slot />
        </AppContent>
        <Toaster />
    </AppShell>
</template>
