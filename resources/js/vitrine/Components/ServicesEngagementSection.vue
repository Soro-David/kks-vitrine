<script setup lang="ts">
import { computed } from 'vue';
import { useVitrineContent } from '@/Core/composables/useVitrineContent';
import RevealOnScroll from '@/Shared/Components/RevealOnScroll.vue';

const props = withDefaults(
    defineProps<{
        mode?: 'both' | 'statement' | 'cards';
    }>(),
    {
        mode: 'both',
    },
);

const { field: statementField } = useVitrineContent('engagement-statement');
const { itemText: pillarText } = useVitrineContent('pillars');

interface EngagementCard {
    id: 'sur-mesure' | 'design' | 'performance';
    title: string;
    description: string;
}

const cards = computed<EngagementCard[]>(() => [
    {
        id: 'sur-mesure',
        title: pillarText('sur-mesure', 'title', 'Sur mesure'),
        description: pillarText(
            'sur-mesure',
            'description',
            'Des solutions pensées pour vos besoins réels.',
        ),
    },
    {
        id: 'design',
        title: pillarText('design', 'title', 'Design moderne et élégant'),
        description: pillarText(
            'design',
            'description',
            'Des interfaces claires qui facilitent l’usage et inspirent confiance.',
        ),
    },
    {
        id: 'performance',
        title: pillarText('performance', 'title', 'Performance et fiabilité'),
        description: pillarText(
            'performance',
            'description',
            'Des systèmes rapides, sécurisés et suivis dans le temps.',
        ),
    },
]);
</script>

<template>
    <section
        class="relative overflow-hidden bg-[#edf1f8]"
        :class="
            props.mode === 'cards'
                ? 'pt-12 pb-24 sm:pt-16 sm:pb-32'
                : 'py-20 sm:py-28'
        "
    >
        <!-- Part 1: Monumental Centered Statement ("NOTRE ENGAGEMENT / Avancez sereinement. Atteignez vos objectifs.") -->
        <div
            v-if="props.mode === 'both' || props.mode === 'statement'"
            class="mx-auto flex min-h-[56vh] max-w-[1280px] flex-col items-center justify-center px-6 text-center sm:px-10 lg:min-h-[66vh]"
        >
            <RevealOnScroll :duration="1350">
                <p
                    class="text-[13.5px] font-medium tracking-[0.24em] text-[#364885] uppercase sm:text-xs"
                >
                    {{ statementField('eyebrow', 'NOTRE ENGAGEMENT') }}
                </p>
            </RevealOnScroll>

            <RevealOnScroll :delay="160" :duration="1500" distance="lg">
                <h2
                    class="mt-6 text-[37px] leading-[1.08] font-normal tracking-[-0.035em] text-[#131b2e] sm:text-[57px] md:text-[67px] lg:text-[75px]"
                >
                    <span class="block">{{
                        statementField('headline_line_1', 'Avancez sereinement.')
                    }}</span>
                    <span class="block">{{
                        statementField(
                            'headline_line_2',
                            'Atteignez vos objectifs.',
                        )
                    }}</span>
                </h2>
            </RevealOnScroll>
        </div>

        <!-- Part 2: Three White Pillar Cards -->
        <div
            v-if="props.mode === 'both' || props.mode === 'cards'"
            class="mx-auto max-w-[1760px] px-4 sm:px-5 lg:px-6"
            :class="props.mode === 'both' ? 'mt-10 pb-10 sm:mt-14' : ''"
        >
            <div class="grid items-stretch gap-5 lg:grid-cols-3">
                <RevealOnScroll
                    v-for="(card, idx) in cards"
                    :key="card.id"
                    :delay="idx * 180"
                    :duration="1450"
                    class="h-full"
                >
                    <article
                        class="group relative flex h-full min-h-[290px] flex-col justify-start overflow-hidden rounded-[28px] border border-white/95 bg-white px-8 pt-7 pb-4 shadow-[0_18px_45px_-18px_rgba(19,27,46,0.06)] transition-all duration-500 hover:-translate-y-1.5 hover:shadow-[0_28px_60px_-16px_rgba(19,27,46,0.12)] sm:min-h-[305px] sm:px-10 sm:pt-8 sm:pb-5"
                    >
                        <!-- Top-Left Soft Circle Icon Badge -->
                        <div
                            class="relative z-10 flex size-[52px] items-center justify-center rounded-full bg-[#edf1f9] text-[#1d274b] transition-all duration-300 group-hover:scale-105 group-hover:bg-[#222d54] group-hover:text-white group-hover:shadow-[0_12px_24px_-8px_rgba(34,45,84,0.45)]"
                        >
                            <!-- Icon 1: Code Brackets (< >) -->
                            <svg
                                v-if="card.id === 'sur-mesure'"
                                viewBox="0 0 24 24"
                                fill="none"
                                class="size-6"
                                stroke="currentColor"
                                stroke-width="1.6"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="M8.5 8.5L5 12l3.5 3.5" />
                                <path d="M15.5 8.5L19 12l-3.5 3.5" />
                            </svg>

                            <!-- Icon 2: 8-Spoke Asterisk / Star (*) -->
                            <svg
                                v-else-if="card.id === 'design'"
                                viewBox="0 0 24 24"
                                fill="none"
                                class="size-6"
                                stroke="currentColor"
                                stroke-width="1.6"
                                stroke-linecap="round"
                            >
                                <path d="M12 4.5v15" />
                                <path d="M4.5 12h15" />
                                <path d="M6.7 6.7l10.6 10.6" />
                                <path d="M17.3 6.7L6.7 17.3" />
                            </svg>

                            <!-- Icon 3: Shield with Checkmark -->
                            <svg
                                v-else
                                viewBox="0 0 24 24"
                                fill="none"
                                class="size-6"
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

                        <!-- Title & Description positioned lower in the card -->
                        <div class="relative z-10 mt-auto pt-16">
                            <h3
                                class="text-[25px] leading-[1.22] font-normal tracking-[-0.02em] text-[#131b2e] sm:text-[28px]"
                            >
                                {{ card.title }}
                            </h3>
                            <p
                                class="mt-2 max-w-[520px] text-[18px] leading-[1.55] font-normal text-[#5a6578] sm:text-[19px]"
                            >
                                {{ card.description }}
                            </p>
                        </div>
                    </article>
                </RevealOnScroll>
            </div>
        </div>
    </section>
</template>

