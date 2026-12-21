<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { siteConfig } from '@/Core/config/site';
import WhatsAppQrCode from '@/Shared/Components/WhatsAppQrCode.vue';

const page = usePage();
const whatsappHref = computed(
    () => page.props.whatsapp?.whatsappHref ?? siteConfig.contact.whatsappHref,
);
const phoneDisplay = computed(
    () => page.props.whatsapp?.phoneDisplay ?? siteConfig.contact.phoneDisplay,
);
</script>

<template>
    <footer class="relative overflow-hidden bg-[#f2f5fb] pt-12 text-[#131b2e]">
        <!-- Diagonal atmospheric blue light beam sweeping from bottom-left to upper-right -->
        <div
            class="pointer-events-none absolute -left-[12%] top-[34%] h-[230px] w-[135%] -rotate-[21deg] bg-gradient-to-r from-[#b9c7eb]/20 via-[#9aaadc]/38 to-[#7d8fd2]/50 blur-[76px] sm:top-[30%] sm:h-[310px]"
        />
        <div
            class="pointer-events-none absolute -left-[8%] top-[20%] h-[320px] w-[130%] -rotate-[21deg] bg-gradient-to-r from-transparent via-[#c3d0ec]/26 to-[#8e9fd9]/40 blur-[105px] sm:h-[400px]"
        />
        <!-- Soft atmospheric blue glow pool along the bottom KKS zone -->
        <div
            class="pointer-events-none absolute inset-x-0 -bottom-24 h-[280px] bg-gradient-to-r from-[#b5c3e8]/34 via-[#8d9ed6]/48 to-[#a4b3df]/38 blur-[95px] sm:h-[360px]"
        />
        <!-- Clean light lift in top-left so the diagonal beam stands out -->
        <div
            class="pointer-events-none absolute -top-16 -left-16 h-[260px] w-[460px] rounded-full bg-[#f6f8fc]/80 blur-[70px]"
        />
        <!-- Subtle dot-matrix background -->
        <div
            class="pointer-events-none absolute inset-0 bg-[radial-gradient(#283669_1px,transparent_1px)] [background-size:16px_16px] opacity-[0.07]"
        />

        <div class="relative z-10 mx-auto max-w-[1380px] px-6 sm:px-10 lg:px-12">
            <!-- Top Row framed by matching top & bottom horizontal dividers -->
            <div
                class="grid items-stretch gap-8 border-t border-slate-300/70 py-5 lg:grid-cols-12 lg:items-center lg:gap-10 lg:py-6"
            >
                <!-- Left Column: White Rounded WhatsApp QR Card -->
                <div class="lg:col-span-5">
                    <a
                        :href="whatsappHref"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group inline-flex min-h-[196px] w-full max-w-[440px] items-center gap-6 rounded-[30px] border border-white/95 bg-white p-7 shadow-[0_18px_45px_-16px_rgba(19,27,46,0.08)] transition-all duration-300 hover:-translate-y-0.5 hover:shadow-[0_24px_55px_-14px_rgba(19,27,46,0.13)] sm:p-8"
                    >
                        <!-- Dynamic Scannable WhatsApp QR Code -->
                        <div
                            class="flex size-[132px] shrink-0 items-center justify-center rounded-xl bg-white p-1.5"
                        >
                            <WhatsAppQrCode />
                        </div>

                        <div>
                            <p
                                class="text-[17.5px] leading-[1.42] font-medium text-[#131b2e]"
                            >
                                Scannez pour nous écrire<br />
                                sur WhatsApp
                            </p>
                            <p class="mt-2.5 text-[13.5px] text-[#64748b]">
                                Ligne professionnelle · {{ phoneDisplay }}
                            </p>
                        </div>
                    </a>
                </div>

                <!-- Right Column: 3 Navigation Columns with tight RÉALISATIONS-style horizontal lines -->
                <div
                    class="grid grid-cols-2 items-start gap-x-8 gap-y-5 sm:grid-cols-3 lg:col-span-7"
                >
                    <!-- Column 1: Main Pages -->
                    <ul class="flex flex-col">
                        <li>
                            <Link
                                href="/"
                                class="group flex w-full items-baseline border-b border-slate-300/70 py-1.5 transition-colors duration-200 hover:border-[#364885]"
                            >
                                <span
                                    class="text-[16.5px] font-normal text-[#1e293b] transition-transform duration-200 group-hover:translate-x-1 group-hover:text-[#131b2e]"
                                >
                                    Accueil
                                </span>
                            </Link>
                        </li>
                        <li>
                            <Link
                                href="/services"
                                class="group flex w-full items-baseline border-b border-slate-300/70 py-1.5 transition-colors duration-200 hover:border-[#364885]"
                            >
                                <span
                                    class="text-[16.5px] font-normal text-[#1e293b] transition-transform duration-200 group-hover:translate-x-1 group-hover:text-[#131b2e]"
                                >
                                    Services
                                </span>
                            </Link>
                        </li>
                        <li>
                            <Link
                                href="/realisations"
                                class="group flex w-full items-baseline border-b border-slate-300/70 py-1.5 transition-colors duration-200 hover:border-[#364885]"
                            >
                                <span
                                    class="text-[16.5px] font-normal text-[#1e293b] transition-transform duration-200 group-hover:translate-x-1 group-hover:text-[#131b2e]"
                                >
                                    Réalisations
                                </span>
                            </Link>
                        </li>
                        <li>
                            <Link
                                href="/conseil-support"
                                class="group flex w-full items-baseline border-b border-slate-300/70 py-1.5 transition-colors duration-200 hover:border-[#364885]"
                            >
                                <span
                                    class="text-[16.5px] font-normal text-[#1e293b] transition-transform duration-200 group-hover:translate-x-1 group-hover:text-[#131b2e]"
                                >
                                    Accompagnement
                                </span>
                            </Link>
                        </li>
                        <li>
                            <Link
                                href="/contact"
                                class="group flex w-full items-baseline border-b border-slate-300/70 py-1.5 transition-colors duration-200 hover:border-[#364885]"
                            >
                                <span
                                    class="text-[16.5px] font-normal text-[#1e293b] transition-transform duration-200 group-hover:translate-x-1 group-hover:text-[#131b2e]"
                                >
                                    Contact
                                </span>
                            </Link>
                        </li>
                    </ul>

                    <!-- Column 2: Support & Legal -->
                    <ul class="flex flex-col">
                        <li>
                            <Link
                                href="/conseil-support"
                                class="group flex w-full items-baseline border-b border-slate-300/70 py-1.5 transition-colors duration-200 hover:border-[#364885]"
                            >
                                <span
                                    class="text-[16.5px] font-normal text-[#1e293b] transition-transform duration-200 group-hover:translate-x-1 group-hover:text-[#131b2e]"
                                >
                                    Support
                                </span>
                            </Link>
                        </li>
                        <li>
                            <Link
                                href="/contact"
                                class="group flex w-full items-baseline border-b border-slate-300/70 py-1.5 transition-colors duration-200 hover:border-[#364885]"
                            >
                                <span
                                    class="text-[16.5px] font-normal text-[#1e293b] transition-transform duration-200 group-hover:translate-x-1 group-hover:text-[#131b2e]"
                                >
                                    Mentions légales
                                </span>
                            </Link>
                        </li>
                        <li>
                            <Link
                                href="/contact"
                                class="group flex w-full items-baseline border-b border-slate-300/70 py-1.5 transition-colors duration-200 hover:border-[#364885]"
                            >
                                <span
                                    class="text-[16px] leading-snug font-normal text-[#1e293b] transition-transform duration-200 group-hover:translate-x-1 group-hover:text-[#131b2e] lg:whitespace-nowrap"
                                >
                                    Politique de confidentialité
                                </span>
                            </Link>
                        </li>
                    </ul>

                    <!-- Column 3: Direct Links -->
                    <ul class="flex flex-col">
                        <li>
                            <Link
                                href="/a-propos"
                                class="group flex w-full items-baseline border-b border-slate-300/70 py-1.5 transition-colors duration-200 hover:border-[#364885]"
                            >
                                <span
                                    class="text-[16.5px] font-normal text-[#1e293b] transition-transform duration-200 group-hover:translate-x-1 group-hover:text-[#131b2e]"
                                >
                                    À propos
                                </span>
                            </Link>
                        </li>
                        <li>
                            <a
                                :href="`mailto:${siteConfig.contact.email}`"
                                class="group flex w-full items-baseline border-b border-slate-300/70 py-1.5 transition-colors duration-200 hover:border-[#364885]"
                            >
                                <span
                                    class="text-[16.5px] font-normal text-[#1e293b] transition-transform duration-200 group-hover:translate-x-1 group-hover:text-[#131b2e]"
                                >
                                    E-mail
                                </span>
                            </a>
                        </li>
                        <li>
                            <a
                                :href="whatsappHref"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="group flex w-full items-baseline border-b border-slate-300/70 py-1.5 transition-colors duration-200 hover:border-[#364885]"
                            >
                                <span
                                    class="text-[16.5px] font-normal text-[#1e293b] transition-transform duration-200 group-hover:translate-x-1 group-hover:text-[#131b2e]"
                                >
                                    WhatsApp
                                </span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Middle Divider & Copyright Row -->
            <div
                class="flex flex-col items-start justify-between gap-4 border-t border-slate-300/70 pt-4 text-[15.5px] text-[#64748b] sm:flex-row sm:items-center"
            >
                <p>Tous droits réservés © 2026 KKS Technologies</p>
                <p>Designed by The Eyes</p>
            </div>

            <!-- Giant Cropped "KKS" Monogram at the Bottom -->
            <div
                class="pointer-events-none relative mt-6 overflow-hidden select-none sm:mt-8"
                aria-hidden="true"
            >
                <div
                    class="kks-monogram-flash -mb-[0.17em] text-[205px] leading-[0.82] font-bold tracking-[-0.04em] sm:text-[335px] md:text-[421px] lg:text-[508px]"
                >
                    KKS
                </div>
            </div>
        </div>
    </footer>
</template>

<style scoped>
.kks-monogram-flash {
    color: transparent;
    background-image:
        linear-gradient(
            106deg,
            transparent 32%,
            rgba(116, 146, 236, 0.48) 43%,
            rgba(205, 224, 255, 0.96) 50%,
            rgba(116, 146, 236, 0.48) 57%,
            transparent 68%
        ),
        linear-gradient(#35447a, #35447a);
    background-size: 260% 100%, 100% 100%;
    background-position: 120% 0, 0 0;
    background-repeat: no-repeat;
    -webkit-background-clip: text;
    background-clip: text;
    animation: kks-monogram-sweep 7.5s cubic-bezier(0.37, 0, 0.23, 1) infinite;
}

@keyframes kks-monogram-sweep {
    0% {
        background-position: 120% 0, 0 0;
    }
    74% {
        background-position: -20% 0, 0 0;
    }
    100% {
        background-position: -20% 0, 0 0;
    }
}

@media (prefers-reduced-motion: reduce) {
    .kks-monogram-flash {
        animation: none;
        background-image: linear-gradient(#35447a, #35447a);
        background-position: 0 0;
    }
}
</style>