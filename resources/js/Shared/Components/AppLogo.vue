<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';

const name = usePage().props.name || 'KKS Technologies';
</script>

<template>
    <div
        class="flex aspect-square size-8 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-[#131b2e] p-1 text-white shadow-xs ring-1 ring-white/10"
    >
        <img
            src="/images/faicon_KKS.png"
            alt="KKS"
            class="size-full object-contain"
        />
    </div>
    <div class="ml-1.5 grid flex-1 text-left text-sm leading-tight">
        <span class="truncate font-semibold">{{ name }}</span>
        <span class="truncate text-[11px] text-muted-foreground">
            Administration
        </span>
    </div>
</template>
