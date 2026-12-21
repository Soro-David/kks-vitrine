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
                        ? 'h-12 sm:h-16 lg:h-[76px]'
                        : 'h-9 sm:h-11',
                    light ? 'brightness-0 invert' : '',
                )
            "
        />
    </div>
</template>
