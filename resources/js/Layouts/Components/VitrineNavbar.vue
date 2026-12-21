<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { ArrowUpRight, X } from '@lucide/vue';
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';
import { usePageReveal } from '@/Core/composables/usePageReveal';
import { siteConfig } from '@/Core/config/site';
import {
    PROJECT_FORM_HREF,
    scrollToProjectForm,
} from '@/Core/lib/projectAnchor';
import WhatsAppQrCode from '@/Shared/Components/WhatsAppQrCode.vue';

const page = usePage();
const whatsappHref = computed(
    () => page.props.whatsapp?.whatsappHref ?? siteConfig.contact.whatsappHref,
);
const phoneHref = computed(
    () => page.props.whatsapp?.phoneHref ?? siteConfig.contact.phoneHref,
);
const { isPageRevealed } = usePageReveal();
const isHovered = ref(false);
const isScrollingUp = ref(false);
const isMenuOpen = ref(false);
const isLogoFlipped = ref(false);

let lastScrollY = 0;
let scrollStopTimeout: ReturnType<typeof setTimeout> | null = null;
let removeNavigateListener: (() => void) | null = null;

const currentPath = computed(() => page.url.split(/[?#]/)[0] || '/');

// Primary menu links matching the screenshot ("Accueil", "Services", "Réalisations", "Accompagnement", "Contact", "À propos")
const menuLinks = [
    { label: 'Accueil', href: '/' },
    { label: 'Services', href: '/services' },
    { label: 'Réalisations', href: '/realisations' },
    { label: 'Accompagnement', href: '/conseil-support' },
    { label: 'Contact', href: '/contact' },
    { label: 'À propos', href: '/a-propos' },
];

// The dock expands into the full bar when scrolling up or hovered (and closes when scrolling down or stopped)
const isExpanded = computed(
    () => (isScrollingUp.value || isHovered.value) && !isMenuOpen.value,
);

function handleScroll() {
    const currentScrollY = Math.max(0, window.scrollY);
    const delta = currentScrollY - lastScrollY;

    if (scrollStopTimeout) {
        clearTimeout(scrollStopTimeout);
    }

    if (delta < -2 && currentScrollY > 10) {
        // Scrolling up -> open bar
        isScrollingUp.value = true;
    } else if (delta > 2 || currentScrollY <= 10) {
        // Scrolling down or back at top -> close bar
        isScrollingUp.value = false;
    }

    lastScrollY = currentScrollY;

    // Close the bar when scrolling stops
    scrollStopTimeout = setTimeout(() => {
        isScrollingUp.value = false;
    }, 650);
}

function resetDockState() {
    isMenuOpen.value = false;
    isLogoFlipped.value = false;
    isHovered.value = false;
    isScrollingUp.value = false;
    if (scrollStopTimeout) {
        clearTimeout(scrollStopTimeout);
        scrollStopTimeout = null;
    }
    if (typeof window !== 'undefined') {
        lastScrollY = 0;
        requestAnimationFrame(() => {
            lastScrollY = Math.max(0, window.scrollY);
        });
    }
}

function toggleMenu() {
    isMenuOpen.value = !isMenuOpen.value;
    isHovered.value = false;
    isScrollingUp.value = false;
    if (!isMenuOpen.value) {
        isLogoFlipped.value = false;
    }
}

function closeMenu() {
    isMenuOpen.value = false;
    isLogoFlipped.value = false;
    isHovered.value = false;
    isScrollingUp.value = false;
}

function handleProjectCtaClick(event: MouseEvent) {
    closeMenu();
    if (
        typeof window !== 'undefined' &&
        window.location.pathname === '/contact'
    ) {
        event.preventDefault();
        scrollToProjectForm();
    }
}

function toggleLogoFlip() {
    isLogoFlipped.value = !isLogoFlipped.value;
}

// Clicking the center KKS logo reloads the page and triggers the splash screen animation
function handleLogoReload() {
    resetDockState();
    window.scrollTo({ top: 0, behavior: 'smooth' });
    window.dispatchEvent(new CustomEvent('kks:trigger-splash'));
    router.visit('/', {
        preserveState: false,
        preserveScroll: false,
    });
}

watch(
    () => page.url,
    () => {
        resetDockState();
    },
);

onMounted(() => {
    lastScrollY = Math.max(0, window.scrollY);
    window.addEventListener('scroll', handleScroll, { passive: true });
    removeNavigateListener = router.on('navigate', () => {
        resetDockState();
    });
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
    if (removeNavigateListener) {
        removeNavigateListener();
        removeNavigateListener = null;
    }
    if (scrollStopTimeout) {
        clearTimeout(scrollStopTimeout);
    }
});
</script>

<template>
    <!-- Backdrop when menu is open -->
    <Transition
        enter-active-class="transition duration-300 ease-out"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition duration-200 ease-in"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div
            v-if="isMenuOpen"
            class="fixed inset-0 z-40 bg-[#0f172a]/30 backdrop-blur-[5px]"
            @click="closeMenu"
        />
    </Transition>

    <!-- Bottom-Center Floating KKS Dock & Menu -->
    <div
        class="fixed inset-x-0 bottom-5 z-50 flex flex-col items-center pointer-events-none transition-all delay-[1080ms] duration-[1450ms] ease-[cubic-bezier(0.16,1,0.3,1)]"
        :class="
            isPageRevealed
                ? 'translate-y-0 opacity-100'
                : 'translate-y-20 opacity-0'
        "
    >
        <!-- Popup Menu Card + Centered Exit Button (same parent column so the round button is always centered on the card) -->
        <Transition
            enter-active-class="transition duration-300 ease-[cubic-bezier(0.16,1,0.3,1)]"
            enter-from-class="translate-y-6 scale-95 opacity-0 blur-sm"
            enter-to-class="translate-y-0 scale-100 opacity-100 blur-0"
            leave-active-class="transition duration-200 ease-in"
            leave-from-class="translate-y-0 scale-100 opacity-100 blur-0"
            leave-to-class="translate-y-4 scale-95 opacity-0 blur-sm"
        >
            <div
                v-if="isMenuOpen"
                class="pointer-events-auto mx-auto flex w-[90vw] max-w-[350px] flex-col items-center sm:w-[350px]"
            >
                <!-- White Menu Card -->
                <div
                    class="relative max-h-[calc(100vh-104px)] w-full overflow-x-hidden overflow-y-auto rounded-[26px] border border-white/90 bg-white p-4 shadow-[0_30px_80px_-15px_rgba(19,27,46,0.32)] sm:p-5"
                >
                    <!-- Subtle dot-matrix pattern in top-right corner of the card -->
                    <div
                        class="pointer-events-none absolute top-0 right-0 size-28 bg-[radial-gradient(#cbd5e1_1.2px,transparent_1.2px)] [mask-image:radial-gradient(circle_at_top_right,black_30%,transparent_75%)] [background-size:11px_11px] opacity-70"
                    />

                    <!-- Top-Right Flippable KKS Badge (Absolute so flipping to QR Code never resizes the card) -->
                    <div
                        class="absolute top-4 right-4 z-20 [perspective:800px] sm:top-5 sm:right-5"
                    >
                        <button
                            type="button"
                            :title="
                                isLogoFlipped
                                    ? 'Cliquer pour revoir le logo KKS'
                                    : 'Cliquer pour afficher le QR Code WhatsApp'
                            "
                            :aria-label="
                                isLogoFlipped
                                    ? 'Afficher le logo KKS'
                                    : 'Afficher le QR Code WhatsApp'
                            "
                            class="relative grid transition-all duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] [transform-style:preserve-3d] hover:scale-105 active:scale-95"
                            :class="
                                isLogoFlipped
                                    ? 'size-28 [transform:rotateY(180deg)]'
                                    : 'size-11 [transform:rotateY(0deg)]'
                            "
                            @click="toggleLogoFlip"
                        >
                            <!-- Front Face of the Badge: Dark KKS Logo -->
                            <span
                                class="col-start-1 row-start-1 flex size-full items-center justify-center rounded-xl bg-[#0b0e17] p-1.5 shadow-[0_8px_20px_-4px_rgba(11,14,23,0.45)] [backface-visibility:hidden]"
                            >
                                <span
                                    class="pointer-events-none absolute inset-0 rounded-xl bg-radial from-white/25 via-transparent to-transparent opacity-80"
                                />
                                <img
                                    src="/images/logo_KKS.png"
                                    alt="KKS Technologies"
                                    draggable="false"
                                    class="relative z-10 h-7 w-auto object-contain brightness-0 invert"
                                />
                            </span>

                            <!-- Back Face of the Badge: Dynamic Scannable WhatsApp QR Code -->
                            <span
                                class="col-start-1 row-start-1 flex size-full items-center justify-center rounded-xl border border-slate-200 bg-white p-1.5 shadow-[0_12px_28px_-4px_rgba(19,27,46,0.28)] [backface-visibility:hidden] [transform:rotateY(180deg)]"
                            >
                                <WhatsAppQrCode class="size-full" />
                            </span>
                        </button>
                    </div>

                    <!-- Main Large Vertical Navigation Links (full-line underline across the card on hover) -->
                    <nav
                        class="relative z-10 pt-9 flex w-full flex-col items-start"
                        aria-label="Menu principal"
                    >
                        <ul class="flex w-full flex-col items-start space-y-0.5">
                            <li
                                v-for="item in menuLinks"
                                :key="item.label"
                                class="group relative w-full"
                            >
                                <Link
                                    :href="item.href"
                                    class="block w-full py-0.5 text-[21px] leading-[1.18] font-normal tracking-[-0.025em] transition-colors sm:text-[23px]"
                                    :class="
                                        currentPath === item.href
                                            ? 'text-[#131b2e]'
                                            : 'text-[#7b8798] group-hover:text-[#131b2e]'
                                    "
                                    @click="closeMenu"
                                >
                                    <span>{{ item.label }}</span>
                                </Link>
                                <span
                                    class="pointer-events-none absolute bottom-0 left-0 h-[1.5px] w-full origin-left scale-x-0 rounded-full bg-[#131b2e] transition-transform duration-200 ease-out group-hover:scale-x-100"
                                />
                            </li>
                        </ul>
                    </nav>

                    <!-- Horizontal Divider -->
                    <div class="my-3 h-px w-full bg-slate-200/80 sm:my-3.5" />

                    <!-- Two-Column Secondary Links (full column width underline on hover for each li) -->
                    <div
                        class="grid grid-cols-2 gap-4 text-[13px] text-slate-500 sm:text-[13.5px]"
                    >
                        <ul class="space-y-1">
                            <li class="group relative w-full">
                                <Link
                                    href="/conseil-support"
                                    class="block w-full py-0.5 transition-colors group-hover:text-[#131b2e]"
                                    @click="closeMenu"
                                >
                                    <span>Support</span>
                                </Link>
                                <span
                                    class="pointer-events-none absolute bottom-0 left-0 h-[1.5px] w-full origin-left scale-x-0 rounded-full bg-[#131b2e] transition-transform duration-200 ease-out group-hover:scale-x-100"
                                />
                            </li>
                            <li class="group relative w-full">
                                <Link
                                    href="/contact"
                                    class="block w-full py-0.5 transition-colors group-hover:text-[#131b2e]"
                                    @click="closeMenu"
                                >
                                    <span>Mentions légales</span>
                                </Link>
                                <span
                                    class="pointer-events-none absolute bottom-0 left-0 h-[1.5px] w-full origin-left scale-x-0 rounded-full bg-[#131b2e] transition-transform duration-200 ease-out group-hover:scale-x-100"
                                />
                            </li>
                            <li class="group relative w-full">
                                <Link
                                    href="/contact"
                                    class="block w-full py-0.5 transition-colors group-hover:text-[#131b2e]"
                                    @click="closeMenu"
                                >
                                    <span>Confidentialité</span>
                                </Link>
                                <span
                                    class="pointer-events-none absolute bottom-0 left-0 h-[1.5px] w-full origin-left scale-x-0 rounded-full bg-[#131b2e] transition-transform duration-200 ease-out group-hover:scale-x-100"
                                />
                            </li>
                        </ul>

                        <ul class="space-y-1">
                            <li class="group relative w-full">
                                <Link
                                    href="/a-propos"
                                    class="block w-full py-0.5 transition-colors group-hover:text-[#131b2e]"
                                    @click="closeMenu"
                                >
                                    <span>À propos</span>
                                </Link>
                                <span
                                    class="pointer-events-none absolute bottom-0 left-0 h-[1.5px] w-full origin-left scale-x-0 rounded-full bg-[#131b2e] transition-transform duration-200 ease-out group-hover:scale-x-100"
                                />
                            </li>
                            <li class="group relative w-full">
                                <a
                                    :href="phoneHref"
                                    class="block w-full py-0.5 transition-colors group-hover:text-[#131b2e]"
                                >
                                    <span>Téléphone</span>
                                </a>
                                <span
                                    class="pointer-events-none absolute bottom-0 left-0 h-[1.5px] w-full origin-left scale-x-0 rounded-full bg-[#131b2e] transition-transform duration-200 ease-out group-hover:scale-x-100"
                                />
                            </li>
                            <li class="group relative w-full">
                                <a
                                    :href="whatsappHref"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="block w-full py-0.5 transition-colors group-hover:text-[#131b2e]"
                                >
                                    <span>WhatsApp</span>
                                </a>
                                <span
                                    class="pointer-events-none absolute bottom-0 left-0 h-[1.5px] w-full origin-left scale-x-0 rounded-full bg-[#131b2e] transition-transform duration-200 ease-out group-hover:scale-x-100"
                                />
                            </li>
                        </ul>
                    </div>

                    <!-- Bottom Full-Width Dark Navy CTA Button -->
                    <Link
                        :href="PROJECT_FORM_HREF"
                        class="mt-3.5 flex h-[44px] w-full items-center justify-center gap-2 rounded-[14px] bg-[#1a2342] text-[14.5px] font-medium text-white shadow-sm transition hover:bg-[#25325e]"
                        @click="handleProjectCtaClick"
                    >
                        <span>Démarrer un projet</span>
                        <ArrowUpRight class="size-4 stroke-[2]" />
                    </Link>
                </div>

                <!-- Round Exit Button strictly centered in the middle below the menu card -->
                <button
                    type="button"
                    aria-label="Fermer le menu"
                    class="mt-2.5 flex size-11 items-center justify-center self-center rounded-full bg-[#1e2640] text-white shadow-[0_14px_34px_-6px_rgba(19,27,46,0.45)] transition hover:scale-105 hover:bg-[#273254] active:scale-95"
                    @click="closeMenu"
                >
                    <X class="size-5 stroke-[1.75]" />
                </button>
            </div>
        </Transition>

        <!-- Morphing Bottom Pill (Disappears by becoming blurry when menu is open) -->
        <div
            class="pointer-events-auto relative mx-auto flex items-center justify-center"
            :class="isMenuOpen ? 'h-0 overflow-visible' : 'h-[62px]'"
            @mouseenter="!isMenuOpen && (isHovered = true)"
            @mouseleave="isHovered = false"
        >
            <div
                class="relative mx-auto flex items-center justify-between border border-slate-200/85 bg-white/95 shadow-[0_14px_38px_-6px_rgba(19,27,46,0.18)] backdrop-blur-xl transition-all duration-350 ease-[cubic-bezier(0.16,1,0.3,1)]"
                :class="[
                    isMenuOpen
                        ? 'pointer-events-none absolute bottom-0 scale-90 opacity-0 blur-md'
                        : 'scale-100 opacity-100 blur-0',
                    isExpanded
                        ? 'h-[62px] w-[92vw] max-w-[490px] rounded-[21px] pl-6 pr-1.5 sm:w-[490px]'
                        : 'h-14 w-14 justify-center rounded-[18px] px-0 hover:scale-105',
                ]"
            >
                <!-- Blinking light halo around the closed logo dock -->
                <template v-if="!isExpanded && !isMenuOpen">
                    <span
                        class="kks-logo-glow pointer-events-none absolute -inset-1.5 -z-10 rounded-[22px]"
                    />
                    <span
                        class="kks-logo-ring pointer-events-none absolute -inset-[2px] rounded-[20px]"
                    />
                </template>

                <!-- Left 2-line Drawer Button (clicking it opens the menu) -->
                <button
                    v-if="isExpanded"
                    type="button"
                    aria-label="Ouvrir le menu"
                    class="flex size-10 shrink-0 flex-col items-start justify-center gap-1.5 rounded-xl p-2 text-[#131b2e] transition hover:bg-slate-100"
                    @click="toggleMenu"
                >
                    <span class="h-[2px] w-5 rounded-full bg-[#131b2e]" />
                    <span class="h-[2px] w-3.5 rounded-full bg-[#131b2e]" />
                </button>

                <!-- Center KKS X Emblem (faicon_KKS.png — with blinking light halo) -->
                <button
                    type="button"
                    aria-label="Recharger la page d'accueil KKS Technologies"
                    title="Recharger la page d'accueil"
                    class="relative flex items-center justify-center rounded-xl p-1.5 transition-transform duration-200 active:scale-95"
                    :class="isExpanded ? 'ml-6' : 'size-full'"
                    @click="handleLogoReload"
                >
                    <!-- Subtle blinking light around the logo itself -->
                    <span
                        class="kks-emblem-pulse pointer-events-none absolute inset-1 rounded-full"
                    />
                    <img
                        src="/images/faicon_KKS.png"
                        alt="KKS"
                        draggable="false"
                        class="relative z-10 w-auto object-contain transition-all duration-300"
                        :class="isExpanded ? 'h-8' : 'h-7'"
                    />
                </button>

                <!-- Right CTA Button inside the Pill: "Démarrer un projet" (visible when expanded) -->
                <Link
                    v-if="isExpanded"
                    :href="PROJECT_FORM_HREF"
                    class="inline-flex h-[48px] shrink-0 items-center justify-center rounded-[16px] bg-[#1a2342] px-6 text-[16px] font-medium text-white shadow-xs transition hover:bg-[#263361]"
                    @click="handleProjectCtaClick"
                >
                    Démarrer un projet
                </Link>
            </div>
        </div>
    </div>
</template>

<style scoped>
@keyframes kksGlowBlink {
    0%,
    70%,
    100% {
        opacity: 0;
        transform: scale(0.96);
        box-shadow: 0 0 0 0 rgba(96, 165, 250, 0);
    }
    85% {
        opacity: 0.75;
        transform: scale(1.04);
        box-shadow:
            0 0 14px 3px rgba(96, 165, 250, 0.38),
            0 0 24px 7px rgba(59, 130, 246, 0.18);
    }
}

@keyframes kksEmblemBlink {
    0%,
    70%,
    100% {
        opacity: 0;
        box-shadow: 0 0 0 0 rgba(96, 165, 250, 0);
    }
    85% {
        opacity: 0.65;
        box-shadow: 0 0 12px 3px rgba(96, 165, 250, 0.35);
    }
}

.kks-logo-glow {
    background: radial-gradient(
        circle,
        rgba(96, 165, 250, 0.35) 0%,
        rgba(59, 130, 246, 0.14) 55%,
        transparent 75%
    );
    animation: kksGlowBlink 5s ease-in-out infinite;
}

.kks-logo-ring {
    border: 1.5px solid rgba(96, 165, 250, 0.45);
    animation: kksGlowBlink 5s ease-in-out infinite;
}

.kks-emblem-pulse {
    background: radial-gradient(
        circle,
        rgba(96, 165, 250, 0.3) 0%,
        transparent 70%
    );
    animation: kksEmblemBlink 5s ease-in-out infinite;
}
</style>
