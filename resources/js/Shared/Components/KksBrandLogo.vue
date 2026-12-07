<script setup lang="ts">
import { cn } from '@/Core/lib/utils';

const props = withDefaults(
    defineProps<{
        variant?: 'stacked' | 'inline';
        light?: boolean;
        class?: string;
    }>(),
    {
        variant: 'stacked',
        light: false,
        class: '',
    },
);
</script>

<template>
    <div
        :class="
            cn(
                'inline-flex items-center justify-center select-none',
                props.class,
            )
        "
    >
        <img
            src="/images/logo_KKS.png"
            alt="KKS Technologies"
            draggable="false"
            :class="
                cn(
                    'w-auto object-contain transition-transform duration-300',
                    variant === 'stacked'
                        ? 'h-16 sm:h-20 lg:h-24'
                        : 'h-11 sm:h-13',
                    light ? 'brightness-0 invert' : '',
                )
            "
        />
    </div>
</template>
