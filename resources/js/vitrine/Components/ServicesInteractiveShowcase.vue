<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowUpRight, ChevronDown } from '@lucide/vue';
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';
import { useVitrineContent } from '@/Core/composables/useVitrineContent';

const props = withDefaults(
    defineProps<{
        variant?: 'home' | 'services';
    }>(),
    {
        variant: 'services',
    },
);

const { field, itemsList, lines } = useVitrineContent('interactive-showcase');

function splitTitleLines(
    title: string,
    defaultLines?: [string, string?],
): [string, string?] {
    const trimmed = title.trim();
    if (defaultLines && trimmed === defaultLines.filter(Boolean).join(' ')) {
        return defaultLines;
    }
    const words = trimmed.split(/\s+/);
    if (words.length <= 2) {
        return words.length === 2 ? [words[0], words[1]] : [trimmed];
    }
    const mid = Math.ceil(words.length / 2);
    return [words.slice(0, mid).join(' '), words.slice(mid).join(' ')];
}

function buildPoints(rawPoints: string, fallbackLabels: string[]) {
    return lines(rawPoints, fallbackLabels).map((label, idx) => ({
        num: String(idx + 1).padStart(2, '0'),
        label,
    }));
}

function inferDeviceType(
    imageSrc: string,
): 'laptop' | 'phone-project' | 'phone-monitoring' | 'custom' {
    if (imageSrc.endsWith('service-phone-project.svg')) {
        return 'phone-project';
    }
    if (imageSrc.endsWith('service-phone-monitoring.svg')) {
        return 'phone-monitoring';
    }
    if (imageSrc.endsWith('service-pc-kks.svg')) {
        return 'laptop';
    }
    return 'custom';
}

export interface ServiceShowcaseStep {
    id: string;
    number: string;
    counter: string;
    title: string;
    titleLines: [string, string?];
    description: string;
    idealForTitle: string;
    idealForSubtext: string;
    deviceType: 'laptop' | 'phone-project' | 'phone-monitoring' | 'custom';
    deviceImage: string;
    deviceHomeImage?: string;
    points: {
        num: string;
        label: string;
    }[];
}

const defaultTitleLinesById: Record<string, [string, string?]> = {
    'show-1': ['Développement', 'Web'],
    'show-2': ['Développement', 'Mobile'],
    'show-3': ['Consulting IT'],
    'show-4': ['Maintenance', '& Support'],
};

const fallbackServices = [
    {
        id: 'show-1',
        title: 'Développement Web',
        description:
            'Sites vitrines, plateformes et applications web performantes, rapides et sécurisées, conçues pour convertir et durer.',
        subtitle: 'Entreprises, institutions et nouveaux services',
        meta: 'Périmètre et planning définis après cadrage',
        image: '/images/service-pc-kks.svg',
        points: 'Architecture robuste et évolutive\nInterfaces rapides et accessibles\nSécurité, SEO technique et performance',
    },
    {
        id: 'show-2',
        title: 'Développement Mobile',
        description:
            'Applications iOS et Android fluides, intuitives, pensées pour l’usage quotidien de vos clients.',
        subtitle: 'Services clients, opérations terrain et nouveaux usages',
        meta: 'Première feuille de route après l’atelier initial',
        image: '/images/service-phone-project.svg',
        points: 'Expérience iOS et Android fluide\nDesign centré sur les usages\nDéploiement et suivi sur les stores',
    },
    {
        id: 'show-3',
        title: 'Consulting IT',
        description:
            'Audit, conseil et accompagnement stratégique pour faire les bons choix technologiques et structurer votre transformation digitale.',
        subtitle: 'Directions, porteurs de projet et équipes techniques',
        meta: 'Mission ponctuelle ou accompagnement continu',
        image: '/images/service-pc-kks.svg',
        points: 'Audit technique et recommandations\nFeuille de route pragmatique\nAccompagnement des équipes',
    },
    {
        id: 'show-4',
        title: 'Maintenance & Support',
        description:
            'Surveillance, mises à jour et assistance réactive pour garder vos systèmes disponibles et sécurisés.',
        subtitle: 'Systèmes déjà en production et infrastructures critiques',
        meta: 'Suivi préventif, ponctuel ou continu',
        image: '/images/service-phone-monitoring.svg',
        points: 'Surveillance proactive\nMises à jour de sécurité\nAssistance technique et support réactif',
    },
];

const steps = computed<ServiceShowcaseStep[]>(() => {
    const source =
        itemsList.value.length > 0 ? itemsList.value : fallbackServices;
    const totalPadded = String(source.length).padStart(2, '0');

    return source.map((item, idx) => {
        const number = String(idx + 1).padStart(2, '0');
        const title = item.title?.trim() || `Service ${number}`;
        const image = item.image?.trim() || '/images/service-pc-kks.svg';
        const deviceType = inferDeviceType(image);

        return {
            id: item.id || `service-${number}`,
            number,
            counter: `${number} / ${totalPadded}`,
            title,
            titleLines: splitTitleLines(title, defaultTitleLinesById[item.id]),
            description: item.description?.trim() ?? '',
            idealForTitle: item.subtitle?.trim() ?? '',
            idealForSubtext: item.meta?.trim() ?? '',
            deviceType,
            deviceImage: image,
            deviceHomeImage:
                image === '/images/service-phone-monitoring.svg'
                    ? '/images/service-phone-project.svg'
                    : undefined,
            points: buildPoints(item.points ?? '', []),
        };
    });
});

const sectionHeightCss = computed(
    () => `${Math.max(1, steps.value.length) * 210}vh`,
);

const sectionRef = ref<HTMLElement | null>(null);
const activeIndex = ref(0);
const scrollDirection = ref<'down' | 'up'>('down');
const stepProgress = ref(0);

let isStepLocked = false;
let wheelAccumulator = 0;
let lockTimer: ReturnType<typeof setTimeout> | null = null;
let wheelResetTimer: ReturnType<typeof setTimeout> | null = null;
const STEP_LOCK_DURATION_MS = 1350;
const WHEEL_THRESHOLD = 260;
const MAX_WHEEL_DELTA_PER_EVENT = 65;

const currentStep = computed(
    () => steps.value[activeIndex.value] ?? steps.value[0],
);

watch(
    () => steps.value.length,
    (len) => {
        if (activeIndex.value >= len) {
            activeIndex.value = Math.max(0, len - 1);
        }
    },
);

const currentDeviceImageSrc = computed(() => {
    const step = currentStep.value;
    if (props.variant === 'home' && step.deviceHomeImage) {
        return step.deviceHomeImage;
    }
    return step.deviceImage;
});

function scrollToStepPosition(index: number) {
    if (!sectionRef.value || window.innerWidth < 768) {
        return;
    }
    const rect = sectionRef.value.getBoundingClientRect();
    const sectionTop = window.scrollY + rect.top;
    const scrollableDistance = rect.height - window.innerHeight;
    if (scrollableDistance > 0) {
        const targetScroll =
            sectionTop +
            ((index + 0.5) / steps.value.length) * scrollableDistance;
        window.scrollTo({
            top: targetScroll,
            behavior: 'smooth',
        });
    }
}

function triggerStepTransition(nextIndex: number) {
    if (nextIndex === activeIndex.value) {
        return;
    }
    isStepLocked = true;
    wheelAccumulator = 0;
    if (wheelResetTimer) {
        clearTimeout(wheelResetTimer);
        wheelResetTimer = null;
    }
    scrollDirection.value = nextIndex > activeIndex.value ? 'down' : 'up';
    activeIndex.value = nextIndex;
    stepProgress.value = 0;

    scrollToStepPosition(nextIndex);

    if (lockTimer) {
        clearTimeout(lockTimer);
    }
    lockTimer = setTimeout(() => {
        isStepLocked = false;
        wheelAccumulator = 0;
    }, STEP_LOCK_DURATION_MS);
}

function handleWheel(event: WheelEvent) {
    if (!sectionRef.value || window.innerWidth < 768) {
        return;
    }

    const rect = sectionRef.value.getBoundingClientRect();
    const isPinnedInZone =
        rect.top <= 16 && rect.bottom >= window.innerHeight - 16;

    if (!isPinnedInZone) {
        wheelAccumulator = 0;
        return;
    }

    const delta = event.deltaY;
    const goingDown = delta > 0;
    const goingUp = delta < 0;

    // When on 01/04 and scrolling up, or on 04/04 and scrolling down (after unlock), allow natural exit
    if (goingUp && activeIndex.value === 0 && !isStepLocked) {
        return;
    }
    if (
        goingDown &&
        activeIndex.value === steps.value.length - 1 &&
        !isStepLocked
    ) {
        return;
    }

    // Intercept fast wheel scrolling so we progress slowly and never skip a step
    event.preventDefault();

    if (isStepLocked) {
        return;
    }

    // Reset accumulator immediately when reversing scroll direction
    if (
        (wheelAccumulator > 0 && delta < 0) ||
        (wheelAccumulator < 0 && delta > 0)
    ) {
        wheelAccumulator = 0;
    }

    // Clamp single-event delta so fast mouse flicks still feel slow and controlled
    const clampedDelta =
        Math.sign(delta) * Math.min(Math.abs(delta), MAX_WHEEL_DELTA_PER_EVENT);
    wheelAccumulator += clampedDelta;

    // Reflect gradual scroll progress along the vertical timeline while scrolling
    if (wheelAccumulator > 0 && activeIndex.value < steps.value.length - 1) {
        stepProgress.value = Math.min(0.92, wheelAccumulator / WHEEL_THRESHOLD);
    } else if (wheelAccumulator < 0 && activeIndex.value > 0) {
        stepProgress.value = Math.max(-0.92, wheelAccumulator / WHEEL_THRESHOLD);
    }

    if (wheelResetTimer) {
        clearTimeout(wheelResetTimer);
    }
    wheelResetTimer = setTimeout(() => {
        wheelAccumulator = 0;
        stepProgress.value = 0;
    }, 550);

    if (Math.abs(wheelAccumulator) >= WHEEL_THRESHOLD) {
        const targetIndex =
            wheelAccumulator > 0
                ? Math.min(steps.value.length - 1, activeIndex.value + 1)
                : Math.max(0, activeIndex.value - 1);

        wheelAccumulator = 0;
        triggerStepTransition(targetIndex);
    }
}

function handleKeydown(event: KeyboardEvent) {
    if (!sectionRef.value || window.innerWidth < 768) {
        return;
    }
    const rect = sectionRef.value.getBoundingClientRect();
    const isPinnedInZone =
        rect.top <= 16 && rect.bottom >= window.innerHeight - 16;

    if (!isPinnedInZone) {
        return;
    }

    if (event.key === 'ArrowDown' || event.key === 'PageDown') {
        if (activeIndex.value < steps.value.length - 1) {
            event.preventDefault();
            if (!isStepLocked) {
                triggerStepTransition(activeIndex.value + 1);
            }
        }
    } else if (event.key === 'ArrowUp' || event.key === 'PageUp') {
        if (activeIndex.value > 0) {
            event.preventDefault();
            if (!isStepLocked) {
                triggerStepTransition(activeIndex.value - 1);
            }
        }
    }
}

function handleScroll() {
    if (!sectionRef.value) {
        return;
    }
    const rect = sectionRef.value.getBoundingClientRect();
    const scrollableDistance = rect.height - window.innerHeight;
    if (scrollableDistance <= 0) {
        return;
    }

    const scrolled = Math.min(
        Math.max(-rect.top, 0),
        scrollableDistance,
    );
    const ratio = scrolled / scrollableDistance;
    const rawStep = ratio * steps.value.length * 0.9999;
    const computedIndex = Math.min(
        steps.value.length - 1,
        Math.max(0, Math.floor(rawStep)),
    );

    if (isStepLocked) {
        return;
    }

    stepProgress.value = rawStep - activeIndex.value;

    // Clamp to at most 1 step increment at a time even when dragging scrollbar rapidly
    if (computedIndex !== activeIndex.value) {
        const clampedNext =
            computedIndex > activeIndex.value
                ? activeIndex.value + 1
                : activeIndex.value - 1;

        triggerStepTransition(clampedNext);
    }
}

function selectStep(index: number) {
    if (index === activeIndex.value) {
        return;
    }
    triggerStepTransition(index);
}

function advanceOrScrollNext() {
    if (activeIndex.value < steps.value.length - 1) {
        selectStep(activeIndex.value + 1);
        return;
    }
    if (sectionRef.value) {
        const rect = sectionRef.value.getBoundingClientRect();
        const sectionBottom = window.scrollY + rect.bottom;
        window.scrollTo({
            top: sectionBottom,
            behavior: 'smooth',
        });
    }
}

onMounted(() => {
    handleScroll();
    window.addEventListener('scroll', handleScroll, { passive: true });
    window.addEventListener('resize', handleScroll, { passive: true });
    window.addEventListener('wheel', handleWheel, { passive: false });
    window.addEventListener('keydown', handleKeydown);
});

onUnmounted(() => {
    if (lockTimer) {
        clearTimeout(lockTimer);
    }
    if (wheelResetTimer) {
        clearTimeout(wheelResetTimer);
    }
    window.removeEventListener('scroll', handleScroll);
    window.removeEventListener('resize', handleScroll);
    window.removeEventListener('wheel', handleWheel);
    window.removeEventListener('keydown', handleKeydown);
});
</script>

<template>
    <section
        id="expertises-services"
        ref="sectionRef"
        class="kks-services-stage relative bg-[#edf1f8]"
        :style="{ '--showcase-height': sectionHeightCss }"
    >
        <!-- Sticky Full-Viewport Stage -->
        <div
            class="relative flex min-h-screen w-full items-center overflow-hidden py-16 md:sticky md:top-0 md:h-screen md:py-0"
        >
            <!-- Soft atmospheric background lighting -->
            <div
                class="pointer-events-none absolute inset-0 bg-gradient-to-b from-[#edf1f8] via-[#eef2f9] to-[#ebf0f8]"
            />

            <div
                class="relative z-10 mx-auto w-full max-w-[1400px] px-6 sm:px-10 lg:px-14"
            >
                <!-- Mobile Horizontal Step Selector Pills -->
                <div
                    class="mb-10 flex flex-wrap items-center gap-2 md:hidden"
                    role="tablist"
                    aria-label="Sélectionner un service"
                >
                    <button
                        v-for="(step, idx) in steps"
                        :key="step.number"
                        type="button"
                        role="tab"
                        :aria-selected="activeIndex === idx"
                        class="rounded-full px-4 py-2 text-xs font-medium transition-all"
                        :class="
                            activeIndex === idx
                                ? 'bg-[#364885] text-white shadow-sm'
                                : 'bg-white/80 text-slate-600 hover:bg-white'
                        "
                        @click="selectStep(idx)"
                    >
                        {{ step.number }} · {{ step.titleLines.join(' ') }}
                    </button>
                </div>

                <!-- Main 3-Zone Grid: Left Device Mockup | Center 4-Dot Stepper | Right Service Content -->
                <div
                    class="grid items-center gap-8 md:grid-cols-[1fr_44px_1.05fr] lg:grid-cols-[1.12fr_56px_1.05fr] xl:gap-12"
                >
                    <!-- LEFT COLUMN: Animated Device Mockups (Laptop or Smartphone) -->
                    <div
                        class="relative flex min-h-[440px] items-center justify-center sm:min-h-[540px]"
                    >
                        <!-- Radial Dot-Matrix Aura behind the device -->
                        <div
                            class="pointer-events-none absolute inset-0 m-auto size-[380px] bg-[radial-gradient(#283669_1.25px,transparent_1.25px)] [mask-image:radial-gradient(ellipse_at_center,black_35%,transparent_74%)] [background-size:14px_14px] opacity-[0.18] sm:size-[530px]"
                        />

                        <Transition
                            mode="out-in"
                            enter-active-class="transition-all duration-[900ms] ease-[cubic-bezier(0.16,1,0.3,1)]"
                            :enter-from-class="
                                scrollDirection === 'down'
                                    ? 'translate-y-12 scale-[0.94] opacity-0'
                                    : '-translate-y-12 scale-[0.94] opacity-0'
                            "
                            enter-to-class="translate-y-0 scale-100 opacity-100"
                            leave-active-class="transition-all duration-[450ms] ease-[cubic-bezier(0.4,0,0.2,1)]"
                            leave-from-class="translate-y-0 scale-100 opacity-100"
                            :leave-to-class="
                                scrollDirection === 'down'
                                    ? '-translate-y-10 scale-[0.96] opacity-0'
                                    : 'translate-y-10 scale-[0.96] opacity-0'
                            "
                        >
                            <!-- DEVICE IMAGE FROM /public/images/ (PC for 01 & 03, Smartphone for 02 & 04) -->
                            <div
                                :key="`device-${currentStep.number}`"
                                class="relative flex w-full items-center justify-center"
                            >
                                <img
                                    :src="currentDeviceImageSrc"
                                    :alt="`Illustration ${currentStep.title}`"
                                    draggable="false"
                                    class="h-auto select-none"
                                    :class="
                                        currentStep.deviceType === 'laptop'
                                            ? 'w-full max-w-[660px]'
                                            : currentStep.deviceType ===
                                                'custom'
                                              ? 'max-h-[460px] w-full max-w-[600px] rounded-[24px] object-contain shadow-[0_24px_55px_-16px_rgba(19,27,46,0.18)]'
                                              : 'w-[295px] sm:w-[345px]'
                                    "
                                />
                            </div>
                        </Transition>
                    </div>

                    <!-- CENTER COLUMN: Vertical 4-Dot Timeline Indicator (Tablet & Desktop) -->
                    <div
                        class="hidden flex-col items-center justify-center md:flex"
                        role="tablist"
                        aria-label="Progression des services"
                    >
                        <div class="relative flex flex-col items-center gap-7">
                            <!-- Vertical connecting line background -->
                            <div
                                class="pointer-events-none absolute inset-y-3 left-1/2 w-[1.5px] -translate-x-1/2 bg-slate-300/75"
                            />
                            <!-- Active vertical progress fill -->
                            <div
                                class="pointer-events-none absolute top-3 left-1/2 w-[1.5px] -translate-x-1/2 bg-[#4156a6] transition-all duration-500 ease-out"
                                :style="{
                                    height: `calc((100% - 24px) * ${Math.max(0, Math.min(1, (activeIndex + stepProgress) / Math.max(1, steps.length - 1)))})`,
                                }"
                            />

                            <button
                                v-for="(step, idx) in steps"
                                :key="step.number"
                                type="button"
                                role="tab"
                                :aria-selected="activeIndex === idx"
                                :aria-label="`Service ${step.counter} : ${step.titleLines.join(' ')}`"
                                class="group relative z-10 flex size-6 items-center justify-center focus:outline-none"
                                @click="selectStep(idx)"
                            >
                                <span
                                    class="rounded-full transition-all duration-300"
                                    :class="
                                        activeIndex === idx
                                            ? 'size-3.5 bg-[#4156a6] ring-4 ring-[#4156a6]/18'
                                            : idx < activeIndex
                                              ? 'size-3 bg-[#4156a6] group-hover:scale-110'
                                              : 'size-2.5 bg-[#bdcae3] group-hover:bg-[#4156a6]/65'
                                    "
                                />
                            </button>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN: Service Details (Counter, Title, Description, Actions or IDÉAL POUR + 01-03 Deliverables) -->
                    <div
                        class="relative pb-14 md:pb-0"
                        :class="
                            props.variant === 'home'
                                ? 'pt-2 md:pt-4'
                                : 'pt-4 md:pt-10 lg:pt-12'
                        "
                    >
                        <Transition
                            mode="out-in"
                            enter-active-class="transition-all duration-[850ms] ease-[cubic-bezier(0.16,1,0.3,1)]"
                            :enter-from-class="
                                scrollDirection === 'down'
                                    ? 'translate-y-10 opacity-0'
                                    : '-translate-y-10 opacity-0'
                            "
                            enter-to-class="translate-y-0 opacity-100"
                            leave-active-class="transition-all duration-[400ms] ease-[cubic-bezier(0.4,0,0.2,1)]"
                            leave-from-class="translate-y-0 opacity-100"
                            :leave-to-class="
                                scrollDirection === 'down'
                                    ? '-translate-y-8 opacity-0'
                                    : 'translate-y-8 opacity-0'
                            "
                        >
                            <div :key="currentStep.number">
                                <!-- Step Counter (01 / 04) -->
                                <p
                                    class="text-[15.5px] font-medium tracking-[0.18em] text-[#364885] uppercase sm:text-[16.5px]"
                                >
                                    {{ currentStep.counter }}
                                </p>

                                <!-- Service Title: Single-line on Home variant, Multi-line on Services variant -->
                                <h2
                                    v-if="props.variant === 'home'"
                                    class="mt-6 text-[44px] leading-[1.05] font-normal tracking-[-0.035em] text-[#131b2e] sm:text-[57px] xl:text-[67px]"
                                >
                                    {{ currentStep.title }}
                                </h2>
                                <h2
                                    v-else
                                    class="mt-5 text-[45px] leading-[1.03] font-normal tracking-[-0.035em] text-[#131b2e] sm:text-[60px] xl:text-[67px]"
                                >
                                    <span class="block">
                                        {{ currentStep.titleLines[0] }}
                                    </span>
                                    <span
                                        v-if="currentStep.titleLines[1]"
                                        class="block"
                                    >
                                        {{ currentStep.titleLines[1] }}
                                    </span>
                                </h2>

                                <!-- Service Description -->
                                <p
                                    class="mt-8 max-w-[590px] text-[20.5px] leading-[1.62] font-normal text-[#4a5568] sm:text-[22px]"
                                >
                                    {{ currentStep.description }}
                                </p>

                                <!-- HOME VARIANT: 2 Square Rounded White Buttons (↗ and ⌄) matching screenshot -->
                                <div
                                    v-if="props.variant === 'home'"
                                    class="mt-9 flex items-center gap-3"
                                >
                                    <Link
                                        href="/services"
                                        aria-label="Découvrir ce service en détail"
                                        class="inline-flex size-12 items-center justify-center rounded-2xl border border-white/90 bg-white/95 text-[#131b2e] shadow-[0_10px_25px_-8px_rgba(19,27,46,0.1)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-white hover:text-[#364885] hover:shadow-md"
                                    >
                                        <ArrowUpRight class="size-4 stroke-[1.75]" />
                                    </Link>

                                    <button
                                        type="button"
                                        aria-label="Service suivant"
                                        class="inline-flex size-12 items-center justify-center rounded-2xl border border-white/90 bg-white/95 text-[#131b2e] shadow-[0_10px_25px_-8px_rgba(19,27,46,0.1)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-white hover:text-[#364885] hover:shadow-md"
                                        @click="advanceOrScrollNext"
                                    >
                                        <ChevronDown class="size-4 stroke-[1.75]" />
                                    </button>
                                </div>

                                <!-- SERVICES VARIANT: "IDÉAL POUR" Highlight Box + Numbered Points (01, 02, 03) -->
                                <template v-else>
                                    <div
                                        class="mt-9 rounded-r-xl border-l-[3px] border-[#364885] bg-[#e5ecf8]/85 px-6 py-4.5"
                                    >
                                        <p
                                            class="text-[13.5px] font-semibold tracking-[0.2em] text-[#364885] uppercase sm:text-[14px]"
                                        >
                                            {{ field('ideal_for_label', 'IDÉAL POUR') }}
                                        </p>
                                        <p
                                            class="mt-2 text-[20px] font-medium text-[#131b2e] sm:text-[21px]"
                                        >
                                            {{ currentStep.idealForTitle }}
                                        </p>
                                        <p
                                            class="mt-1 text-[16px] text-slate-500 sm:text-[16.5px]"
                                        >
                                            {{ currentStep.idealForSubtext }}
                                        </p>
                                    </div>

                                    <ul
                                        class="mt-8 divide-y divide-slate-200/90 border-t border-b border-slate-200/90"
                                    >
                                        <li
                                            v-for="point in currentStep.points"
                                            :key="point.num"
                                            class="flex items-center gap-5 py-4 text-[18.5px] text-[#4a5568] sm:text-[20.5px]"
                                        >
                                            <span
                                                class="text-[15.5px] font-medium tracking-[0.12em] text-[#364885] sm:text-[16px]"
                                            >
                                                {{ point.num }}
                                            </span>
                                            <span>{{ point.label }}</span>
                                        </li>
                                    </ul>
                                </template>
                            </div>
                        </Transition>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
@media (min-width: 768px) {
    .kks-services-stage {
        height: var(--showcase-height, 840vh);
    }
}
</style>


