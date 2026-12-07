<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { onMounted, onUnmounted, ref, watch } from 'vue';
import { usePageReveal } from '@/Core/composables/usePageReveal';

const props = withDefaults(
    defineProps<{
        duration?: number;
    }>(),
    {
        duration: 2400,
    },
);

const page = usePage();
const { startSplash, triggerPageReveal } = usePageReveal();

const isVisible = ref(true);
const isLeaving = ref(false);
const isSplashEntered = ref(false);
const progress = ref(0);

let rafId: number | null = null;
let finishTimeout: ReturnType<typeof setTimeout> | null = null;

function runCounterAnimation() {
    if (rafId !== null) {
        cancelAnimationFrame(rafId);
    }
    if (finishTimeout !== null) {
        clearTimeout(finishTimeout);
    }

    startSplash();
    isVisible.value = true;
    isLeaving.value = false;
    isSplashEntered.value = false;
    progress.value = 0;

    requestAnimationFrame(() => {
        isSplashEntered.value = true;
    });

    const startTime = performance.now();
    const totalDuration = props.duration;

    const step = (now: number) => {
        const elapsed = now - startTime;
        const rawT = Math.min(elapsed / totalDuration, 1);
        // Smooth easeInOutCubic curve for a slower, more deliberate count from 0 to 100
        const eased =
            rawT < 0.5
                ? 4 * rawT * rawT * rawT
                : 1 - Math.pow(-2 * rawT + 2, 3) / 2;
        progress.value = Math.round(eased * 100);

        if (rawT < 1) {
            rafId = requestAnimationFrame(step);
        } else {
            progress.value = 100;
            finishTimeout = setTimeout(() => {
                isLeaving.value = true;
                // Trigger the slow bottom-to-top page & component animations as the curtain begins to lift
                setTimeout(() => {
                    triggerPageReveal();
                }, 220);

                finishTimeout = setTimeout(() => {
                    isVisible.value = false;
                }, 1100);
            }, 260);
        }
    };

    rafId = requestAnimationFrame(step);
}

function handleTriggerSplash() {
    runCounterAnimation();
}

onMounted(() => {
    runCounterAnimation();
    window.addEventListener('kks:trigger-splash', handleTriggerSplash);
});

watch(
    () => page.url.split(/[?#]/)[0],
    (newPath, oldPath) => {
        if ((newPath === '/' || newPath === '') && oldPath && oldPath !== '/') {
            runCounterAnimation();
        }
    },
);

onUnmounted(() => {
    if (rafId !== null) {
        cancelAnimationFrame(rafId);
    }
    if (finishTimeout !== null) {
        clearTimeout(finishTimeout);
    }
    window.removeEventListener('kks:trigger-splash', handleTriggerSplash);
});
</script>

<template>
    <Transition
        leave-active-class="transition-all duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
        leave-from-class="translate-y-0 opacity-100"
        leave-to-class="-translate-y-full opacity-95"
    >
        <div
            v-if="isVisible"
            class="fixed inset-0 z-[100] flex flex-col justify-between overflow-hidden bg-white px-7 py-8 select-none sm:px-12 sm:py-10 lg:px-14 lg:py-12"
            :class="isLeaving ? 'pointer-events-none' : ''"
        >
            <!-- Top-Left Giant Animated Counter (0 -> 100) -->
            <div
                class="relative z-10 flex items-start justify-between transition-all duration-1000 ease-[cubic-bezier(0.16,1,0.3,1)]"
                :class="
                    isSplashEntered
                        ? 'translate-y-0 opacity-100'
                        : 'translate-y-10 opacity-0'
                "
            >
                <div
                    class="text-[99px] leading-[0.88] font-normal tracking-[-0.045em] text-[#131b2e] tabular-nums sm:text-[138px] lg:text-[160px]"
                >
                    {{ progress }}
                </div>
            </div>

            <!-- Center Tilted Smartphone Mockup + Subtle Dot-Particle X Aura -->
            <div
                class="relative z-10 my-auto flex items-center justify-center transition-all delay-150 duration-1000 ease-[cubic-bezier(0.16,1,0.3,1)]"
                :class="
                    isSplashEntered
                        ? 'translate-y-0 scale-100 opacity-100'
                        : 'translate-y-14 scale-95 opacity-0'
                "
            >
                <!-- Subtle dotted X-shaped particle aura behind the phone -->
                <div
                    class="pointer-events-none absolute size-[340px] bg-[radial-gradient(#364885_1.25px,transparent_1.25px)] [mask-image:radial-gradient(ellipse_at_center,black_30%,transparent_72%)] [background-size:12px_12px] opacity-20 sm:size-[440px]"
                />

                <!-- Tilted 3D Smartphone Frame -->
                <div
                    class="relative h-[270px] w-[136px] rounded-[26px] border-[3.5px] border-[#0f172a] bg-gradient-to-b from-[#1c284d] via-[#151f3d] to-[#0e152b] p-3 text-white shadow-[0_32px_60px_-12px_rgba(15,23,42,0.42)] transition-transform duration-700 ease-out sm:h-[300px] sm:w-[152px]"
                    :style="{
                        transform: `rotate(${12 - progress * 0.025}deg) translateY(${Math.sin(progress * 0.05) * -5}px)`,
                    }"
                >
                    <!-- Top status bar + speaker notch -->
                    <div class="mb-4 flex items-center justify-between px-1">
                        <span class="text-[7px] font-medium text-slate-300/80">
                            9:41
                        </span>
                        <span
                            class="h-1 w-6 rounded-full bg-[#090d1a]/80"
                        />
                    </div>

                    <!-- App Icon inside Phone (Dark square with faicon_KKS.png) -->
                    <div
                        class="mb-5 inline-flex size-7 items-center justify-center rounded-lg border border-white/10 bg-[#0b1020] p-1 shadow-sm"
                    >
                        <img
                            src="/images/faicon_KKS.png"
                            alt="KKS"
                            draggable="false"
                            class="h-4 w-auto object-contain brightness-0 invert"
                        />
                    </div>

                    <!-- Greeting inside Phone -->
                    <div class="mb-4 px-0.5">
                        <p
                            class="text-[6px] font-semibold tracking-[0.18em] text-slate-400 uppercase"
                        >
                            ESPACE CLIENT KKS
                        </p>
                        <p
                            class="mt-0.5 text-[15.5px] font-medium tracking-tight text-white"
                        >
                            Bonjour, Awa.
                        </p>
                    </div>

                    <!-- Uptime Card inside Phone -->
                    <div
                        class="rounded-xl border border-white/10 bg-white/8 p-2.5 backdrop-blur-xs"
                    >
                        <p class="text-[6.5px] text-slate-300">Disponibilité</p>
                        <p class="mt-0.5 text-xs font-semibold text-white">
                            99,9%
                        </p>
                        <div
                            class="mt-2 h-1 w-full overflow-hidden rounded-full bg-white/15"
                        >
                            <div
                                class="h-full rounded-full bg-[#5b7cfa] transition-all duration-150"
                                :style="{ width: `${Math.max(15, progress)}%` }"
                            />
                        </div>
                    </div>

                    <!-- Bottom mini cards inside Phone -->
                    <div class="mt-2.5 grid grid-cols-2 gap-2">
                        <div
                            class="h-7 rounded-lg border border-white/5 bg-white/6"
                        />
                        <div
                            class="h-7 rounded-lg border border-white/5 bg-white/6"
                        />
                    </div>
                </div>
            </div>

            <!-- Bottom-Left Tagline ("Votre technologie / Entre de bonnes mains") -->
            <div
                class="relative z-10 transition-all delay-250 duration-1000 ease-[cubic-bezier(0.16,1,0.3,1)]"
                :class="
                    isSplashEntered
                        ? 'translate-y-0 opacity-100'
                        : 'translate-y-10 opacity-0'
                "
            >
                <p
                    class="text-[22.5px] leading-snug font-medium tracking-[-0.02em] text-[#131b2e] sm:text-[25.5px]"
                >
                    Votre technologie
                </p>
                <p
                    class="text-[22.5px] leading-snug font-normal tracking-[-0.02em] text-slate-500 sm:text-[25.5px]"
                >
                    Entre de bonnes mains
                </p>
            </div>
        </div>
    </Transition>
</template>
