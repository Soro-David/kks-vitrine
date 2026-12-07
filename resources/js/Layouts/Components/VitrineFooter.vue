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
    <footer class="relative overflow-hidden bg-[#edf1f8] pt-12 text-[#131b2e]">
        <!-- Subtle atmospheric blue glow on the right side matching Screen 13 -->
        <div
            class="pointer-events-none absolute top-0 right-0 h-[560px] w-[520px] rounded-full bg-[#b9c9e8]/45 blur-[110px]"
        />
        <!-- Subtle dot-matrix background -->
        <div
            class="pointer-events-none absolute inset-0 bg-[radial-gradient(#283669_1px,transparent_1px)] [background-size:16px_16px] opacity-[0.08]"
        />

        <div class="relative z-10 mx-auto max-w-[1380px] px-6 sm:px-10 lg:px-12">
            <!-- Top Row: Left WhatsApp QR Card | Right 3 Link Columns -->
            <div
                class="grid items-start gap-12 pb-16 lg:grid-cols-12 lg:pb-20"
            >
                <!-- Left Column: White Rounded WhatsApp QR Card -->
                <div class="lg:col-span-5">
                    <a
                        :href="whatsappHref"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group inline-flex w-full max-w-[400px] items-center gap-6 rounded-[28px] border border-white/95 bg-white p-6 shadow-[0_18px_45px_-16px_rgba(19,27,46,0.08)] transition-all duration-300 hover:-translate-y-0.5 hover:shadow-[0_24px_55px_-14px_rgba(19,27,46,0.13)] sm:p-7"
                    >
                        <!-- Dynamic Scannable WhatsApp QR Code -->
                        <div
                            class="flex size-[116px] shrink-0 items-center justify-center rounded-xl bg-white p-1.5"
                        >
                            <WhatsAppQrCode />
                        </div>

                        <div>
                            <p
                                class="text-[17px] leading-[1.45] font-medium text-[#131b2e]"
                            >
                                Scannez pour nous écrire<br />
                                sur WhatsApp
                            </p>
                            <p class="mt-2 text-[13.5px] text-[#64748b]">
                                Ligne professionnelle · {{ phoneDisplay }}
                            </p>
                        </div>
                    </a>
                </div>

                <!-- Right Column: 3 Navigation Columns matching Screen 13 -->
                <div
                    class="grid grid-cols-2 gap-8 sm:grid-cols-3 lg:col-span-7"
                >
                    <!-- Column 1: Main Pages -->
                    <ul class="space-y-4 text-[18.5px] font-normal text-[#1e293b]">
                        <li>
                            <Link
                                href="/"
                                class="transition-colors hover:text-[#364885]"
                            >
                                Accueil
                            </Link>
                        </li>
                        <li>
                            <Link
                                href="/services"
                                class="transition-colors hover:text-[#364885]"
                            >
                                Services
                            </Link>
                        </li>
                        <li>
                            <Link
                                href="/realisations"
                                class="transition-colors hover:text-[#364885]"
                            >
                                Réalisations
                            </Link>
                        </li>
                        <li>
                            <Link
                                href="/conseil-support"
                                class="transition-colors hover:text-[#364885]"
                            >
                                Accompagnement
                            </Link>
                        </li>
                        <li>
                            <Link
                                href="/contact"
                                class="transition-colors hover:text-[#364885]"
                            >
                                Contact
                            </Link>
                        </li>
                    </ul>

                    <!-- Column 2: Support & Legal -->
                    <ul class="space-y-4 text-[18.5px] font-normal text-[#1e293b]">
                        <li>
                            <Link
                                href="/conseil-support"
                                class="transition-colors hover:text-[#364885]"
                            >
                                Support
                            </Link>
                        </li>
                        <li>
                            <Link
                                href="/contact"
                                class="transition-colors hover:text-[#364885]"
                            >
                                Mentions légales
                            </Link>
                        </li>
                        <li>
                            <Link
                                href="/contact"
                                class="transition-colors hover:text-[#364885]"
                            >
                                Politique de confidentialité
                            </Link>
                        </li>
                    </ul>

                    <!-- Column 3: Direct Links -->
                    <ul class="space-y-4 text-[18.5px] font-normal text-[#1e293b]">
                        <li>
                            <Link
                                href="/a-propos"
                                class="transition-colors hover:text-[#364885]"
                            >
                                À propos
                            </Link>
                        </li>
                        <li>
                            <a
                                :href="`mailto:${siteConfig.contact.email}`"
                                class="transition-colors hover:text-[#364885]"
                            >
                                E-mail
                            </a>
                        </li>
                        <li>
                            <a
                                :href="whatsappHref"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="transition-colors hover:text-[#364885]"
                            >
                                WhatsApp
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Middle Divider & Copyright Row -->
            <div
                class="flex flex-col items-start justify-between gap-4 border-t border-slate-300/70 pt-6 text-[15.5px] text-[#64748b] sm:flex-row sm:items-center"
            >
                <p>Tous droits réservés © 2026 KKS Technologies</p>
                <p>Designed by The Eyes</p>
            </div>

            <!-- Giant Cropped "KKS" Monogram at the Bottom -->
            <div
                class="pointer-events-none mt-6 overflow-hidden select-none sm:mt-8"
                aria-hidden="true"
            >
                <div
                    class="-mb-[0.17em] text-[205px] leading-[0.82] font-bold tracking-[-0.04em] text-[#35447a] sm:text-[335px] md:text-[421px] lg:text-[508px]"
                >
                    KKS
                </div>
            </div>
        </div>
    </footer>
</template>
