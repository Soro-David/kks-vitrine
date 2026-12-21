<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowUpRight } from '@lucide/vue';
import { computed, nextTick, onMounted, onUnmounted, ref, watch } from 'vue';
import { useVitrineContent } from '@/Core/composables/useVitrineContent';
import RevealOnScroll from '@/Shared/Components/RevealOnScroll.vue';

const { field, itemText } = useVitrineContent('vision-methode');

const visionStatement = computed(() =>
    field(
        'vision_statement',
        'Au-delà du code, nous suivons vos performances, optimisons votre quotidien et construisons avec vous des solutions qui durent.',
    ),
);

const visionWords = computed(() =>
    visionStatement.value.trim().split(/\s+/).filter(Boolean),
);

const visionHeadingEl = ref<HTMLHeadingElement | null>(null);
const wordFullVisibility = ref<boolean[]>([]);
let rafId: number | null = null;

function updateVisionLines() {
    rafId = null;

    if (typeof window === 'undefined' || !visionHeadingEl.value) {
        return;
    }

    const spans = Array.from(
        visionHeadingEl.value.querySelectorAll<HTMLSpanElement>(
            '[data-vision-word]',
        ),
    );
    if (!spans.length) {
        return;
    }

    const vh = window.innerHeight || 1;
    const isNearPageBottom =
        window.scrollY + vh >= document.documentElement.scrollHeight - 20;

    const lines: { indices: number[]; top: number; bottom: number }[] = [];

    spans.forEach((span, idx) => {
        const rect = span.getBoundingClientRect();
        const currentLine = lines[lines.length - 1];

        if (currentLine && Math.abs(rect.top - currentLine.top) <= 10) {
            currentLine.indices.push(idx);
            currentLine.top = Math.min(currentLine.top, rect.top);
            currentLine.bottom = Math.max(currentLine.bottom, rect.bottom);
        } else {
            lines.push({
                indices: [idx],
                top: rect.top,
                bottom: rect.bottom,
            });
        }
    });

    const nextVisibility = new Array<boolean>(spans.length).fill(false);

    for (const line of lines) {
        const isLineFullyVisible =
            line.bottom <= vh || (isNearPageBottom && line.top < vh);

        for (const idx of line.indices) {
            nextVisibility[idx] = isLineFullyVisible;
        }
    }

    wordFullVisibility.value = nextVisibility;
}

function scheduleVisionLinesUpdate() {
    if (rafId !== null) {
        return;
    }
    rafId = requestAnimationFrame(updateVisionLines);
}

watch(visionWords, () => {
    nextTick(() => {
        scheduleVisionLinesUpdate();
    });
});

onMounted(() => {
    scheduleVisionLinesUpdate();
    window.addEventListener('scroll', scheduleVisionLinesUpdate, {
        passive: true,
    });
    window.addEventListener('resize', scheduleVisionLinesUpdate, {
        passive: true,
    });
});

onUnmounted(() => {
    window.removeEventListener('scroll', scheduleVisionLinesUpdate);
    window.removeEventListener('resize', scheduleVisionLinesUpdate);
    if (rafId !== null) {
        cancelAnimationFrame(rafId);
        rafId = null;
    }
});

interface MethodStep {
    num: string;
    stepLabel: string;
    title: string;
    description: string;
    icon: 'asterisk' | 'arrow-up-right' | 'code' | 'shield';
}

const steps = computed<MethodStep[]>(() => [
    {
        num: '01',
        stepLabel: itemText('meth-1', 'subtitle', 'ÉTAPE 01'),
        title: itemText('meth-1', 'title', 'Écouter & cadrer'),
        description: itemText(
            'meth-1',
            'description',
            'Nous clarifions vos objectifs, vos utilisateurs, vos priorités et les contraintes réelles du projet.',
        ),
        icon: 'asterisk',
    },
    {
        num: '02',
        stepLabel: itemText('meth-2', 'subtitle', 'ÉTAPE 02'),
        title: itemText('meth-2', 'title', 'Concevoir la solution'),
        description: itemText(
            'meth-2',
            'description',
            'Nous définissons les parcours, l’architecture et les choix techniques avant de construire.',
        ),
        icon: 'arrow-up-right',
    },
    {
        num: '03',
        stepLabel: itemText('meth-3', 'subtitle', 'ÉTAPE 03'),
        title: itemText('meth-3', 'title', 'Développer & tester'),
        description: itemText(
            'meth-3',
            'description',
            'Nous avançons par étapes visibles, avec des validations régulières et un contrôle qualité continu.',
        ),
        icon: 'code',
    },
    {
        num: '04',
        stepLabel: itemText('meth-4', 'subtitle', 'ÉTAPE 04'),
        title: itemText('meth-4', 'title', 'Déployer & accompagner'),
        description: itemText(
            'meth-4',
            'description',
            'Nous préparons la mise en ligne, suivons la solution et restons disponibles après la livraison.',
        ),
        icon: 'shield',
    },
]);
</script>

<template>
    <section class="relative overflow-hidden bg-[#edf1f8] py-20 sm:py-28">
        <div class="mx-auto max-w-[1380px] px-6 sm:px-10 lg:px-12">
            <!-- Screen 9: NOTRE VISION -->
            <div class="py-12 sm:py-20 lg:py-28">
                <RevealOnScroll :duration="1350">
                    <p
                        class="text-[13.5px] font-medium tracking-[0.22em] text-[#364885] uppercase sm:text-xs"
                    >
                        {{ field('vision_eyebrow', 'NOTRE VISION') }}
                    </p>
                </RevealOnScroll>

                <h2
                    ref="visionHeadingEl"
                    class="mt-6 max-w-[1160px] text-[34px] leading-[1.16] font-normal tracking-[-0.03em] sm:text-[47px] md:text-[55px] lg:text-[61px]"
                >
                    <template
                        v-for="(word, idx) in visionWords"
                        :key="`${idx}-${word}`"
                    >
                        <span
                            data-vision-word
                            class="transition-colors duration-300 ease-out"
                            :class="
                                wordFullVisibility[idx]
                                    ? 'text-[#131b2e]'
                                    : 'text-[#94a3b8]'
                            "
                            >{{ word }}</span
                        ><template v-if="idx < visionWords.length - 1"
                            >{{ ' ' }}</template
                        >
                    </template>
                </h2>
            </div>

            <!-- Screen 10: NOTRE MÉTHODE Header -->
            <div
                class="mt-16 border-t border-slate-300/60 pt-20 pb-16 sm:mt-24 sm:pt-28 sm:pb-24"
            >
                <div class="grid items-start gap-8 lg:grid-cols-12">
                    <div class="lg:col-span-5">
                        <RevealOnScroll :duration="1350">
                            <p
                                class="pt-4 text-[13.5px] font-medium tracking-[0.22em] text-[#364885] uppercase sm:text-xs"
                            >
                                {{ field('methode_eyebrow', 'NOTRE MÉTHODE') }}
                            </p>
                        </RevealOnScroll>
                    </div>

                    <div class="lg:col-span-7">
                        <RevealOnScroll
                            :delay="140"
                            :duration="1500"
                            distance="lg"
                        >
                            <h2
                                class="text-[44px] leading-[1.03] font-normal tracking-[-0.035em] sm:text-[63px] lg:text-[73px]"
                            >
                                <span class="block text-[#131b2e]">
                                    {{
                                        field(
                                            'methode_headline_1',
                                            'Un cadre clair.',
                                        )
                                    }}
                                </span>
                                <span class="block text-[#293872]">
                                    {{
                                        field(
                                            'methode_headline_2',
                                            'À chaque étape.',
                                        )
                                    }}
                                </span>
                            </h2>

                            <p
                                class="mt-7 max-w-[560px] text-[18.5px] leading-[1.62] font-normal text-[#4a5568] sm:text-[20.5px]"
                            >
                                {{
                                    field(
                                        'methode_description',
                                        'Vous savez ce que nous faisons, pourquoi nous le faisons et ce qui vient ensuite. Du premier échange au suivi de votre solution.',
                                    )
                                }}
                            </p>
                        </RevealOnScroll>
                    </div>
                </div>
            </div>

            <!-- Screen 11: 4-Step Method Grid (01..04) + Bottom Dedicated Contact Bar -->
            <RevealOnScroll :delay="180" :duration="1500">
                <div
                    class="grid grid-cols-1 border border-slate-200/90 bg-[#f4f7fc]/85 sm:grid-cols-2 lg:grid-cols-4"
                >
                    <article
                        v-for="(step, idx) in steps"
                        :key="step.num"
                        class="group flex min-h-[390px] flex-col justify-between border-slate-200/90 p-8 transition-colors duration-300 hover:bg-white/70 sm:min-h-[430px] sm:p-9"
                        :class="[
                            idx > 0 ? 'border-t sm:border-t-0' : '',
                            idx >= 2 ? 'sm:border-t lg:border-t-0' : '',
                            idx % 2 === 1 ? 'sm:border-l' : '',
                            idx === 2 ? 'lg:border-l' : '',
                        ]"
                    >
                        <!-- Top Row: Number (01) + Circle Icon -->
                        <div class="flex items-center justify-between">
                            <span
                                class="text-[14.5px] font-normal tracking-[0.12em] text-[#5a6578] transition-colors duration-300 group-hover:text-[#364885]"
                            >
                                {{ step.num }}
                            </span>

                            <div
                                class="flex size-11 items-center justify-center rounded-full border border-slate-300/75 bg-white/60 text-[#1d274b] transition-all duration-300 group-hover:scale-105 group-hover:border-[#364885] group-hover:bg-[#364885] group-hover:text-white group-hover:shadow-[0_10px_24px_-6px_rgba(54,72,133,0.45)]"
                            >
                                <!-- 01: Asterisk -->
                                <svg
                                    v-if="step.icon === 'asterisk'"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    class="size-4"
                                    stroke="currentColor"
                                    stroke-width="1.6"
                                    stroke-linecap="round"
                                >
                                    <path d="M12 5v14" />
                                    <path d="M5 12h14" />
                                    <path d="M7.1 7.1l9.8 9.8" />
                                    <path d="M16.9 7.1l-9.8 9.8" />
                                </svg>

                                <!-- 02: Arrow Up Right -->
                                <ArrowUpRight
                                    v-else-if="step.icon === 'arrow-up-right'"
                                    class="size-4 stroke-[1.6]"
                                />

                                <!-- 03: Code Brackets -->
                                <svg
                                    v-else-if="step.icon === 'code'"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    class="size-4"
                                    stroke="currentColor"
                                    stroke-width="1.6"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path d="M8.5 8.5L5 12l3.5 3.5" />
                                    <path d="M15.5 8.5L19 12l-3.5 3.5" />
                                </svg>

                                <!-- 04: Shield Check -->
                                <svg
                                    v-else
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    class="size-4"
                                    stroke="currentColor"
                                    stroke-width="1.6"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path
                                        d="M12 4.5l6.5 2.6v4.8c0 4.3-2.8 7.9-6.5 9.1-3.7-1.2-6.5-4.8-6.5-9.1V7.1L12 4.5z"
                                    />
                                    <path d="M9.5 12.2l1.8 1.8 3.4-3.5" />
                                </svg>
                            </div>
                        </div>

                        <!-- Bottom Row: ÉTAPE 0X + Step Title + Description -->
                        <div class="mt-24">
                            <p
                                class="text-[12.5px] font-medium tracking-[0.2em] text-[#5a6578] uppercase"
                            >
                                {{ step.stepLabel }}
                            </p>

                            <h3
                                class="mt-3 text-[25px] leading-[1.18] font-normal tracking-[-0.02em] text-[#131b2e] sm:text-[27px]"
                            >
                                {{ step.title }}
                            </h3>

                            <p
                                class="mt-4 text-[17px] leading-[1.6] font-normal text-[#5a6578]"
                            >
                                {{ step.description }}
                            </p>
                        </div>
                    </article>
                </div>

                <!-- Bottom Row below the 4-Step Grid -->
                <div
                    class="mt-8 flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-center"
                >
                    <p
                        class="max-w-[520px] text-[17.5px] leading-[1.55] text-[#4a5568]"
                    >
                        <strong class="font-medium text-[#131b2e]">
                            {{
                                field(
                                    'bottom_highlight',
                                    'Un interlocuteur dédié.',
                                )
                            }}
                        </strong>
                        {{
                            field(
                                'bottom_text',
                                'Des décisions expliquées simplement, sans zone d’ombre.',
                            )
                        }}
                    </p>

                    <Link
                        href="/contact#formulaire-projet"
                        class="group inline-flex h-[52px] shrink-0 items-center gap-3 rounded-[16px] bg-[#222d54] px-7 text-[16.5px] font-medium text-white shadow-[0_14px_30px_-8px_rgba(24,34,70,0.45)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#2b396b]"
                    >
                        <span>{{ field('cta_label', 'Parler de mon projet') }}</span>
                        <ArrowUpRight
                            class="size-4 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5"
                        />
                    </Link>
                </div>
            </RevealOnScroll>
        </div>
    </section>
</template>

