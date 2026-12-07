<script setup lang="ts">
import { ArrowRight } from '@lucide/vue';
import {
    computed,
    nextTick,
    onMounted,
    onUnmounted,
    reactive,
    ref,
    watch,
} from 'vue';
import { useVitrineContent } from '@/Core/composables/useVitrineContent';

const { field, itemsList } = useVitrineContent('portfolio');

export type ProjectCategoryFilter = 'tous' | 'web' | 'mobile';

export type ProjectVisualType =
    | 'plateau-apps'
    | 'car225'
    | 'plateau-park'
    | 'gemma'
    | 'amour-du-prochain'
    | 'nexora'
    | 'monolith';

export interface RealisationCaseStudy {
    id: string;
    num: string;
    filterCategory: 'web' | 'mobile';
    categoryBadge: string;
    title: string;
    challenge: string;
    result: string;
    customImage?: string;
    visualType: ProjectVisualType;
}

const builtinVisualIds = new Set<ProjectVisualType>([
    'plateau-apps',
    'car225',
    'plateau-park',
    'gemma',
    'amour-du-prochain',
    'nexora',
]);

const fallbackPortfolioItems = [
    {
        id: 'plateau-apps',
        subtitle: 'WEB · SERVICES PUBLICS',
        title: 'Plateau Apps',
        description:
            'Centraliser les services municipaux et simplifier les démarches des citoyens du Plateau.',
        meta: 'Un portail citoyen unifié, accessible 24h/24 sur web et mobile.',
        image: '',
    },
    {
        id: 'car225',
        subtitle: 'MOBILE · TRANSPORT',
        title: 'CAR225',
        description:
            'Simplifier la recherche de trajets et la réservation en ligne de billets de car.',
        meta: 'Réservation rapide partout en Côte d’Ivoire avec billets numériques instantanés.',
        image: '',
    },
    {
        id: 'plateau-park',
        subtitle: 'MOBILE · MOBILITÉ',
        title: 'Plateau Park',
        description:
            'Lutter contre le stationnement anarchique et guider les conducteurs vers les parkings disponibles.',
        meta: 'Fluidification de la circulation et réservation de places en temps réel.',
        image: '',
    },
    {
        id: 'gemma',
        subtitle: 'WEB · SANTÉ',
        title: 'GEMMA',
        description:
            'Faciliter l’accès aux professionnels de santé grâce à la télémédecine et à la téléconsultation.',
        meta: 'Prise de rendez-vous et suivi médical sécurisé à distance pour les patients.',
        image: '',
    },
    {
        id: 'amour-du-prochain',
        subtitle: 'WEB · SOLIDARITÉ',
        title: 'Amour du Prochain',
        description:
            'Accompagner et soutenir les personnes en situation de handicap grâce à une plateforme solidaire.',
        meta: 'Mobilisation facilitée des donateurs, bénévoles et partenaires autour des actions terrain.',
        image: '',
    },
    {
        id: 'nexora',
        subtitle: 'WEB · SOLUTIONS DIGITALES',
        title: 'NEXORA',
        description:
            'Présenter clairement l’expertise et les solutions digitales de l’entreprise sur une plateforme moderne.',
        meta: 'Une vitrine digitale claire et performante qui valorise le savoir-faire de l’entreprise.',
        image: '',
    },
];

function inferFilterCategory(id: string, subtitle: string): 'web' | 'mobile' {
    if (/\bmobile\b/i.test(subtitle)) {
        return 'mobile';
    }
    if (/\bweb\b/i.test(subtitle)) {
        return 'web';
    }
    if (id === 'car225' || id === 'plateau-park') {
        return 'mobile';
    }
    return 'web';
}

function inferVisualType(id: string): ProjectVisualType {
    if (builtinVisualIds.has(id as ProjectVisualType)) {
        return id as ProjectVisualType;
    }
    return 'monolith';
}

const projects = computed<RealisationCaseStudy[]>(() => {
    const source =
        itemsList.value.length > 0 ? itemsList.value : fallbackPortfolioItems;

    return source.map((item, idx) => {
        const num = String(idx + 1).padStart(2, '0');
        const id = item.id || `project-${num}`;
        const categoryBadge = item.subtitle?.trim() || 'WEB · PROJET';

        return {
            id,
            num,
            filterCategory: inferFilterCategory(id, categoryBadge),
            categoryBadge,
            title: item.title?.trim() || `Projet ${num}`,
            challenge: item.description?.trim() ?? '',
            result: item.meta?.trim() ?? '',
            customImage: item.image?.trim() || '',
            visualType: inferVisualType(id),
        };
    });
});

const filters: { id: ProjectCategoryFilter; label: string }[] = [
    { id: 'tous', label: 'Tous' },
    { id: 'web', label: 'Web' },
    { id: 'mobile', label: 'Mobile' },
];

const activeFilter = ref<ProjectCategoryFilter>('tous');
const activeIndex = ref(0);

const sectionRef = ref<HTMLElement | null>(null);
const trackRef = ref<HTMLElement | null>(null);
const cardRefs = ref<(HTMLElement | null)[]>([]);

// Drag-to-scroll state (allows mouse drag left-to-right and right-to-left)
const isDragging = ref(false);
let dragStartX = 0;
let dragStartScrollLeft = 0;

// Custom "Glisser" cursor state visible only over the horizontal scroll track
const cursorBadge = reactive({
    visible: false,
    x: 0,
    y: 0,
});

// Wheel-to-horizontal scroll lock state
let isStepLocked = false;
let wheelAccumulator = 0;
let lockTimer: ReturnType<typeof setTimeout> | null = null;
const STEP_LOCK_DURATION_MS = 620;
const WHEEL_THRESHOLD = 42;

const filteredProjects = computed(() => {
    if (activeFilter.value === 'tous') {
        return projects.value;
    }
    return projects.value.filter(
        (project) => project.filterCategory === activeFilter.value,
    );
});

const formattedCount = computed(() => {
    const count = filteredProjects.value.length;
    const padded = count < 10 ? `0${count}` : `${count}`;
    return `${padded} PROJET${count > 1 ? 'S' : ''}`;
});

function setCardRef(el: unknown, idx: number) {
    cardRefs.value[idx] = el as HTMLElement | null;
}

function scrollToCard(index: number, behavior: ScrollBehavior = 'smooth') {
    const container = trackRef.value;
    const card = cardRefs.value[index];
    if (!container || !card) {
        return;
    }

    const total = filteredProjects.value.length;
    let targetLeft = 0;

    if (index === 0) {
        targetLeft = 0;
    } else if (index === total - 1) {
        targetLeft = container.scrollWidth - container.clientWidth;
    } else {
        targetLeft =
            card.offsetLeft - (container.clientWidth - card.offsetWidth) / 2;
    }

    container.scrollTo({
        left: Math.max(0, targetLeft),
        behavior,
    });
}

function triggerCardStep(nextIndex: number) {
    const maxIndex = filteredProjects.value.length - 1;
    const clamped = Math.max(0, Math.min(maxIndex, nextIndex));
    if (clamped === activeIndex.value) {
        return;
    }

    isStepLocked = true;
    wheelAccumulator = 0;
    activeIndex.value = clamped;
    scrollToCard(clamped, 'smooth');

    if (lockTimer) {
        clearTimeout(lockTimer);
    }
    lockTimer = setTimeout(() => {
        isStepLocked = false;
        wheelAccumulator = 0;
    }, STEP_LOCK_DURATION_MS);
}

function selectFilter(filterId: ProjectCategoryFilter) {
    if (activeFilter.value === filterId) {
        return;
    }
    activeFilter.value = filterId;
}

watch(activeFilter, async () => {
    activeIndex.value = 0;
    cardRefs.value = [];
    await nextTick();
    if (trackRef.value) {
        trackRef.value.scrollTo({ left: 0, behavior: 'smooth' });
    }
});

watch(
    () => filteredProjects.value.length,
    (len) => {
        cardRefs.value = cardRefs.value.slice(0, len);
        if (activeIndex.value >= len) {
            activeIndex.value = Math.max(0, len - 1);
        }
    },
);

function handleTrackScroll() {
    const container = trackRef.value;
    if (!container || isStepLocked) {
        return;
    }

    const maxScroll = container.scrollWidth - container.clientWidth;
    if (maxScroll <= 10) {
        activeIndex.value = 0;
        return;
    }

    if (container.scrollLeft <= 24) {
        activeIndex.value = 0;
        return;
    }

    if (container.scrollLeft >= maxScroll - 24) {
        activeIndex.value = filteredProjects.value.length - 1;
        return;
    }

    const containerCenter = container.scrollLeft + container.clientWidth / 2;
    let closestIdx = 0;
    let minDistance = Number.POSITIVE_INFINITY;

    cardRefs.value.forEach((card, idx) => {
        if (!card) {
            return;
        }
        const cardCenter = card.offsetLeft + card.offsetWidth / 2;
        const dist = Math.abs(containerCenter - cardCenter);
        if (dist < minDistance) {
            minDistance = dist;
            closestIdx = idx;
        }
    });

    activeIndex.value = closestIdx;
}

function handlePointerDown(event: MouseEvent) {
    if (!trackRef.value) {
        return;
    }
    isDragging.value = true;
    dragStartX = event.pageX - trackRef.value.offsetLeft;
    dragStartScrollLeft = trackRef.value.scrollLeft;
}

function handlePointerMove(event: MouseEvent) {
    cursorBadge.x = event.clientX;
    cursorBadge.y = event.clientY;
    cursorBadge.visible = true;
    document.body.classList.add('kks-hide-cursor');

    if (!isDragging.value || !trackRef.value) {
        return;
    }
    event.preventDefault();
    const x = event.pageX - trackRef.value.offsetLeft;
    const walk = (x - dragStartX) * 1.25;
    trackRef.value.scrollLeft = dragStartScrollLeft - walk;
}

function handleTrackMouseEnter(event: MouseEvent) {
    cursorBadge.x = event.clientX;
    cursorBadge.y = event.clientY;
    cursorBadge.visible = true;
    document.body.classList.add('kks-hide-cursor');
}

function handleTrackMouseLeave() {
    cursorBadge.visible = false;
    document.body.classList.remove('kks-hide-cursor');
    stopDragging();
}

function stopDragging() {
    if (!isDragging.value) {
        return;
    }
    isDragging.value = false;
    // Snap cleanly to the nearest active card after releasing mouse drag
    scrollToCard(activeIndex.value, 'smooth');
}

function stepForwardOrLoop() {
    if (activeIndex.value < filteredProjects.value.length - 1) {
        triggerCardStep(activeIndex.value + 1);
    } else {
        triggerCardStep(0);
    }
}

function handleWheel(event: WheelEvent) {
    if (!sectionRef.value || !trackRef.value || window.innerWidth < 768) {
        return;
    }

    const rect = sectionRef.value.getBoundingClientRect();
    // Activate horizontal wheel conversion when the section fills the viewport
    const isInHorizontalZone =
        rect.top <= 90 && rect.bottom >= window.innerHeight - 90;

    if (!isInHorizontalZone) {
        wheelAccumulator = 0;
        return;
    }

    // Support both vertical wheel (deltaY) and horizontal trackpad swipe (deltaX)
    const primaryDelta =
        Math.abs(event.deltaX) > Math.abs(event.deltaY)
            ? event.deltaX
            : event.deltaY;

    if (Math.abs(primaryDelta) < 2) {
        return;
    }

    const goingRight = primaryDelta > 0;
    const goingLeft = primaryDelta < 0;
    const lastIndex = filteredProjects.value.length - 1;

    // If the user is driving a native horizontal trackpad swipe (deltaX), let the container scroll naturally left/right
    if (Math.abs(event.deltaX) > Math.abs(event.deltaY)) {
        return;
    }

    // When on the first card (Projet 01) and scrolling UP, allow natural vertical scroll back to Hero (Screen 1)
    if (goingLeft && activeIndex.value === 0 && !isStepLocked) {
        return;
    }

    // When on the last card (Projet 06) and scrolling DOWN, allow natural vertical scroll down to Screen 8 (Marquee CTA)
    if (goingRight && activeIndex.value >= lastIndex && !isStepLocked) {
        return;
    }

    // Otherwise intercept vertical wheel to scroll horizontally from left to right or right to left
    event.preventDefault();

    if (isStepLocked) {
        return;
    }

    wheelAccumulator += primaryDelta;

    if (Math.abs(wheelAccumulator) >= WHEEL_THRESHOLD) {
        const nextIndex =
            wheelAccumulator > 0
                ? Math.min(lastIndex, activeIndex.value + 1)
                : Math.max(0, activeIndex.value - 1);

        wheelAccumulator = 0;
        triggerCardStep(nextIndex);
    }
}

function handleKeydown(event: KeyboardEvent) {
    if (!sectionRef.value) {
        return;
    }
    const rect = sectionRef.value.getBoundingClientRect();
    const isVisible = rect.top < window.innerHeight * 0.6 && rect.bottom > 200;

    if (!isVisible) {
        return;
    }

    if (event.key === 'ArrowRight') {
        if (activeIndex.value < filteredProjects.value.length - 1) {
            event.preventDefault();
            triggerCardStep(activeIndex.value + 1);
        }
    } else if (event.key === 'ArrowLeft') {
        if (activeIndex.value > 0) {
            event.preventDefault();
            triggerCardStep(activeIndex.value - 1);
        }
    }
}

onMounted(() => {
    window.addEventListener('wheel', handleWheel, { passive: false });
    window.addEventListener('keydown', handleKeydown);
    window.addEventListener('mouseup', stopDragging);
});

onUnmounted(() => {
    if (lockTimer) {
        clearTimeout(lockTimer);
    }
    document.body.classList.remove('kks-hide-cursor');
    window.removeEventListener('wheel', handleWheel);
    window.removeEventListener('keydown', handleKeydown);
    window.removeEventListener('mouseup', stopDragging);
});
</script>

<template>
    <section
        id="projets-realisations"
        ref="sectionRef"
        class="relative flex min-h-screen w-full flex-col justify-center overflow-hidden bg-[#edf1f8] pt-8 pb-20 sm:pt-12 sm:pb-24"
    >
        <!-- Subtle Dot-Matrix Texture along Top Bar -->
        <div
            class="pointer-events-none absolute inset-x-0 top-0 h-56 bg-[radial-gradient(#283669_1.1px,transparent_1.1px)] [mask-image:linear-gradient(to_bottom,black_20%,transparent_90%)] [background-size:15px_15px] opacity-[0.1]"
        />

        <!-- TOP FILTER & COUNTER BAR (matches Screens 2 to 7) -->
        <div
            class="relative z-10 mx-auto flex w-full max-w-[1440px] flex-wrap items-center justify-between gap-4 px-6 sm:px-10 lg:px-12"
        >
            <!-- Left: Filter Pills (Tous, Web, Mobile) + "Consulting & support · références sur demande" -->
            <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
                <div
                    class="flex items-center gap-2"
                    role="tablist"
                    aria-label="Filtrer les réalisations par catégorie"
                >
                    <button
                        v-for="filter in filters"
                        :key="filter.id"
                        type="button"
                        role="tab"
                        :aria-selected="activeFilter === filter.id"
                        class="h-[42px] rounded-full px-5 text-[15.5px] font-medium transition-all duration-250"
                        :class="
                            activeFilter === filter.id
                                ? 'bg-[#253263] text-white shadow-[0_8px_20px_-6px_rgba(37,50,99,0.5)]'
                                : 'border border-slate-200/90 bg-white/80 text-[#4a5568] hover:bg-white hover:text-[#131b2e]'
                        "
                        @click="selectFilter(filter.id)"
                    >
                        {{ filter.label }}
                    </button>
                </div>

                <span
                    class="ml-1 text-[15px] font-normal text-[#64748b] sm:ml-3 sm:text-[15.5px]"
                >
                    {{
                        field(
                            'note',
                            'Consulting & support · références sur demande',
                        )
                    }}
                </span>
            </div>

            <!-- Right: "06 PROJETS  GLISSER POUR EXPLORER ->" -->
            <div class="flex items-center gap-4">
                <span
                    class="text-[13.5px] font-semibold tracking-[0.18em] text-[#364885] uppercase"
                >
                    {{ formattedCount }}
                </span>

                <button
                    type="button"
                    class="group inline-flex items-center gap-2 text-[13.5px] font-medium tracking-[0.18em] text-[#5a6578] uppercase transition-colors hover:text-[#131b2e]"
                    @click="stepForwardOrLoop"
                >
                    <span>{{
                        field('explore_label', 'GLISSER POUR EXPLORER')
                    }}</span>
                    <ArrowRight
                        class="size-3.5 transition-transform duration-200 group-hover:translate-x-1"
                    />
                </button>
            </div>
        </div>

        <!-- HORIZONTAL SCROLLING TRACK (Left-to-Right & Right-to-Left with Peek of Previous & Next Cards) -->
        <div class="relative z-10 mt-7 w-full sm:mt-9">
            <!-- Custom "Glisser" Square Cursor replacing the native mouse cursor inside the horizontal scroll zone -->
            <Teleport to="body">
                <div
                    v-if="cursorBadge.visible"
                    class="pointer-events-none fixed top-0 left-0 z-[90] hidden size-[96px] -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-[22px] bg-[#1b2447]/92 text-[17px] font-normal tracking-[-0.01em] text-white shadow-[0_18px_40px_rgba(12,18,36,0.38)] backdrop-blur-md transition-transform duration-75 ease-out md:flex"
                    :class="isDragging ? 'scale-95' : 'scale-100'"
                    :style="{
                        transform: `translate3d(${cursorBadge.x}px, ${cursorBadge.y}px, 0) translate(-50%, -50%)`,
                    }"
                >
                    Glisser
                </div>
            </Teleport>

            <div
                ref="trackRef"
                class="no-scrollbar kks-glisser-zone flex w-full snap-x snap-mandatory items-stretch gap-6 overflow-x-auto scroll-smooth px-6 pb-4 select-none sm:gap-8 sm:px-10 lg:px-[7.5vw]"
                :class="isDragging ? 'snap-none' : ''"
                @scroll.passive="handleTrackScroll"
                @mousedown="handlePointerDown"
                @mousemove="handlePointerMove"
                @mouseup="stopDragging"
                @mouseenter="handleTrackMouseEnter"
                @mouseleave="handleTrackMouseLeave"
            >
                <article
                    v-for="(project, idx) in filteredProjects"
                    :key="project.id"
                    :ref="(el) => setCardRef(el, idx)"
                    class="group relative grid w-[88vw] max-w-[1160px] shrink-0 snap-center overflow-hidden rounded-[34px] border border-white/90 bg-white shadow-[0_24px_65px_-20px_rgba(19,27,46,0.12)] transition-transform duration-500 md:min-h-[680px] md:w-[83vw] md:grid-cols-[1.08fr_1fr] lg:min-h-[740px]"
                    @click="triggerCardStep(idx)"
                >
                    <!-- LEFT PANEL: Dark Spotlight Stage + Project Number + Custom Mockup Visual -->
                    <div
                        class="relative flex min-h-[340px] flex-col justify-between overflow-hidden bg-[#0e1017] p-7 sm:min-h-[420px] sm:p-10 md:min-h-full"
                    >
                        <!-- Soft White-Grey Radial Spotlight Aura in Center (matches Screens 2 to 7) -->
                        <div
                            class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_52%_56%,#e2e8f2_0%,#a5b1c4_34%,#495264_56%,#0f1219_80%)] opacity-95"
                        />

                        <!-- Top-Left Label: "PROJET 01" .. "PROJET 06" -->
                        <div class="relative z-20">
                            <span
                                class="text-[13.5px] font-normal tracking-[0.2em] text-slate-300/80 uppercase"
                            >
                                PROJET {{ project.num }}
                            </span>
                        </div>

                        <!-- CUSTOM UPLOADED IMAGE (overrides default mockup when set in Admin) -->
                        <div
                            v-if="project.customImage"
                            class="relative z-10 my-auto flex h-[310px] w-full items-center justify-center sm:h-[400px]"
                        >
                            <img
                                :src="project.customImage"
                                :alt="project.title"
                                draggable="false"
                                class="max-h-full max-w-full rounded-[22px] object-contain shadow-[0_24px_60px_rgba(0,0,0,0.45)]"
                            />
                        </div>

                        <!-- VISUAL 01: PLATEAU APPS (Screen 2 - Blue PLATEAU SMART CITY watermark + tilted iPhone 9:41) -->
                        <div
                            v-else-if="project.visualType === 'plateau-apps'"
                            class="relative z-10 mt-auto flex h-[310px] w-full items-end justify-center sm:h-[390px]"
                        >
                            <!-- Large Blue "PLATEAU SMART CITY" Background Logo on Left -->
                            <div
                                class="pointer-events-none absolute bottom-14 left-1 z-10 select-none sm:bottom-20 sm:left-3"
                            >
                                <div
                                    class="text-[53px] leading-[0.88] font-extrabold tracking-[-0.03em] text-[#0c56a8] sm:text-[73px]"
                                >
                                    PLATEAU
                                </div>
                                <div class="mt-2 flex items-center gap-3">
                                    <!-- Green checkered ribbon pattern -->
                                    <div class="grid grid-cols-6 gap-1">
                                        <span
                                            v-for="n in 12"
                                            :key="n"
                                            class="h-2 w-2.5 rounded-[1px]"
                                            :class="
                                                n % 2 === 0
                                                    ? 'bg-[#22c55e]'
                                                    : 'bg-[#16a34a]/75'
                                            "
                                        />
                                    </div>
                                    <span
                                        class="text-[21.5px] font-bold tracking-[0.04em] text-[#0c56a8] uppercase sm:text-[25.5px]"
                                    >
                                        SMART CITY
                                    </span>
                                </div>
                            </div>

                            <!-- Tilted Smartphone Mockup in Foreground -->
                            <div
                                class="relative z-20 -mb-14 ml-8 w-[205px] -rotate-[12deg] rounded-[36px] border-[6px] border-[#111622] bg-[#0a2351] p-3.5 text-white shadow-[0_28px_60px_rgba(0,0,0,0.55)] transition-transform duration-500 group-hover:scale-[1.02] group-hover:-rotate-[9deg] sm:-mb-16 sm:ml-14 sm:w-[235px]"
                            >
                                <!-- Top Bar: 9:41 + Dynamic Island -->
                                <div
                                    class="flex items-center justify-between px-1.5 text-[12.5px] font-semibold text-white/90"
                                >
                                    <span>9:41</span>
                                    <span
                                        class="h-3.5 w-14 rounded-full bg-black"
                                    />
                                    <span class="text-[8px] opacity-80"
                                        >5G</span
                                    >
                                </div>

                                <!-- Blue App Header with Avatar & Bell -->
                                <div
                                    class="mt-3 rounded-2xl bg-gradient-to-br from-[#13479e] to-[#0b2d69] p-3"
                                >
                                    <div
                                        class="flex items-center justify-between"
                                    >
                                        <div class="flex items-center gap-2">
                                            <div
                                                class="flex size-7 items-center justify-center rounded-full bg-amber-400/90 text-[12.5px] font-bold text-slate-950"
                                            >
                                                P
                                            </div>
                                            <div>
                                                <p
                                                    class="text-[9px] text-blue-200"
                                                >
                                                    Bienvenue
                                                </p>
                                                <p
                                                    class="text-[12.5px] font-semibold text-white"
                                                >
                                                    Plateau Apps
                                                </p>
                                            </div>
                                        </div>
                                        <div
                                            class="flex size-6 items-center justify-center rounded-full bg-white/15 text-[12.5px]"
                                        >
                                            🔔
                                        </div>
                                    </div>
                                </div>

                                <!-- Dark Security Card overlay inside phone -->
                                <div
                                    class="mt-2.5 rounded-2xl border border-cyan-300/20 bg-gradient-to-b from-[#091c3e] to-[#051026] p-3.5"
                                >
                                    <div
                                        class="mb-2 h-8 w-full rounded-lg bg-cyan-500/15"
                                    />
                                    <p
                                        class="text-[13.5px] font-semibold text-white"
                                    >
                                        Sécurité des données
                                    </p>
                                    <p
                                        class="mt-1 text-[8.5px] leading-snug text-slate-300/85"
                                    >
                                        Confidentialité et intégrité de vos
                                        données garanties par les protocoles de
                                        sécurité.
                                    </p>
                                </div>

                                <!-- White bottom sheet preview -->
                                <div
                                    class="mt-2.5 h-12 rounded-t-xl bg-white p-2.5 text-[#131b2e]"
                                >
                                    <div
                                        class="h-2 w-20 rounded-full bg-slate-200"
                                    />
                                </div>
                            </div>
                        </div>

                        <!-- VISUAL 02: CAR225 (Screen 3 - White CAR 225 elephant emblem + tilted illustrated bus/map smartphone) -->
                        <div
                            v-else-if="project.visualType === 'car225'"
                            class="relative z-10 mt-auto flex h-[310px] w-full items-end justify-center sm:h-[390px]"
                        >
                            <!-- Left White "CAR 225" Logo with Elephant Silhouette in the A -->
                            <div
                                class="pointer-events-none absolute bottom-20 left-3 z-10 text-center text-white select-none sm:bottom-28 sm:left-7"
                            >
                                <!-- Top curved arc -->
                                <svg
                                    viewBox="0 0 140 28"
                                    fill="none"
                                    class="mx-auto -mb-2 w-28 sm:w-36"
                                >
                                    <path
                                        d="M8 24C42 2 98 2 132 24"
                                        stroke="white"
                                        stroke-width="4"
                                        stroke-linecap="round"
                                    />
                                </svg>
                                <div
                                    class="text-[49px] leading-none font-black tracking-tight sm:text-[62px]"
                                >
                                    CAR
                                </div>
                                <div
                                    class="mt-0.5 text-[27.5px] leading-none font-bold tracking-[0.06em] text-white/95 sm:text-[33px]"
                                >
                                    225
                                </div>
                            </div>

                            <!-- Tilted Purple-Bordered Smartphone Mockup with Côte d'Ivoire Map & Coach Bus -->
                            <div
                                class="relative z-20 -mb-14 ml-12 w-[210px] rotate-[4deg] rounded-[34px] border-[5px] border-[#6b4c8c] bg-[#eef2f8] p-3.5 text-[#131b2e] shadow-[0_28px_60px_rgba(0,0,0,0.5)] transition-transform duration-500 group-hover:scale-[1.02] group-hover:rotate-[2deg] sm:-mb-16 sm:ml-24 sm:w-[242px]"
                            >
                                <!-- Top "Passer" Pill -->
                                <div class="flex justify-end">
                                    <span
                                        class="rounded-full bg-slate-500/75 px-3 py-1 text-[9px] font-medium text-white"
                                    >
                                        Passer
                                    </span>
                                </div>

                                <!-- Illustrated Green Map of Côte d'Ivoire + Route Pins + Intercity Bus -->
                                <div
                                    class="relative mt-2 flex h-44 flex-col items-center justify-end overflow-hidden rounded-2xl bg-gradient-to-b from-[#e4ecf7] to-[#d5e6f5] p-3"
                                >
                                    <!-- Green Map Silhouette -->
                                    <div
                                        class="relative flex size-28 items-center justify-center rounded-[38%_42%_35%_45%] bg-[#76c859] shadow-inner"
                                    >
                                        <!-- Dashed route lines -->
                                        <svg
                                            viewBox="0 0 100 80"
                                            class="absolute inset-0 size-full"
                                            fill="none"
                                        >
                                            <path
                                                d="M22 25 L52 18 L78 30 L48 52 L25 48 Z"
                                                stroke="white"
                                                stroke-width="1.5"
                                                stroke-dasharray="3 3"
                                            />
                                        </svg>
                                        <!-- Location Pins -->
                                        <span
                                            class="absolute top-3 left-4 size-3 rounded-full border-2 border-white bg-red-500"
                                        />
                                        <span
                                            class="absolute top-2 left-12 size-3 rounded-full border-2 border-white bg-blue-500"
                                        />
                                        <span
                                            class="absolute top-5 right-3 size-3 rounded-full border-2 border-white bg-rose-600"
                                        />
                                        <span
                                            class="absolute bottom-5 left-3 size-3 rounded-full border-2 border-white bg-amber-500"
                                        />
                                        <span
                                            class="absolute right-4 bottom-4 size-3 rounded-full border-2 border-white bg-purple-600"
                                        />
                                    </div>

                                    <!-- Coach Bus Illustration + Travelers -->
                                    <div
                                        class="relative z-10 -mt-5 flex w-full items-end justify-between px-1"
                                    >
                                        <!-- Left Traveler -->
                                        <div class="flex flex-col items-center">
                                            <span
                                                class="size-4 rounded-full bg-[#7c3f23]"
                                            />
                                            <span
                                                class="mt-0.5 h-8 w-5 rounded-t-lg bg-[#ea580c]"
                                            />
                                        </div>

                                        <!-- White/Blue Coach Bus -->
                                        <div
                                            class="mb-1 flex h-10 w-24 flex-col justify-between rounded-lg border border-blue-300 bg-white px-2 py-1 shadow-md"
                                        >
                                            <div class="flex gap-1">
                                                <span
                                                    class="h-3.5 flex-1 rounded-xs bg-sky-700"
                                                />
                                                <span
                                                    class="h-3.5 flex-1 rounded-xs bg-sky-600"
                                                />
                                                <span
                                                    class="h-3.5 flex-1 rounded-xs bg-sky-500"
                                                />
                                            </div>
                                            <div
                                                class="h-1.5 w-full rounded-full bg-blue-600"
                                            />
                                        </div>

                                        <!-- Right Traveler -->
                                        <div class="flex flex-col items-center">
                                            <span
                                                class="size-4 rounded-full bg-[#5c2d16]"
                                            />
                                            <span
                                                class="mt-0.5 h-8 w-5 rounded-t-lg bg-[#eab308]"
                                            />
                                        </div>
                                    </div>
                                </div>

                                <!-- Bottom Headline inside Phone -->
                                <div
                                    class="mt-2.5 rounded-2xl bg-white p-3.5 shadow-xs"
                                >
                                    <p
                                        class="text-[15.5px] leading-tight font-bold text-[#131b2e]"
                                    >
                                        Le voyage en car<br />
                                        partout en Côte<br />
                                        d’Ivoire
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- VISUAL 06: NEXORA (Screen 4 - Laptop Mockup with "NEXORA DIGITAL SARL") -->
                        <div
                            v-else-if="project.visualType === 'nexora'"
                            class="relative z-10 mt-auto flex h-[310px] w-full flex-col items-center justify-end sm:h-[390px]"
                        >
                            <div
                                class="w-[94%] max-w-[440px] transition-transform duration-500 group-hover:scale-[1.02]"
                            >
                                <!-- Laptop Lid / Dark Bezel -->
                                <div
                                    class="rounded-t-[20px] border border-slate-700/70 bg-[#171920] p-3 pb-4 shadow-[0_28px_65px_rgba(0,0,0,0.65)]"
                                >
                                    <!-- Top Webcam Dot -->
                                    <div class="mb-2 flex justify-center">
                                        <span
                                            class="size-1.5 rounded-full bg-slate-500/70"
                                        />
                                    </div>

                                    <!-- NEXORA Website Screen inside Laptop -->
                                    <div
                                        class="relative flex h-[200px] flex-col justify-between overflow-hidden rounded-[10px] bg-gradient-to-br from-[#0e172a] via-[#13203b] to-[#0a101f] p-4 text-white sm:h-[230px]"
                                    >
                                        <!-- Top Navbar inside screen -->
                                        <div
                                            class="flex items-center justify-between gap-2"
                                        >
                                            <div
                                                class="flex items-center gap-1 rounded-full border border-blue-400/30 bg-[#0d1933] p-0.5 text-[7px]"
                                            >
                                                <span
                                                    class="px-2 py-0.5 text-slate-300"
                                                >
                                                    Solutions digitales
                                                </span>
                                                <span
                                                    class="rounded-full bg-[#0d5bff] px-2 py-0.5 font-medium text-white"
                                                >
                                                    Transformation digitale
                                                </span>
                                            </div>

                                            <!-- Center "n" monogram -->
                                            <span
                                                class="text-[21.5px] leading-none font-extrabold tracking-tighter text-white"
                                            >
                                                n
                                            </span>

                                            <!-- Right White Navigation Pill -->
                                            <div
                                                class="hidden items-center gap-2 rounded-full bg-white px-2.5 py-1 text-[7px] font-medium text-slate-800 sm:flex"
                                            >
                                                <span>Accueil</span>
                                                <span>À propos</span>
                                                <span>Services</span>
                                                <span
                                                    class="rounded-full bg-[#0d5bff] px-2 py-0.5 text-white"
                                                >
                                                    Contactez-nous
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Center Bold Headline: "NEXORA DIGITAL SARL" -->
                                        <div class="my-auto pt-2 text-center">
                                            <p
                                                class="text-[23.5px] leading-none font-black tracking-[0.02em] text-white uppercase sm:text-[28.5px]"
                                            >
                                                NEXORA DIGITAL SARL
                                            </p>
                                        </div>

                                        <!-- Bottom Row: Team Avatars + White Preview Card ("Plateau-Apps") -->
                                        <div
                                            class="flex items-end justify-between gap-3"
                                        >
                                            <div
                                                class="flex items-center gap-1.5"
                                            >
                                                <div class="flex -space-x-1.5">
                                                    <span
                                                        class="size-4 rounded-full border border-slate-900 bg-amber-500"
                                                    />
                                                    <span
                                                        class="size-4 rounded-full border border-slate-900 bg-sky-500"
                                                    />
                                                    <span
                                                        class="size-4 rounded-full border border-slate-900 bg-emerald-500"
                                                    />
                                                    <span
                                                        class="size-4 rounded-full border border-slate-900 bg-rose-500"
                                                    />
                                                </div>
                                                <span
                                                    class="text-[6.5px] tracking-wider text-slate-300 uppercase"
                                                >
                                                    Découvrez l’équipe Nexora
                                                </span>
                                            </div>

                                            <!-- Floating White Mini Case Card -->
                                            <div
                                                class="flex w-40 items-center gap-2 rounded-t-xl bg-white p-2 text-[#131b2e] shadow-lg sm:w-44"
                                            >
                                                <div
                                                    class="h-10 w-16 shrink-0 rounded-lg bg-gradient-to-br from-[#1d5bbf] to-[#0c2d6b]"
                                                />
                                                <div>
                                                    <p
                                                        class="text-[6px] text-slate-400 uppercase"
                                                    >
                                                        Projet récent
                                                    </p>
                                                    <p
                                                        class="text-[9px] font-bold text-[#131b2e]"
                                                    >
                                                        Plateau-Apps
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Silver Metallic Laptop Base -->
                                <div
                                    class="mx-auto h-3.5 w-[104%] -translate-x-[2%] rounded-b-[10px] bg-gradient-to-b from-[#d8dee9] via-[#b8c2d1] to-[#8c96a6]"
                                />
                            </div>
                        </div>

                        <!-- DEFAULT / MONOLITH VISUAL: Tilted Dark Navy KKS Branded Monolith Card (Plateau Park, GEMMA, Amour du Prochain & Newly Added Projects) -->
                        <div
                            v-else
                            class="relative z-10 mt-auto flex h-[310px] w-full items-end justify-center sm:h-[390px]"
                        >
                            <div
                                class="relative -mb-14 flex h-[285px] w-[78%] max-w-[360px] -rotate-[5.5deg] flex-col justify-between rounded-[28px] border border-white/10 bg-gradient-to-br from-[#172042] via-[#182349] to-[#101835] p-7 text-white shadow-[0_32px_70px_rgba(0,0,0,0.58)] transition-transform duration-500 group-hover:scale-[1.02] group-hover:-rotate-[3.5deg] sm:-mb-16 sm:h-[330px] sm:p-8"
                            >
                                <!-- Top-Left Dark Square KKS Emblem Badge -->
                                <div
                                    class="inline-flex size-12 items-center justify-center rounded-xl border border-white/10 bg-[#0d111d] p-1.5 shadow-md"
                                >
                                    <img
                                        src="/images/logo_KKS.png"
                                        alt="KKS Technologies"
                                        draggable="false"
                                        class="h-8 w-auto object-contain brightness-0 invert"
                                    />
                                </div>

                                <!-- Bottom Giant Project Title on the Navy Card -->
                                <div class="pb-3">
                                    <p
                                        v-if="
                                            project.visualType ===
                                                'amour-du-prochain' &&
                                            project.title ===
                                                'Amour du Prochain'
                                        "
                                        class="text-[33px] leading-[1.05] font-normal tracking-[-0.025em] text-white/95 sm:text-[40px]"
                                    >
                                        Amour du<br />
                                        Prochain
                                    </p>
                                    <p
                                        v-else
                                        class="text-[33px] leading-[1.05] font-normal tracking-[-0.025em] break-words text-white/95 sm:text-[40px]"
                                    >
                                        {{ project.title }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT PANEL: White Editorial Case Study Details (Category, Title, LE DÉFI, RÉSULTAT) -->
                    <div
                        class="flex flex-col justify-between bg-white p-8 sm:p-12 lg:p-14"
                    >
                        <!-- Top Block: Category Eyebrow + Giant Project Title -->
                        <div>
                            <p
                                class="text-[13.5px] font-medium tracking-[0.2em] text-[#435698] uppercase sm:text-[14px]"
                            >
                                {{ project.categoryBadge }}
                            </p>

                            <h2
                                class="mt-4 text-[37px] leading-[1.06] font-normal tracking-[-0.035em] text-[#131b2e] sm:text-[50px] lg:text-[57px]"
                            >
                                {{ project.title }}
                            </h2>
                        </div>

                        <!-- Bottom Block: LE DÉFI & RÉSULTAT -->
                        <div class="mt-12 space-y-7 sm:mt-16">
                            <div>
                                <p
                                    class="text-[13px] font-medium tracking-[0.2em] text-[#7b8798] uppercase"
                                >
                                    LE DÉFI
                                </p>
                                <p
                                    class="mt-2.5 max-w-[440px] text-[18.5px] leading-[1.58] font-normal text-[#4a5568] sm:text-[21px]"
                                >
                                    {{ project.challenge }}
                                </p>
                            </div>

                            <div class="border-t border-slate-100 pt-5">
                                <p
                                    class="text-[13px] font-medium tracking-[0.2em] text-[#7b8798] uppercase"
                                >
                                    RÉSULTAT
                                </p>
                                <p
                                    class="mt-2 max-w-[440px] text-[18.5px] leading-[1.52] font-normal text-[#131b2e] sm:text-[21px]"
                                >
                                    {{ project.result }}
                                </p>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>
</template>

<style scoped>
.no-scrollbar::-webkit-scrollbar {
    display: none;
}
.no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
@media (min-width: 768px) {
    .kks-glisser-zone,
    .kks-glisser-zone * {
        cursor: none !important;
    }
}
</style>
