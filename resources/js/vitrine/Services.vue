<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import ServicesEngagementSection from '@/vitrine/Components/ServicesEngagementSection.vue';
import ServicesHeroSection from '@/vitrine/Components/ServicesHeroSection.vue';
import ServicesInteractiveShowcase from '@/vitrine/Components/ServicesInteractiveShowcase.vue';
import ServicesMarqueeCtaSection from '@/vitrine/Components/ServicesMarqueeCtaSection.vue';
</script>

<template>
    <Head title="Nos Services — KKS Technologies" />

    <!-- 1. Full-Screen Hero: "Nos Services" + Floating Partner Card & Fixed Top-Right KKS Emblem -->
    <ServicesHeroSection />

    <!-- 2. Interactive Sticky Scroll Showcase: 01/04 Web, 02/04 Mobile, 03/04 Consulting IT, 04/04 Maintenance & Support (with IDÉAL POUR & 01..03 points) -->
    <ServicesInteractiveShowcase variant="services" />

    <!-- 3. 3 White Pillar Cards immediately following 04/04 (Sur mesure, Design moderne et élégant, Performance et fiabilité) -->
    <ServicesEngagementSection mode="cards" />

    <!-- 4. Kinetic Dual Marquee + Giant Pill CTA "PARLONS DE VOTRE PROJET" -->
    <ServicesMarqueeCtaSection />
</template>
