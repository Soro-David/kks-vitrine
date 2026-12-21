<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowUpRight } from '@lucide/vue';
import { computed } from 'vue';
import { usePageReveal } from '@/Core/composables/usePageReveal';
import {
    buildPhoneHref,
    buildWhatsappHref,
    useVitrineContent,
} from '@/Core/composables/useVitrineContent';
import { siteConfig } from '@/Core/config/site';
import {
    PROJECT_FORM_HASH,
    scrollToProjectForm,
} from '@/Core/lib/projectAnchor';
import FloatingPartnerCard from '@/Shared/Components/FloatingPartnerCard.vue';
import KksBrandLogo from '@/Shared/Components/KksBrandLogo.vue';

const { isPageRevealed } = usePageReveal();
const { field } = useVitrineContent('hero');

const phoneDisplay = computed(() =>
    field('phone', siteConfig.contact.phoneDisplay),
);
const phoneHref = computed(() => buildPhoneHref(phoneDisplay.value));
const whatsappHref = computed(() => buildWhatsappHref(phoneDisplay.value));

function handleScrollToProjectForm() {
    scrollToProjectForm();
}
</script>

<template>
    <section
        class="relative flex min-h-screen w-full flex-col justify-between overflow-hidden bg-[#f3f6fb] pb-24 lg:h-screen lg:pb-8"
    >
        <!-- High-res Hero Background Photo + Atmospheric Lavender-Blue Light Veil + Dot Matrix -->
        <div class="pointer-events-none absolute inset-0 z-0 bg-[#f3f6fb]">
            <img
                v-if="field('background_image', '/images/hero-kks.jpg')"
                :src="field('background_image', '/images/hero-kks.jpg')"
                alt="Contacter KKS Technologies"
                class="h-full w-full object-cover object-[68%_center] transition-all duration-[2200ms] ease-[cubic-bezier(0.16,1,0.3,1)]"
                :class="
                    isPageRevealed
                        ? 'translate-y-0 scale-100 opacity-85'
                        : 'translate-y-12 scale-110 opacity-0'
                "
            />
            <!-- Soft daylight blue-white overlay keeping the photo visible -->
            <div
                class="absolute inset-0 bg-gradient-to-r from-[#f4f7fd]/92 via-[#eff3fb]/76 to-[#e6ecf8]/52"
            />
            <div
                class="absolute inset-0 bg-gradient-to-t from-[#e8edf8]/82 via-transparent to-[#f6f8fd]/60"
            />
            <!-- Soft wide lavender-blue light sweeping across the center & lower half -->
            <div
                class="absolute -left-[10%] top-[38%] h-[380px] w-[130%] -rotate-[10deg] bg-gradient-to-r from-[#b5c2e8]/34 via-[#a8b6e2]/32 to-[#9daee0]/42 blur-[96px] sm:h-[460px]"
            />
            <!-- Subtle lower-left & lower-right atmospheric pools -->
            <div
                class="absolute -bottom-24 -left-16 h-[360px] w-[540px] rounded-full bg-[#b5c3e8]/34 blur-[100px]"
            />
            <div
                class="absolute -right-16 -bottom-24 h-[400px] w-[600px] rounded-full bg-[#aebde5]/36 blur-[105px]"
            />
            <!-- Subtle dot-matrix pattern across the center -->
            <div
                class="absolute inset-y-0 left-[18%] w-[64%] bg-[radial-gradient(#283669_1px,transparent_1px)] [mask-image:radial-gradient(ellipse_at_center,black_38%,transparent_76%)] [background-size:14px_14px] opacity-[0.13]"
            />
        </div>

        <!-- Fixed Top-Right KKS Emblem visible across the Contact page -->
        <div
            class="fixed top-5 right-6 z-30 transition-all delay-[180ms] duration-[1350ms] ease-[cubic-bezier(0.16,1,0.3,1)] sm:right-10 lg:right-12"
            :class="
                isPageRevealed
                    ? 'translate-y-0 opacity-100'
                    : 'translate-y-10 opacity-0'
            "
        >
            <Link
                href="/"
                aria-label="KKS Technologies Accueil"
                class="inline-flex transition-opacity hover:opacity-80"
            >
                <KksBrandLogo variant="stacked" />
            </Link>
        </div>

        <!-- Main Full-Screen Hero Content -->
        <div
            class="relative z-10 flex w-full flex-1 flex-col justify-between px-6 pt-3 pb-4 sm:px-10 lg:px-12"
        >
            <!-- Top-Left Skip Pill + Monumental Two-Tone Title ("Parlons de" / "votre projet") -->
            <div class="max-w-[1040px]">
                <a
                    :href="PROJECT_FORM_HASH"
                    class="sr-only focus:not-sr-only focus:mb-3 focus:inline-flex focus:rounded-xl focus:bg-[#131b2e] focus:px-4 focus:py-2 focus:text-xs focus:font-medium focus:text-white"
                    @click.prevent="handleScrollToProjectForm"
                >
                    Aller au contenu
                </a>

                <h1
                    class="text-[67px] leading-[0.94] font-normal tracking-[-0.045em] transition-all delay-[340ms] duration-[1500ms] ease-[cubic-bezier(0.16,1,0.3,1)] sm:text-[104px] md:text-[130px] lg:text-[149px] xl:text-[164px]"
                    :class="
                        isPageRevealed
                            ? 'translate-y-0 opacity-100'
                            : 'translate-y-20 opacity-0'
                    "
                >
                    <span class="block text-[#131b2e]">{{
                        field('headline_line_1', 'Parlons de')
                    }}</span>
                    <span class="block text-[#5d687a]">{{
                        field('headline_line_2', 'votre projet')
                    }}</span>
                </h1>
            </div>

            <!-- Bottom Row: Left Pitch & CTAs / Right "Parlons maintenant" Card -->
            <div
                class="mt-12 flex w-full flex-col items-start justify-between gap-10 lg:mt-auto lg:flex-row lg:items-end"
            >
                <!-- Bottom-Left Description & Action Buttons matching Screen 1 -->
                <div class="max-w-[445px]">
                    <p
                        class="text-[18px] leading-[1.62] font-normal text-[#1e293b] transition-all delay-[560ms] duration-[1450ms] ease-[cubic-bezier(0.16,1,0.3,1)] sm:text-[20.5px]"
                        :class="
                            isPageRevealed
                                ? 'translate-y-0 opacity-100'
                                : 'translate-y-14 opacity-0'
                        "
                    >
                        {{
                            field(
                                'subtitle',
                                'Racontez-nous votre ambition. Notre équipe vous aide à préciser le besoin et à choisir le meilleur chemin pour avancer.',
                            )
                        }}
                    </p>

                    <div
                        class="mt-7 flex flex-wrap items-center gap-6 transition-all delay-[720ms] duration-[1450ms] ease-[cubic-bezier(0.16,1,0.3,1)]"
                        :class="
                            isPageRevealed
                                ? 'translate-y-0 opacity-100'
                                : 'translate-y-14 opacity-0'
                        "
                    >
                        <a
                            :href="PROJECT_FORM_HASH"
                            class="inline-flex h-[52px] items-center justify-center rounded-[16px] bg-[#222d54] px-7 text-[16.5px] font-medium text-white shadow-[0_12px_28px_-8px_rgba(24,34,70,0.45)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#2b396b]"
                            @click.prevent="handleScrollToProjectForm"
                        >
                            {{ field('primary_cta_label', 'Décrire mon projet') }}
                        </a>

                        <a
                            :href="whatsappHref"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="group inline-flex items-center gap-2 text-[16.5px] font-medium text-[#222d54] transition-colors hover:text-[#364885]"
                        >
                            <span>{{
                                field('whatsapp_cta_label', 'Écrire sur WhatsApp')
                            }}</span>
                            <ArrowUpRight
                                class="size-4 text-[#222d54]/85 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-[#364885]"
                            />
                        </a>
                    </div>
                </div>

                <!-- Bottom-Right Floating Partner Card -->
                <div
                    class="transition-all delay-[900ms] duration-[1550ms] ease-[cubic-bezier(0.16,1,0.3,1)] sm:mb-4"
                    :class="
                        isPageRevealed
                            ? 'translate-y-0 opacity-100'
                            : 'translate-y-20 opacity-0'
                    "
                >
                    <FloatingPartnerCard
                        :title="field('card_title', 'Parlons maintenant')"
                        :subtext="`WhatsApp ou appel direct · ${phoneDisplay}`"
                        :whatsapp-href="whatsappHref"
                        :phone-href="phoneHref"
                    />
                </div>
            </div>
        </div>
    </section>
</template>

