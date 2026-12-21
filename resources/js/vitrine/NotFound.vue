<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, ArrowUpRight } from '@lucide/vue';
import { usePageReveal } from '@/Core/composables/usePageReveal';
import KksBrandLogo from '@/Shared/Components/KksBrandLogo.vue';

const { isPageRevealed } = usePageReveal();

const quickLinks = [
    { num: '01', label: 'Services', href: '/services' },
    { num: '02', label: 'Réalisations', href: '/realisations' },
    { num: '03', label: 'Accompagnement', href: '/conseil-support' },
    { num: '04', label: 'À propos', href: '/a-propos' },
    { num: '05', label: 'Contact', href: '/contact' },
];
</script>

<template>
    <Head title="Page introuvable (404) — KKS Technologies" />

    <section
        class="relative flex min-h-screen w-full flex-col justify-between overflow-hidden bg-[#f3f6fb] pb-24 lg:pb-12"
    >
        <!-- Atmospheric Lavender-Blue Light Veil + Subtle Center Dot Matrix -->
        <div
            class="pointer-events-none absolute inset-0 z-0 bg-gradient-to-b from-[#f6f8fd] via-[#f1f4fb] to-[#e7ecf8]"
        >
            <div
                class="absolute -left-[10%] top-[36%] h-[360px] w-[130%] -rotate-[12deg] bg-gradient-to-r from-[#b5c2e8]/32 via-[#a8b6e2]/30 to-[#9daee0]/42 blur-[96px] sm:h-[440px]"
            />
            <div
                class="absolute -bottom-24 -left-16 h-[340px] w-[520px] rounded-full bg-[#b5c3e8]/32 blur-[100px]"
            />
            <div
                class="absolute -right-16 -bottom-24 h-[380px] w-[560px] rounded-full bg-[#aebde5]/34 blur-[105px]"
            />
            <div
                class="absolute -top-24 -left-20 h-[340px] w-[600px] rounded-full bg-white/85 blur-[85px]"
            />
            <div
                class="absolute inset-y-0 left-[18%] w-[64%] bg-[radial-gradient(#283669_1px,transparent_1px)] [mask-image:radial-gradient(ellipse_at_center,black_38%,transparent_76%)] [background-size:14px_14px] opacity-[0.13]"
            />
        </div>

        <!-- Fixed Top-Right KKS Emblem -->
        <div
            class="fixed top-5 right-6 z-30 transition-all delay-[160ms] duration-[1350ms] ease-[cubic-bezier(0.16,1,0.3,1)] sm:right-10 lg:right-12"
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

        <!-- Main 404 Content -->
        <div
            class="relative z-10 mx-auto flex w-full max-w-[1380px] flex-1 flex-col justify-between px-6 pt-10 pb-6 sm:px-10 lg:px-12"
        >
            <!-- Top Eyebrow & Monumental 404 Title -->
            <div class="max-w-[960px]">
                <div
                    class="inline-flex items-center gap-2.5 rounded-full border border-white/90 bg-white/85 px-4 py-1.5 shadow-[0_8px_24px_-10px_rgba(19,27,46,0.1)] backdrop-blur-md transition-all delay-[200ms] duration-[1350ms] ease-[cubic-bezier(0.16,1,0.3,1)]"
                    :class="
                        isPageRevealed
                            ? 'translate-y-0 opacity-100'
                            : 'translate-y-10 opacity-0'
                    "
                >
                    <span class="size-2 rounded-full bg-[#364885]" />
                    <span
                        class="text-[12px] font-semibold tracking-[0.2em] text-[#364885] uppercase"
                    >
                        Erreur 404 · Page introuvable
                    </span>
                </div>

                <h1
                    class="mt-6 text-[56px] leading-[0.95] font-normal tracking-[-0.045em] transition-all delay-[340ms] duration-[1500ms] ease-[cubic-bezier(0.16,1,0.3,1)] sm:text-[88px] md:text-[108px] lg:text-[124px]"
                    :class="
                        isPageRevealed
                            ? 'translate-y-0 opacity-100'
                            : 'translate-y-20 opacity-0'
                    "
                >
                    <span class="block text-[#131b2e]">Cette page</span>
                    <span class="block text-[#5d687a]">n’existe pas.</span>
                </h1>
            </div>

            <!-- Bottom Row: Explanation + Actions | Quick Links Card -->
            <div
                class="mt-12 flex w-full flex-col items-start justify-between gap-10 lg:mt-auto lg:flex-row lg:items-end lg:pt-10"
            >
                <!-- Left Description & CTAs -->
                <div class="max-w-[480px]">
                    <p
                        class="text-[17.5px] leading-[1.6] font-normal text-[#1e293b] transition-all delay-[520ms] duration-[1450ms] ease-[cubic-bezier(0.16,1,0.3,1)] sm:text-[19px]"
                        :class="
                            isPageRevealed
                                ? 'translate-y-0 opacity-100'
                                : 'translate-y-14 opacity-0'
                        "
                    >
                        Le lien que vous avez suivi est peut-être expiré,
                        déplacé ou incorrect. Revenez à l’accueil ou explorez
                        directement nos pages principales.
                    </p>

                    <div
                        class="mt-6 flex flex-wrap items-center gap-5 transition-all delay-[680ms] duration-[1450ms] ease-[cubic-bezier(0.16,1,0.3,1)]"
                        :class="
                            isPageRevealed
                                ? 'translate-y-0 opacity-100'
                                : 'translate-y-14 opacity-0'
                        "
                    >
                        <Link
                            href="/"
                            class="inline-flex h-[52px] shrink-0 items-center justify-center gap-2.5 rounded-[16px] bg-[#222d54] px-7 text-[16px] font-medium text-white shadow-[0_12px_28px_-8px_rgba(24,34,70,0.45)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#2b396b]"
                        >
                            <ArrowLeft class="size-4 stroke-[2]" />
                            <span>Retour à l’accueil</span>
                        </Link>

                        <Link
                            href="/contact"
                            class="group inline-flex shrink-0 items-center gap-2 text-[16px] font-medium text-[#131b2e] transition-colors hover:text-[#364885]"
                        >
                            <span>Nous contacter</span>
                            <ArrowUpRight
                                class="size-4 text-[#131b2e]/80 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-[#364885]"
                            />
                        </Link>
                    </div>
                </div>

                <!-- Right White Card: Quick Navigation -->
                <div
                    class="w-full max-w-[360px] shrink-0 transition-all delay-[840ms] duration-[1550ms] ease-[cubic-bezier(0.16,1,0.3,1)]"
                    :class="
                        isPageRevealed
                            ? 'translate-y-0 opacity-100'
                            : 'translate-y-20 opacity-0'
                    "
                >
                    <div
                        class="rounded-[28px] border border-white/95 bg-white/92 p-7 shadow-[0_22px_50px_-14px_rgba(19,27,46,0.14)] backdrop-blur-md"
                    >
                        <div class="mb-4 flex items-center justify-between">
                            <span
                                class="text-[12px] font-semibold tracking-[0.2em] text-[#364885] uppercase"
                            >
                                Accès rapide
                            </span>
                            <span
                                class="text-[13px] font-medium tracking-[0.12em] text-[#94a3b8]"
                            >
                                404
                            </span>
                        </div>

                        <ul class="flex flex-col">
                            <li v-for="item in quickLinks" :key="item.href">
                                <Link
                                    :href="item.href"
                                    class="group flex w-full items-baseline justify-between border-b border-slate-300/70 py-2.5 transition-colors duration-200 hover:border-[#364885]"
                                >
                                    <span class="flex items-baseline gap-3">
                                        <span
                                            class="text-[12.5px] font-medium tracking-[0.14em] text-[#364885]"
                                        >
                                            {{ item.num }}
                                        </span>
                                        <span
                                            class="text-[16.5px] font-normal text-[#1e293b] transition-transform duration-200 group-hover:translate-x-1 group-hover:text-[#131b2e]"
                                        >
                                            {{ item.label }}
                                        </span>
                                    </span>
                                    <ArrowUpRight
                                        class="size-4 text-slate-400 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-[#364885]"
                                    />
                                </Link>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
