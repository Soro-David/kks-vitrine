<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowUpRight } from '@lucide/vue';
import { cn } from '@/Core/lib/utils';

const props = withDefaults(
    defineProps<{
        href: string;
        external?: boolean;
        showArrow?: boolean;
        class?: string;
    }>(),
    {
        external: false,
        showArrow: true,
        class: '',
    },
);
</script>

<template>
    <a
        v-if="external"
        :href="href"
        target="_blank"
        rel="noopener noreferrer"
        :class="
            cn(
                'group inline-flex items-center gap-1.5 text-sm font-medium text-[#131b2e] transition-colors hover:text-[#364885] sm:text-[17.5px]',
                props.class,
            )
        "
    >
        <span><slot /></span>
        <ArrowUpRight
            v-if="showArrow"
            class="size-4 text-[#131b2e]/75 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-[#364885]"
        />
    </a>
    <Link
        v-else
        :href="href"
        :class="
            cn(
                'group inline-flex items-center gap-1.5 text-sm font-medium text-[#131b2e] transition-colors hover:text-[#364885] sm:text-[17.5px]',
                props.class,
            )
        "
    >
        <span><slot /></span>
        <ArrowUpRight
            v-if="showArrow"
            class="size-4 text-[#131b2e]/75 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-[#364885]"
        />
    </Link>
</template>

