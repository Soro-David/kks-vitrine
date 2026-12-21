<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { watch } from 'vue';
import { usePageReveal } from '@/Core/composables/usePageReveal';
import { useVitrineSmoothScroll } from '@/Core/composables/useVitrineSmoothScroll';
import VitrineFooter from '@/Layouts/Components/VitrineFooter.vue';
import VitrineNavbar from '@/Layouts/Components/VitrineNavbar.vue';
import KksSplashLoader from '@/Shared/Components/KksSplashLoader.vue';
import { Toaster } from '@/Shared/ui/sonner';

const page = usePage();
const { isPageRevealed, startSplash, triggerPageReveal } = usePageReveal();
useVitrineSmoothScroll();

// Also animate bottom-to-top slowly when navigating between internal vitrine pages
watch(
    () => page.url.split(/[?#]/)[0],
    (newPath, oldPath) => {
        if (newPath !== oldPath && newPath !== '/') {
            startSplash();
            setTimeout(() => {
                triggerPageReveal();
            }, 90);
        }
    },
);
</script>

<template>
    <div
        class="min-h-screen overflow-x-clip bg-[#f4f7fb] font-sans text-[#131b2e] antialiased selection:bg-[#364885] selection:text-white"
    >
        <!-- Full-screen animated loading screen (0 -> 100 counter + 3D phone mockup) -->
        <KksSplashLoader />

        <!-- Page content wrapper with slow bottom-to-top entrance animation -->
        <div
            :class="
                isPageRevealed
                    ? 'opacity-100 transition-all duration-[1750ms] ease-[cubic-bezier(0.16,1,0.3,1)]'
                    : 'translate-y-24 opacity-0 will-change-transform'
            "
        >
            <main id="main-content">
                <slot />
            </main>

            <VitrineFooter />
        </div>

        <!-- Bottom-center floating KKS bar & drawer menu -->
        <VitrineNavbar />

        <Toaster position="top-right" />
    </div>
</template>
