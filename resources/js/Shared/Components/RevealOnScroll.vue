<script setup lang="ts">
import { onMounted, onUnmounted, ref, watch } from 'vue';
import { usePageReveal } from '@/Core/composables/usePageReveal';
import { cn } from '@/Core/lib/utils';

const props = withDefaults(
    defineProps<{
        delay?: number;
        duration?: number;
        distance?: 'sm' | 'md' | 'lg';
        class?: string;
    }>(),
    {
        delay: 0,
        duration: 1250,
        distance: 'md',
        class: '',
    },
);

const { isPageRevealed } = usePageReveal();
const rootEl = ref<HTMLElement | null>(null);
const inViewport = ref(false);
const isShown = ref(false);

let observer: IntersectionObserver | null = null;

function updateVisibility() {
    if (inViewport.value && isPageRevealed.value) {
        isShown.value = true;
    } else if (!isPageRevealed.value) {
        isShown.value = false;
    }
}

watch(isPageRevealed, () => {
    updateVisibility();
});

onMounted(() => {
    if (!rootEl.value) {
        return;
    }
    observer = new IntersectionObserver(
        (entries) => {
            for (const entry of entries) {
                if (entry.isIntersecting) {
                    inViewport.value = true;
                    updateVisibility();
                }
            }
        },
        {
            threshold: 0.12,
            rootMargin: '0px 0px -40px 0px',
        },
    );
    observer.observe(rootEl.value);
});

onUnmounted(() => {
    observer?.disconnect();
});

const hiddenTransform = {
    sm: 'translate-y-8 opacity-0',
    md: 'translate-y-14 opacity-0',
    lg: 'translate-y-20 opacity-0',
};
</script>

<template>
    <div
        ref="rootEl"
        :style="{
            transitionDuration: `${Math.round(props.duration * 1.22)}ms`,
            transitionDelay: `${Math.round(props.delay * 1.15)}ms`,
            transitionTimingFunction: 'cubic-bezier(0.16, 1, 0.3, 1)',
        }"
        :class="
            cn(
                'transition-all will-change-transform',
                isShown ? 'translate-y-0 opacity-100' : hiddenTransform[distance],
                props.class,
            )
        "
    >
        <slot />
    </div>
</template>

