<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { cn } from '@/Core/lib/utils';

const props = withDefaults(
    defineProps<{
        href?: string;
        external?: boolean;
        type?: 'button' | 'submit' | 'reset';
        size?: 'sm' | 'md' | 'lg';
        disabled?: boolean;
        class?: string;
    }>(),
    {
        href: undefined,
        external: false,
        type: 'button',
        size: 'md',
        disabled: false,
        class: '',
    },
);

const sizeClasses = computed(() => {
    switch (props.size) {
        case 'sm':
            return 'px-5 py-2.5 text-xs rounded-[12px]';
        case 'lg':
            return 'px-8 py-4 text-base rounded-[16px]';
        default:
            return 'px-7 py-3.5 text-sm sm:text-[17.5px] rounded-[14px]';
    }
});

const baseClasses = computed(() =>
    cn(
        'inline-flex items-center justify-center gap-2.5 font-medium tracking-[-0.01em] text-white transition-all duration-200 select-none',
        'bg-gradient-to-r from-[#364885] via-[#29386b] to-[#1c264f]',
        'border border-[#243263]',
        'shadow-[inset_0_1px_0_0_rgba(255,255,255,0.16),0_8px_22px_-4px_rgba(24,34,70,0.42)]',
        'hover:-translate-y-0.5 hover:from-[#3f5398] hover:via-[#30417a] hover:to-[#222e5e] hover:shadow-[inset_0_1px_0_0_rgba(255,255,255,0.22),0_12px_28px_-4px_rgba(24,34,70,0.52)]',
        'focus-visible:ring-2 focus-visible:ring-[#364885]/60 focus-visible:ring-offset-2 focus-visible:outline-none active:translate-y-0',
        'disabled:pointer-events-none disabled:opacity-55',
        sizeClasses.value,
        props.class,
    ),
);
</script>

<template>
    <a
        v-if="href && external"
        :href="href"
        target="_blank"
        rel="noopener noreferrer"
        :class="baseClasses"
    >
        <slot />
    </a>
    <Link v-else-if="href" :href="href" :class="baseClasses">
        <slot />
    </Link>
    <button v-else :type="type" :disabled="disabled" :class="baseClasses">
        <slot />
    </button>
</template>
