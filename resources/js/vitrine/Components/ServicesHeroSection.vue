<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowUpRight } from '@lucide/vue';
import { usePageReveal } from '@/Core/composables/usePageReveal';
import { useVitrineContent } from '@/Core/composables/useVitrineContent';
import { siteConfig } from '@/Core/config/site';
import FloatingPartnerCard from '@/Shared/Components/FloatingPartnerCard.vue';
import KksBrandLogo from '@/Shared/Components/KksBrandLogo.vue';

const { isPageRevealed } = usePageReveal();
const { field } = useVitrineContent('hero');
</script>

<template>
    <section
        class="relative flex min-h-screen w-full flex-col justify-between overflow-hidden bg-[#f3f6fb] pb-24 lg:pb-10"
    >
        <!-- High-res Hero Background Photo + Atmospheric Lavender-Blue Light Veil + Dot Matrix -->
        <div class="pointer-events-none absolute inset-0 z-0 bg-[#f3f6fb]">
            <img
                v-if="field('background_image', '/images/hero-kks.jpg')"
                :src="field('background_image', '/images/hero-kks.jpg')"
                alt="Nos services KKS Technologies"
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

        <!-- Fixed Top-Right KKS Emblem visible across the Services page -->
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
            class="relative z-10 flex w-full flex-1 flex-col justify-between px-6 pt-5 pb-4 sm:px-10 lg:px-12"
        >
            <!-- Top-Left Eyebrow + Monumental Two-Tone Title ("Nos" / "Services") -->
            <div class="max-w-[960px]">
                <div
                    class="mb-2 flex items-center gap-2.5 transition-all delay-[220ms] duration-[1350ms] ease-[cubic-bezier(0.16,1,0.3,1)]"
                    :class="
                        isPageRevealed
                            ? 'translate-y-0 opacity-100'
                            : 'translate-y-10 opacity-0'
                    "
                >
                    
                </div>

                <h1
                    class="text-[62px] leading-[0.93] font-normal tracking-[-0.045em] transition-all delay-[380ms] duration-[1500ms] ease-[cubic-bezier(0.16,1,0.3,1)] sm:text-[96px] md:text-[118px] lg:text-[132px] xl:text-[148px]"
                    :class="
                        isPageRevealed
                            ? 'translate-y-0 opacity-100'
                            : 'translate-y-20 opacity-0'
                    "
                >
                    <span class="block text-[#131b2e]">{{
                        field('headline_line_1', 'Nos')
                    }}</span>
                    <span class="block text-[#5d687a]">{{
                        field('headline_line_2', 'Services')
                    }}</span>
                </h1>
            </div>

            <!-- Bottom Row: Left Pitch & CTAs / Right Floating Partner Card -->
            <div
                class="mt-12 flex w-full flex-col items-start justify-between gap-10 lg:mt-auto lg:flex-row lg:items-end"
            >
                <!-- Bottom-Left Description, Action Buttons & Reassurance -->
                <div class="max-w-[430px]">
                    <p
                        class="text-[17.5px] leading-[1.6] font-normal text-[#1e293b] transition-all delay-[580ms] duration-[1450ms] ease-[cubic-bezier(0.16,1,0.3,1)] sm:text-[18.5px]"
                        :class="
                            isPageRevealed
                                ? 'translate-y-0 opacity-100'
                                : 'translate-y-14 opacity-0'
                        "
                    >
                        {{
                            field(
                                'subtitle',
                                'Du premier atelier au support quotidien, KKS réunit stratégie, design et ingénierie pour transformer vos ambitions en solutions fiables.',
                            )
                        }}
                    </p>

                    <div
                        class="mt-6 flex flex-wrap items-center gap-6 transition-all delay-[740ms] duration-[1450ms] ease-[cubic-bezier(0.16,1,0.3,1)]"
                        :class="
                            isPageRevealed
                                ? 'translate-y-0 opacity-100'
                                : 'translate-y-14 opacity-0'
                        "
                    >
                        <Link
                            href="/contact#formulaire-projet"
                            class="inline-flex h-[50px] items-center justify-center rounded-[16px] bg-[#222d54] px-7 text-[16.5px] font-medium text-white shadow-[0_12px_28px_-8px_rgba(24,34,70,0.45)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#2b396b]"
                        >
                            {{ field('primary_cta_label', 'Démarrer un projet') }}
                        </Link>

                        <Link
                            href="/realisations"
                            class="group inline-flex items-center gap-2 text-[16.5px] font-medium text-[#131b2e] transition-colors hover:text-[#364885]"
                        >
                            <span>{{
                                field(
                                    'secondary_cta_label',
                                    'Voir nos réalisations',
                                )
                            }}</span>
                            <ArrowUpRight
                                class="size-4 text-[#131b2e]/80 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-[#364885]"
                            />
                        </Link>
                    </div>

                    <p
                        class="mt-4 text-[14px] font-normal tracking-[0.01em] text-slate-400 transition-all delay-[880ms] duration-[1450ms] ease-[cubic-bezier(0.16,1,0.3,1)]"
                        :class="
                            isPageRevealed
                                ? 'translate-y-0 opacity-100'
                                : 'translate-y-10 opacity-0'
                        "
                    >
                        {{
                            field(
                                'reassurance',
                                'Réponse sous 24 h · Premier échange sans engagement',
                            )
                        }}
                    </p>
                </div>

                <!-- Bottom-Right Floating Partner Card -->
                <div
                    class="w-full max-w-[295px] shrink-0 transition-all delay-[940ms] duration-[1550ms] ease-[cubic-bezier(0.16,1,0.3,1)] lg:mb-8"
                    :class="
                        isPageRevealed
                            ? 'translate-y-0 opacity-100'
                            : 'translate-y-20 opacity-0'
                    "
                >
                    <FloatingPartnerCard
                        :title="field('partner_title', siteConfig.partnerTitle)"
                        :subtext="
                            field(
                                'partner_subtext',
                                'WhatsApp professionnel · ligne internationale +33',
                            )
                        "
                    />
                </div>
            </div>
        </div>
    </section>
</template>

