<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import KksBrandLogo from '@/Shared/Components/KksBrandLogo.vue';
import { home } from '@/routes';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div
        class="flex min-h-svh flex-col items-center justify-center bg-[#f4f7fc] p-6 md:p-10 dark:bg-background"
    >
        <div
            class="w-full max-w-[420px] rounded-2xl border border-border/70 bg-card p-8 shadow-sm sm:p-10"
        >
            <div class="flex flex-col gap-7">
                <div class="flex flex-col items-center gap-4">
                    <Link
                        :href="home()"
                        class="inline-flex items-center justify-center transition-opacity hover:opacity-85"
                        aria-label="KKS Technologies"
                    >
                        <KksBrandLogo variant="inline" />
                    </Link>

                    <div
                        v-if="title || description?.trim()"
                        class="space-y-1.5 text-center"
                    >
                        <h1
                            v-if="title"
                            class="text-xl font-semibold tracking-tight text-foreground"
                        >
                            {{ title }}
                        </h1>
                        <p
                            v-if="description?.trim()"
                            class="text-center text-sm text-muted-foreground"
                        >
                            {{ description }}
                        </p>
                    </div>
                </div>

                <slot />
            </div>
        </div>
    </div>
</template>
