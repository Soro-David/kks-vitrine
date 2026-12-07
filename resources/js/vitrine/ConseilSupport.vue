<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AccompagnementFormulasSection from '@/vitrine/Components/AccompagnementFormulasSection.vue';
import AccompagnementHeroSection from '@/vitrine/Components/AccompagnementHeroSection.vue';
import ServicesMarqueeCtaSection from '@/vitrine/Components/ServicesMarqueeCtaSection.vue';
</script>

<template>
    <Head title="Accompagnement — KKS Technologies" />

    <!-- Screen 1: Full-Screen Hero "Choisissez votre accompagnement" + Floating Partner Card & Fixed Top-Right KKS Emblem -->
    <AccompagnementHeroSection />

    <!-- Screens 2 & 3: Formula Comparison Cards (01 Essentiel — POUR DÉMARRER | 02 Professionnel — LE PLUS CHOISI) -->
    <AccompagnementFormulasSection />

    <!-- Screen 4: Kinetic Dual Marquee + Giant Pill CTA "PARLONS DE VOTRE PROJET" (followed by Screen 5 VitrineFooter in VitrineLayout) -->
    <div id="accompagnement-cta">
        <ServicesMarqueeCtaSection />
    </div>
</template>
