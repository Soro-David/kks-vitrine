<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowRight } from '@lucide/vue';
import { onMounted, onUnmounted, ref } from 'vue';
import { useVitrineContent } from '@/Core/composables/useVitrineContent';
import { siteConfig } from '@/Core/config/site';
import RevealOnScroll from '@/Shared/Components/RevealOnScroll.vue';

const props = withDefaults(
    defineProps<{
        showBottomBar?: boolean;
        topMarqueeText?: string;
        bottomMarqueeText?: string;
    }>(),
    {
        showBottomBar: false,
        topMarqueeText: 'IMAGINONS · CONSTRUISONS · ÉCHANGEONS · AVANÇONS ·',
        bottomMarqueeText:
            'UN IMPACT DURABLE · VOTRE PROJET · NOTRE EXPERTISE ·',
    },
);

const { field } = useVitrineContent('marquee-cta');

const sectionRef = ref<HTMLElement | null>(null);
const ctaOffsetX = ref(0);
let rafId: number | null = null;

function updateCtaOffset() {
    rafId = null;
    if (!sectionRef.value) {
        return;
    }

    const rect = sectionRef.value.getBoundingClientRect();
    const viewportHeight = window.innerHeight;
    const totalTravel = viewportHeight + rect.height;
    if (totalTravel <= 0) {
        return;
    }

    const progress = Math.max(
        0,
        Math.min(1, (viewportHeight - rect.top) / totalTravel),
    );

    const maxShift =
        window.innerWidth >= 1024 ? 120 : window.innerWidth >= 640 ? 64 : 20;

    // Gradually glides from left (-maxShift) to right (+maxShift) as the user scrolls
    ctaOffsetX.value = (progress - 0.5) * 2 * maxShift;
}

function handleScroll() {
    if (rafId === null) {
        rafId = window.requestAnimationFrame(updateCtaOffset);
    }
}

onMounted(() => {
    updateCtaOffset();
    window.addEventListener('scroll', handleScroll, { passive: true });
    window.addEventListener('resize', handleScroll, { passive: true });
});

onUnmounted(() => {
    if (rafId !== null) {
        window.cancelAnimationFrame(rafId);
    }
    window.removeEventListener('scroll', handleScroll);
    window.removeEventListener('resize', handleScroll);
});
</script>

<template>
    <section
        ref="sectionRef"
        class="relative overflow-hidden bg-gradient-to-b from-[#f3f6fc] via-[#eef2fa] to-[#e6ebf7] pt-24 sm:pt-32"
        :class="props.showBottomBar ? 'pb-10 sm:pb-12' : 'pb-36 sm:pb-44'"
    >
        <!-- Atmospheric lavender-blue glow sweeping across the lower-center & bottom-right -->
        <div
            class="pointer-events-none absolute -right-[8%] -bottom-24 h-[340px] w-[78%] -rotate-[12deg] bg-gradient-to-r from-[#b8c4e7]/32 via-[#a4b3df]/50 to-[#8d9ed6]/64 blur-[92px] sm:h-[440px]"
        />
        <div
            class="pointer-events-none absolute -bottom-24 left-[6%] h-[260px] w-[54%] rounded-full bg-[#bcc8e8]/30 blur-[96px]"
        />
        <!-- Bright airy lift in top-left -->
        <div
            class="pointer-events-none absolute -top-20 -left-16 h-[260px] w-[520px] rounded-full bg-white/80 blur-[80px]"
        />
        <!-- Subtle dot-matrix background -->
        <div
            class="pointer-events-none absolute inset-0 bg-[radial-gradient(#283669_1px,transparent_1px)] [mask-image:radial-gradient(ellipse_at_center,black_30%,transparent_75%)] [background-size:16px_16px] opacity-[0.1]"
        />

        <div class="relative flex w-full items-center justify-center py-8 sm:py-12">
            <!-- Dual Background Horizontal Kinetic Marquee (Seamless Infinite Top & Bottom Lines) -->
            <div
                class="pointer-events-none flex w-full flex-col justify-center gap-5 overflow-hidden select-none sm:gap-8 lg:gap-10"
                aria-hidden="true"
            >
                <!-- Line 1: Solid Muted Slate-Blue Uppercase Marquee (Endless Left) -->
                <div class="flex w-full overflow-hidden whitespace-nowrap">
                    <div
                        class="animate-kks-marquee-left flex w-max shrink-0 items-center text-[84px] leading-[1.02] font-semibold tracking-[-0.03em] text-[#7b88a2]/85 uppercase will-change-transform sm:text-[132px] lg:text-[172px]"
                    >
                        <span
                            v-for="copy in 4"
                            :key="`top-${copy}`"
                            class="shrink-0 pr-10"
                        >
                            {{ field('top_marquee', props.topMarqueeText) }}
                        </span>
                    </div>
                </div>

                <!-- Line 2: Hollow Outlined Uppercase Marquee (Endless Right) -->
                <div class="flex w-full overflow-hidden whitespace-nowrap">
                    <div
                        class="animate-kks-marquee-right flex w-max shrink-0 items-center text-[84px] leading-[1.02] font-semibold tracking-[-0.03em] text-transparent uppercase will-change-transform [-webkit-text-stroke:1.6px_rgba(123,136,162,0.44)] sm:text-[132px] lg:text-[172px]"
                    >
                        <span
                            v-for="copy in 4"
                            :key="`bottom-${copy}`"
                            class="shrink-0 pr-10"
                        >
                            {{ field('bottom_marquee', props.bottomMarqueeText) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Centered Giant Pill CTA Button ("PARLONS DE VOTRE PROJET") gliding left-to-right on scroll -->
            <div class="absolute inset-0 z-10 flex items-center justify-center px-6">
                <RevealOnScroll :duration="1400" class="w-full max-w-[780px]">
                    <div
                        class="w-full transition-transform duration-300 ease-out will-change-transform"
                        :style="{
                            transform: `translate3d(${ctaOffsetX.toFixed(1)}px, 0, 0)`,
                        }"
                    >
                        <Link
                            href="/contact#formulaire-projet"
                            class="group flex h-[112px] w-full items-center justify-between rounded-full bg-[#1e2749] pr-4 pl-10 text-white shadow-[0_28px_65px_-12px_rgba(19,27,46,0.42)] transition-all duration-500 hover:scale-[1.015] hover:bg-[#253159] sm:h-[156px] sm:pr-5 sm:pl-16"
                        >
                            <span
                                class="text-[20px] font-normal tracking-[0.02em] text-white uppercase sm:text-[30px]"
                            >
                                {{ field('cta_label', 'PARLONS DE VOTRE PROJET') }}
                            </span>

                            <span
                                class="flex size-[84px] shrink-0 items-center justify-center rounded-full bg-white text-[#131b2e] shadow-md transition-transform duration-500 group-hover:scale-105 sm:size-[122px]"
                            >
                                <ArrowRight
                                    class="size-7 stroke-[1.75] transition-transform duration-300 group-hover:translate-x-1 sm:size-9"
                                />
                            </span>
                        </Link>
                    </div>
                </RevealOnScroll>
            </div>
        </div>

        <!-- Bottom Corner Status Bar matching Screen 8 ("KKS TECHNOLOGIES — ABIDJAN" | "Disponible sur WhatsApp") -->
        <div
            v-if="props.showBottomBar"
            class="relative z-10 mx-auto mt-24 flex max-w-[1440px] items-center justify-between px-6 pt-6 text-[13.5px] sm:mt-32 sm:px-10 lg:px-12"
        >
            <span
                class="font-medium tracking-[0.18em] text-[#4a5568] uppercase"
            >
                {{ field('bottom_left_text', 'KKS TECHNOLOGIES — ABIDJAN') }}
            </span>

            <a
                :href="siteConfig.contact.whatsappHref"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-2 text-[14.5px] font-normal text-[#1e293b] transition-colors hover:text-[#364885]"
            >
                <span class="relative flex size-2.5 items-center justify-center">
                    <span
                        class="absolute inline-flex size-full animate-ping rounded-full bg-emerald-400 opacity-65"
                    />
                    <span
                        class="relative inline-flex size-2 rounded-full bg-emerald-500"
                    />
                </span>
                <span>{{
                    field('bottom_right_text', 'Disponible sur WhatsApp')
                }}</span>
            </a>
        </div>
    </section>
</template>

<style scoped>
@keyframes kks-marquee-left {
    0% {
        transform: translate3d(0, 0, 0);
    }
    100% {
        transform: translate3d(-50%, 0, 0);
    }
}

@keyframes kks-marquee-right {
    0% {
        transform: translate3d(-50%, 0, 0);
    }
    100% {
        transform: translate3d(0, 0, 0);
    }
}

.animate-kks-marquee-left {
    animation: kks-marquee-left 62s linear infinite;
}

.animate-kks-marquee-right {
    animation: kks-marquee-right 68s linear infinite;
}
</style>
