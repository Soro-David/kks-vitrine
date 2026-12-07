<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import ContactHeroSection from '@/vitrine/Components/ContactHeroSection.vue';
import ContactMultiStepFormSection from '@/vitrine/Components/ContactMultiStepFormSection.vue';
import ContactStatementCardsSection from '@/vitrine/Components/ContactStatementCardsSection.vue';
</script>

<template>
    <Head title="Parlons de votre projet — Contact KKS Technologies" />

    <!-- Screen 1: Full-Screen Hero "Parlons de votre projet" + "Parlons maintenant" card & Fixed Top-Right KKS Emblem -->
    <ContactHeroSection />

    <!-- Screens 2, 3 & 4: Two-Tone Statement + Email Pill Bar (kks-technologies@outlook.com) + 3 White Commitment Cards -->
    <ContactStatementCardsSection />

    <!-- Screens 5 & 6: 3-Step Interactive Project Inquiry Form (01/03 .. 03/03) followed by Screen 7 VitrineFooter in VitrineLayout -->
    <ContactMultiStepFormSection />
</template>
