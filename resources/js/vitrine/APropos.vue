<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AProposHeroSection from '@/vitrine/Components/AProposHeroSection.vue';
import AProposMetricsSection from '@/vitrine/Components/AProposMetricsSection.vue';
import AProposStoryValuesSection from '@/vitrine/Components/AProposStoryValuesSection.vue';
import AProposTeamSection from '@/vitrine/Components/AProposTeamSection.vue';
import ServicesMarqueeCtaSection from '@/vitrine/Components/ServicesMarqueeCtaSection.vue';
</script>

<template>
    <Head title="Notre Histoire — À propos de KKS Technologies" />

    <!-- Screen 1: Full-Screen Hero "Notre Histoire" + Floating Partner Card & Fixed Top-Right KKS Emblem -->
    <AProposHeroSection />

    <!-- Screens 2 & 3: "DEPUIS 2018 · ABIDJAN" Editorial Statement + 3 White Value Cards (01 Clarté, 02 Exigence, 03 Proximité) -->
    <AProposStoryValuesSection />

    <!-- Screens 4, 5 & 6: "L'ÉQUIPE" + Horizontal Scroll Showcase (Right-to-Left & Left-to-Right across 04 Profils) -->
    <AProposTeamSection />

    <!-- Screen 7: 4 Key Figures Grid (2018, 24h, 99,9%, Abidjan) -->
    <AProposMetricsSection />

    <!-- Screen 8: Kinetic Dual Marquee + Giant Pill CTA "PARLONS DE VOTRE PROJET" + Bottom Status Bar (followed by Screen 9 VitrineFooter in VitrineLayout) -->
    <ServicesMarqueeCtaSection
        show-bottom-bar
        top-marquee-text="CONSTRUISONS · AVANÇONS · ÉCHANGEONS · IMAGINONS ·"
        bottom-marquee-text="UN IMPACT DURABLE · VOTRE VISION · NOTRE EXPERTISE ·"
    />
</template>

