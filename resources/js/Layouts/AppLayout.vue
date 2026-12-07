<script setup lang="ts">
import AppLayout from '@/Layouts/app/AppSidebarLayout.vue';
import type { BreadcrumbItem } from '@/Core/types';

const { breadcrumbs = [] } = defineProps<{
    breadcrumbs?: BreadcrumbItem[];
}>();
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <slot />
    </AppLayout>
</template>
