<script setup lang="ts">
import { ArrowRight, ArrowUpRight, X } from '@lucide/vue';
import { computed, onMounted, onUnmounted, reactive, ref } from 'vue';
import { getInitials } from '@/Core/composables/useInitials';
import { useVitrineContent } from '@/Core/composables/useVitrineContent';

const { field, itemsList } = useVitrineContent('team');

export interface TeamProfileCard {
    id: string;
    roleBadge?: string;
    title: string;
    subtitle: string;
    description: string;
    imageSrc: string;
    imageAlt: string;
    isFounder?: boolean;
}

const defaultProfiles: TeamProfileCard[] = [
    {
        id: 'founder',
        roleBadge: 'PRÉSIDENT-FONDATEUR',
        title: 'Kadio Kouamé Serge',
        subtitle: 'Direction générale & vision stratégique',
        description:
            'Fondateur de KKS Technologies en 2018 à Abidjan, il pilote la vision stratégique et veille à l’exigence de qualité sur chaque projet accompagné.',
        imageSrc: '/images/team-founder.jpg',
        imageAlt: 'Kadio Kouamé Serge — Président-Fondateur KKS Technologies',
        isFounder: true,
    },
    {
        id: 'engineering',
        title: 'Ingénierie & Produit',
        subtitle: 'Architecture logicielle, Web & Mobile',
        description:
            'Nos développeurs et architectes conçoivent des plateformes robustes, rapides et évolutives, pensées pour durer et supporter votre croissance.',
        imageSrc: '/images/team-engineering.jpg',
        imageAlt: 'Pôle Ingénierie & Produit KKS Technologies',
    },
    {
        id: 'strategy',
        title: 'Conseil & Stratégie',
        subtitle: 'Cadrage métier, audit & gouvernance IT',
        description:
            'Nous traduisons vos enjeux opérationnels en feuilles de route claires, avec des choix technologiques maîtrisés et adaptés à votre organisation.',
        imageSrc: '/images/team-strategy.jpg',
        imageAlt: 'Pôle Conseil & Stratégie KKS Technologies',
    },
    {
        id: 'design',
        title: 'Design & Expérience',
        subtitle: 'Identité digitale, UI/UX & clarté d’usage',
        description:
            'Chaque interface est dessinée avec soin pour offrir une expérience fluide, moderne et immédiatement compréhensible par vos utilisateurs.',
        imageSrc: '/images/team-design.jpg',
        imageAlt: 'Pôle Design & Expérience KKS Technologies',
    },
];

const profiles = computed<TeamProfileCard[]>(() => {
    const rawItems = itemsList.value;
    if (rawItems.length === 0) {
        return defaultProfiles;
    }

    return rawItems.map((item, idx) => {
        const title = item.title?.trim() || `Membre ${String(idx + 1).padStart(2, '0')}`;
        const roleBadge = item.meta?.trim() || undefined;
        const subtitle = item.subtitle?.trim() || '';
        const description = item.description?.trim() || '';
        const imageSrc = item.image?.trim() || '/images/team-engineering.jpg';

        return {
            id: item.id || `member-${idx + 1}`,
            roleBadge,
            title,
            subtitle,
            description,
            imageSrc,
            imageAlt: `${title} — L’Équipe KKS Technologies`,
            isFounder: item.id === 'founder' || idx === 0,
        };
    });
});

const dynamicCountLabel = computed(() => {
    const count = profiles.value.length;
    const formatted = `${String(count).padStart(2, '0')} ${count > 1 ? 'PROFILS' : 'PROFIL'}`;
    const cmsLabel = field('count_label', '');
    if (cmsLabel && !/^\d+\s+PROFILS?$/i.test(cmsLabel.trim())) {
        return cmsLabel;
    }
    return formatted;
});

const brokenImages = reactive<Record<string, boolean>>({});

function handleImageError(id: string) {
    brokenImages[id] = true;
}

const sectionRef = ref<HTMLElement | null>(null);
const trackRef = ref<HTMLElement | null>(null);
const cardRefs = ref<(HTMLElement | null)[]>([]);
const activeProfileId = ref<string | null>(null);

// Custom floating "Glisser" cursor pill when hovering over the cards track (seen in Screens 5 & 6)
const cursorBadge = reactive({
    visible: false,
    x: 0,
    y: 0,
});

// Mouse drag-to-scroll state
const isDragging = ref(false);
let dragStartX = 0;
let dragStartScrollLeft = 0;
let draggedDistance = 0;

function setCardRef(el: unknown, idx: number) {
    cardRefs.value[idx] = el as HTMLElement | null;
}

function toggleProfileDetail(id: string) {
    if (draggedDistance > 8) {
        return;
    }
    activeProfileId.value = activeProfileId.value === id ? null : id;
}

function scrollTrackByStep(direction: 1 | -1) {
    const container = trackRef.value;
    if (!container) {
        return;
    }
    const stepWidth = 420;
    const maxScroll = container.scrollWidth - container.clientWidth;

    if (direction > 0 && container.scrollLeft >= maxScroll - 16) {
        container.scrollTo({ left: 0, behavior: 'smooth' });
        return;
    }

    container.scrollBy({
        left: direction * stepWidth,
        behavior: 'smooth',
    });
}

function handlePointerDown(event: MouseEvent) {
    if (!trackRef.value) {
        return;
    }
    isDragging.value = true;
    draggedDistance = 0;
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
    const walk = (x - dragStartX) * 1.3;
    draggedDistance = Math.abs(walk);
    trackRef.value.scrollLeft = dragStartScrollLeft - walk;
}

function stopDragging() {
    isDragging.value = false;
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

// Convert vertical mouse wheel into smooth horizontal right-to-left & left-to-right scrolling across the 4 profiles
function handleWheel(event: WheelEvent) {
    const section = sectionRef.value;
    const container = trackRef.value;
    if (!section || !container || window.innerWidth < 768) {
        return;
    }

    const rect = section.getBoundingClientRect();
    // Trigger horizontal scroll conversion when the team section is active in the viewport
    const isInHorizontalZone =
        rect.top <= 140 && rect.bottom >= window.innerHeight - 140;

    if (!isInHorizontalZone) {
        return;
    }

    // Let native horizontal trackpad swipes run naturally
    if (Math.abs(event.deltaX) > Math.abs(event.deltaY)) {
        return;
    }

    const deltaY = event.deltaY;
    if (Math.abs(deltaY) < 2) {
        return;
    }

    const maxScroll = container.scrollWidth - container.clientWidth;
    if (maxScroll <= 4) {
        return;
    }

    const atStart = container.scrollLeft <= 2;
    const atEnd = container.scrollLeft >= maxScroll - 2;

    // When at the very left (Card 1) and scrolling UP, release to allow normal page scroll up
    if (deltaY < 0 && atStart) {
        return;
    }

    // When at the very right (Card 4) and scrolling DOWN, release to allow normal page scroll down to Screen 7
    if (deltaY > 0 && atEnd) {
        return;
    }

    // Intercept vertical wheel and translate horizontally (right-to-left on scroll down, left-to-right on scroll up)
    event.preventDefault();
    container.scrollLeft += deltaY * 1.15;
}

function handleKeydown(event: KeyboardEvent) {
    if (!sectionRef.value || !trackRef.value) {
        return;
    }
    const rect = sectionRef.value.getBoundingClientRect();
    const isVisible =
        rect.top < window.innerHeight * 0.65 && rect.bottom > 200;

    if (!isVisible) {
        return;
    }

    if (event.key === 'ArrowRight') {
        event.preventDefault();
        scrollTrackByStep(1);
    } else if (event.key === 'ArrowLeft') {
        event.preventDefault();
        scrollTrackByStep(-1);
    }
}

onMounted(() => {
    window.addEventListener('wheel', handleWheel, { passive: false });
    window.addEventListener('keydown', handleKeydown);
    window.addEventListener('mouseup', stopDragging);
});

onUnmounted(() => {
    document.body.classList.remove('kks-hide-cursor');
    window.removeEventListener('wheel', handleWheel);
    window.removeEventListener('keydown', handleKeydown);
    window.removeEventListener('mouseup', stopDragging);
});
</script>

<template>
    <section
        id="equipe-kks"
        ref="sectionRef"
        class="relative flex min-h-screen w-full flex-col justify-center overflow-hidden bg-[#edf1f8] py-16 sm:py-24"
    >
        <!-- TOP HEADER ROW (Screen 4: Left "L'ÉQUIPE" | Right "Des profils complémentaires, réunis par la même exigence." + "04 PROFILS GLISSER POUR EXPLORER ->") -->
        <div
            class="relative z-10 mx-auto flex w-full max-w-[1380px] flex-col items-start justify-between gap-6 px-6 sm:px-10 md:flex-row md:items-end lg:px-12"
        >
            <!-- Left Eyebrow -->
            <div>
                <p
                    class="text-[13.5px] font-medium tracking-[0.22em] text-[#364885] uppercase"
                >
                    {{ field('eyebrow', "L'ÉQUIPE") }}
                </p>
            </div>

            <!-- Right Statement & "04 PROFILS GLISSER POUR EXPLORER ->" -->
            <div class="max-w-[460px] md:mr-14">
                <h2
                    class="text-[23px] leading-[1.32] font-normal tracking-[-0.02em] text-[#131b2e] sm:text-[25px]"
                >
                    {{
                        field(
                            'heading',
                            'Des profils complémentaires, réunis par la même exigence.',
                        )
                    }}
                </h2>

                <div class="mt-4 flex flex-wrap items-center gap-4">
                    <span
                        class="text-[13px] font-semibold tracking-[0.2em] text-[#364885] uppercase"
                    >
                        {{ dynamicCountLabel }}
                    </span>

                    <button
                        type="button"
                        class="group inline-flex items-center gap-2 text-[13px] font-medium tracking-[0.2em] text-[#64748b] uppercase transition-colors hover:text-[#131b2e]"
                        @click="scrollTrackByStep(1)"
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
        </div>

        <!-- HORIZONTAL SCROLLING CARDS TRACK (Screens 5 & 6: Right-to-Left and Left-to-Right with custom "Glisser" cursor) -->
        <div class="relative z-10 mt-10 w-full sm:mt-12">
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
                class="no-scrollbar kks-glisser-zone relative flex w-full items-end gap-5 overflow-x-auto px-6 pb-4 select-none sm:gap-6 sm:px-10 lg:px-12"
                @mousedown="handlePointerDown"
                @mousemove="handlePointerMove"
                @mouseup="stopDragging"
                @mouseenter="handleTrackMouseEnter"
                @mouseleave="handleTrackMouseLeave"
            >
                <!-- Dynamic Team Cards -->
                <article
                    v-for="(profile, idx) in profiles"
                    :key="profile.id"
                    :ref="(el) => setCardRef(el, idx)"
                    class="group relative shrink-0 overflow-hidden rounded-[30px] border border-white/15 bg-[#131824] shadow-[0_24px_60px_-18px_rgba(19,27,46,0.22)] transition-transform duration-500"
                    :class="
                        profile.isFounder
                            ? 'h-[470px] w-[85vw] max-w-[480px] sm:h-[530px] sm:w-[465px]'
                            : 'h-[455px] w-[80vw] max-w-[400px] sm:h-[510px] sm:w-[390px]'
                    "
                    @click="toggleProfileDetail(profile.id)"
                >
                    <!-- Well-Structured Portrait Photo Frame -->
                    <div
                        class="relative size-full overflow-hidden bg-gradient-to-br from-[#1d284d] via-[#131b2e] to-[#0c1222]"
                    >
                        <img
                            v-if="profile.imageSrc && !brokenImages[profile.id]"
                            :src="profile.imageSrc"
                            :alt="profile.imageAlt"
                            loading="lazy"
                            draggable="false"
                            class="h-full w-full object-cover object-[center_20%] transition-transform duration-700 ease-out group-hover:scale-[1.03]"
                            @error="handleImageError(profile.id)"
                        />
                        <div
                            v-else
                            class="flex size-full items-center justify-center"
                        >
                            <span
                                class="flex size-24 items-center justify-center rounded-full border border-white/15 bg-white/10 text-3xl font-medium tracking-wider text-white/90"
                            >
                                {{ getInitials(profile.title) }}
                            </span>
                        </div>
                    </div>

                    <!-- Bottom Dark Gradient Overlay for Crisp Typography -->
                    <div
                        class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#0b101d]/92 via-[#0b101d]/28 to-transparent"
                    />

                    <!-- Card Bottom Content: Role Badge + Name + Subtitle + Bottom-Right Circle ↗ Button -->
                    <div
                        class="absolute inset-x-0 bottom-0 z-10 flex items-end justify-between gap-4 p-7 sm:p-8"
                    >
                        <div class="min-w-0">
                            <p
                                v-if="profile.roleBadge"
                                class="mb-2 text-[13px] font-semibold tracking-[0.2em] text-[#7e95db] uppercase"
                            >
                                {{ profile.roleBadge }}
                            </p>

                            <h3
                                class="font-normal tracking-[-0.02em] text-white"
                                :class="
                                    profile.isFounder
                                        ? 'text-[26px] leading-[1.15] sm:text-[30px]'
                                        : 'text-[21px] leading-[1.2] sm:text-[23px]'
                                "
                            >
                                {{ profile.title }}
                            </h3>

                            <p
                                v-if="profile.subtitle"
                                class="mt-1.5 line-clamp-1 text-[14px] text-slate-300/90"
                            >
                                {{ profile.subtitle }}
                            </p>
                        </div>

                        <!-- Bottom-Right White/Translucent Circle Button with ↗ Arrow -->
                        <button
                            type="button"
                            :aria-label="`Voir les détails de ${profile.title}`"
                            class="flex size-11 shrink-0 items-center justify-center rounded-full bg-white/90 text-[#131b2e] shadow-md backdrop-blur-xs transition-all duration-300 group-hover:scale-105 group-hover:bg-white"
                            @click.stop="toggleProfileDetail(profile.id)"
                        >
                            <ArrowUpRight
                                v-if="activeProfileId !== profile.id"
                                class="size-4 stroke-[1.8]"
                            />
                            <X v-else class="size-4 stroke-[1.8]" />
                        </button>
                    </div>

                    <!-- Expandable Info Drawer Overlay when clicking the ↗ button -->
                    <Transition
                        enter-active-class="transition duration-300 ease-out"
                        enter-from-class="translate-y-full opacity-0"
                        enter-to-class="translate-y-0 opacity-100"
                        leave-active-class="transition duration-200 ease-in"
                        leave-from-class="translate-y-0 opacity-100"
                        leave-to-class="translate-y-full opacity-0"
                    >
                        <div
                            v-if="activeProfileId === profile.id"
                            class="absolute inset-x-0 bottom-0 z-20 flex flex-col justify-end bg-gradient-to-t from-[#0d1324] via-[#111931]/98 to-[#111931]/90 p-7 pt-14 text-white backdrop-blur-md sm:p-8"
                        >
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p
                                        class="text-[13px] font-semibold tracking-[0.2em] text-[#7e95db] uppercase"
                                    >
                                        {{
                                            profile.roleBadge ||
                                            profile.subtitle
                                        }}
                                    </p>
                                    <h4
                                        class="mt-1.5 text-[25.5px] font-normal tracking-[-0.02em] text-white"
                                    >
                                        {{ profile.title }}
                                    </h4>
                                </div>

                                <button
                                    type="button"
                                    aria-label="Fermer"
                                    class="flex size-10 shrink-0 items-center justify-center rounded-full bg-white/15 text-white transition hover:bg-white/25"
                                    @click.stop="activeProfileId = null"
                                >
                                    <X class="size-4" />
                                </button>
                            </div>

                            <p
                                class="mt-4 text-[17px] leading-[1.6] text-slate-300"
                            >
                                {{ profile.description }}
                            </p>
                        </div>
                    </Transition>
                </article>
            </div>
        </div>
    </section>
</template>

<style scoped>
.no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
.no-scrollbar::-webkit-scrollbar {
    display: none;
}
@media (min-width: 768px) {
    .kks-glisser-zone,
    .kks-glisser-zone * {
        cursor: none !important;
    }
}
</style>
