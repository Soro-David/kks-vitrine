<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { usePageReveal } from '@/Core/composables/usePageReveal';
import { useVitrineContent } from '@/Core/composables/useVitrineContent';
import { siteConfig } from '@/Core/config/site';
import FloatingPartnerCard from '@/Shared/Components/FloatingPartnerCard.vue';
import KksBrandLogo from '@/Shared/Components/KksBrandLogo.vue';
import PrimaryButton from '@/Shared/Components/PrimaryButton.vue';
import SecondaryLink from '@/Shared/Components/SecondaryLink.vue';

const { isPageRevealed } = usePageReveal();
const { field } = useVitrineContent('hero');
</script>

<template>
    <section
        class="relative flex min-h-screen w-full flex-col justify-between overflow-hidden bg-[#f3f6fb] lg:h-screen"
    >
        <!-- High-res Hero Background Photo + Atmospheric Lavender-Blue Light Veil + Dot Matrix -->
        <div class="pointer-events-none absolute inset-0 z-0 bg-[#f3f6fb]">
            <img
                :src="field('background_image', '/images/hero-kks.jpg')"
                alt="Consultant KKS Technologies au travail"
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

        <!-- Top Bar: Optional skip link on left + Fixed KKS-TECHNOLOGIES Emblem on top-right -->
        <div
            class="relative z-10 flex w-full items-start justify-between px-6 pt-3 sm:px-10 lg:px-12"
        >
            <a
                href="#nos-expertises"
                class="sr-only focus:not-sr-only focus:mt-3 focus:inline-flex focus:rounded-xl focus:bg-[#131b2e] focus:px-4 focus:py-2 focus:text-xs focus:font-medium focus:text-white"
            >
                Aller au contenu
            </a>
            <div />
        </div>

        <div
            class="fixed top-5 right-6 z-30 transition-all delay-[180ms] duration-[1350ms] ease-[cubic-bezier(0.16,1,0.3,1)] sm:right-10 lg:right-12"
            :class="
                isPageRevealed
                    ? 'translate-y-0 opacity-100'
                    : 'translate-y-12 opacity-0'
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
            class="relative z-10 flex w-full flex-1 flex-col justify-between px-6 pt-1 pb-5 sm:px-10 sm:pb-6 lg:px-12 lg:pb-6"
        >
            <!-- Upper-Left Eyebrow + Giant Headline Block (each animates slowly from bottom to top) -->
            <div class="max-w-[980px]">
                <div
                    class="mb-2 flex items-center gap-2.5 transition-all delay-[260ms] duration-[1350ms] ease-[cubic-bezier(0.16,1,0.3,1)]"
                    :class="
                        isPageRevealed
                            ? 'translate-y-0 opacity-100'
                            : 'translate-y-12 opacity-0'
                    "
                >
                    
                </div>

                <h1
                    class="text-[51px] leading-[0.98] font-normal tracking-[-0.04em] text-[#131b2e] transition-all delay-[420ms] duration-[1500ms] ease-[cubic-bezier(0.16,1,0.3,1)] sm:text-6xl md:text-[84px] lg:text-[99px] xl:text-[112px]"
                    :class="
                        isPageRevealed
                            ? 'translate-y-0 opacity-100'
                            : 'translate-y-20 opacity-0'
                    "
                >
                    {{ field('headline_line_1', 'Sites, applications,') }}<br />
                    {{ field('headline_line_2', 'conseil & support.') }}
                </h1>
            </div>

            <!-- Bottom Row: Left Description + Primary CTA / Right Floating Partner Card -->
            <div
                class="mt-auto flex w-full flex-col items-start justify-between gap-8 pt-10 lg:flex-row lg:items-end lg:pt-0"
            >
                <!-- Bottom-Left Pitch & Actions (staggered slow bottom-to-top entrance) -->
                <div class="max-w-[430px] lg:translate-y-1">
                    <p
                        class="text-[16.5px] leading-[1.58] font-normal text-[#1e293b] transition-all delay-[620ms] duration-[1450ms] ease-[cubic-bezier(0.16,1,0.3,1)] sm:text-[17.5px]"
                        :class="
                            isPageRevealed
                                ? 'translate-y-0 opacity-100'
                                : 'translate-y-16 opacity-0'
                        "
                    >
                        {{ field('description', siteConfig.heroDescription) }}
                    </p>

                    <div
                        class="mt-4 flex flex-wrap items-center gap-5 transition-all delay-[800ms] duration-[1450ms] ease-[cubic-bezier(0.16,1,0.3,1)]"
                        :class="
                            isPageRevealed
                                ? 'translate-y-0 opacity-100'
                                : 'translate-y-16 opacity-0'
                        "
                    >
                        <PrimaryButton href="/contact#formulaire-projet">
                            {{ field('primary_cta_label', 'Parler de mon projet') }}
                        </PrimaryButton>

                        <SecondaryLink href="/realisations">
                            {{ field('secondary_cta_label', 'Voir nos réalisations') }}
                        </SecondaryLink>
                    </div>

                    <p
                        class="mt-3 text-[13.5px] font-normal tracking-[0.01em] text-slate-500 transition-all delay-[940ms] duration-[1450ms] ease-[cubic-bezier(0.16,1,0.3,1)]"
                        :class="
                            isPageRevealed
                                ? 'translate-y-0 opacity-100'
                                : 'translate-y-12 opacity-0'
                        "
                    >
                        {{ field('reassurance', siteConfig.reassurance) }}
                    </p>
                </div>

                <!-- Bottom-Right Floating Partner Card (staggered slow bottom-to-top entrance) -->
                <div
                    class="transition-all delay-[980ms] duration-[1550ms] ease-[cubic-bezier(0.16,1,0.3,1)] lg:mb-1"
                    :class="
                        isPageRevealed
                            ? 'translate-y-0 opacity-100'
                            : 'translate-y-20 opacity-0'
                    "
                >
                    <FloatingPartnerCard
                        :title="field('partner_title', siteConfig.partnerTitle)"
                        :subtext="
                            field('partner_subtext', siteConfig.partnerSubtext)
                        "
                    />
                </div>
            </div>
        </div>
    </section>
</template>
