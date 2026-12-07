<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import HeroSection from '@/vitrine/Components/HeroSection.vue';
import ServicesBenchmarksSection from '@/vitrine/Components/ServicesBenchmarksSection.vue';
import ServicesEngagementSection from '@/vitrine/Components/ServicesEngagementSection.vue';
import ServicesInteractiveShowcase from '@/vitrine/Components/ServicesInteractiveShowcase.vue';
import ServicesMarqueeCtaSection from '@/vitrine/Components/ServicesMarqueeCtaSection.vue';
import VisionMethodeSection from '@/vitrine/Components/VisionMethodeSection.vue';
</script>

<template>
    <Head title="Sites, applications, conseil & support — KKS Technologies" />

    <!-- Screen 1: Hero Accueil ("Sites, applications, conseil & support.") -->
    <HeroSection />

    <!-- Screen 2: DES REPÈRES CONCRETS (2018, 06, 24 h, Abidjan) + RÉALISATIONS (01..06) -->
    <ServicesBenchmarksSection />

    <!-- Screen 3: 3 White Pillar Cards (Sur mesure, Design moderne et élégant, Performance et fiabilité) -->
    <ServicesEngagementSection mode="cards" />

    <!-- Screen 4: NOTRE ENGAGEMENT / Avancez sereinement. Atteignez vos objectifs. -->
    <ServicesEngagementSection mode="statement" />

    <!-- Screens 5 to 8: Interactive Sticky Scroll Showcase (01/04 Web, 02/04 Mobile, 03/04 Consulting IT, 04/04 Maintenance & Support) -->
    <ServicesInteractiveShowcase variant="home" />

    <!-- Screens 9 to 11: NOTRE VISION + NOTRE MÉTHODE ("Un cadre clair. À chaque étape." + 4 étapes 01..04) -->
    <VisionMethodeSection />

    <!-- Screen 12: Kinetic Dual Marquee + Giant Pill CTA "PARLONS DE VOTRE PROJET" (followed by Screen 13 VitrineFooter in VitrineLayout) -->
    <ServicesMarqueeCtaSection />
</template>

