<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import RealisationsHeroSection from '@/vitrine/Components/RealisationsHeroSection.vue';
import RealisationsShowcaseSection from '@/vitrine/Components/RealisationsShowcaseSection.vue';
import ServicesMarqueeCtaSection from '@/vitrine/Components/ServicesMarqueeCtaSection.vue';
</script>

<template>
    <Head title="Nos Réalisations — KKS Technologies" />

    <!-- Screen 1: Full-Screen Hero "Nos Réalisations" + Floating Partner Card & Fixed Top-Right KKS Emblem -->
    <RealisationsHeroSection />

    <!-- Screens 2 to 7: Horizontal Left-to-Right & Right-to-Left Project Showcase (01 Plateau Apps, 02 CAR225, 03 Plateau Park, 04 GEMMA, 05 Amour du Prochain, 06 NEXORA) -->
    <RealisationsShowcaseSection />

    <!-- Screen 8: Kinetic Dual Marquee + Giant Pill CTA "PARLONS DE VOTRE PROJET" + Bottom Status Bar (followed by Screen 9 VitrineFooter in VitrineLayout) -->
    <ServicesMarqueeCtaSection show-bottom-bar />
</template>
