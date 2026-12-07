<script setup lang="ts">
import { cn } from '@/Core/lib/utils';

const props = withDefaults(
    defineProps<{
        badge?: string;
        title: string;
        description?: string;
        align?: 'left' | 'center';
        class?: string;
    }>(),
    {
        badge: undefined,
        description: undefined,
        align: 'left',
        class: '',
    },
);
</script>

<template>
    <div
        :class="
            cn(
                'max-w-3xl',
                align === 'center' ? 'mx-auto text-center' : 'text-left',
                props.class,
            )
        "
    >
        <div
            v-if="badge"
            :class="
                cn(
                    'mb-3 inline-flex items-center gap-2 rounded-full border border-[#364885]/15 bg-[#364885]/6 px-3.5 py-1',
                    align === 'center' ? 'justify-center' : '',
                )
            "
        >
            <span class="size-1.5 rounded-full bg-[#364885]" />
            <span
                class="text-[13.5px] font-semibold tracking-[0.18em] text-[#364885] uppercase"
            >
                {{ badge }}
            </span>
        </div>

        <h2
            class="text-3xl leading-[1.12] font-normal tracking-[-0.03em] text-[#131b2e] sm:text-4xl lg:text-[42px]"
        >
            {{ title }}
        </h2>

        <p
            v-if="description"
            class="mt-4 text-base leading-relaxed text-slate-600 sm:text-lg"
        >
            {{ description }}
        </p>
    </div>
</template>

