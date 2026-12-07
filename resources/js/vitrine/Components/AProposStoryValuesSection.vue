<script setup lang="ts">
import { computed } from 'vue';
import { useVitrineContent } from '@/Core/composables/useVitrineContent';
import RevealOnScroll from '@/Shared/Components/RevealOnScroll.vue';

const { field, itemText } = useVitrineContent('story-values');

interface ValuePillarCard {
    num: string;
    title: string;
    description: string;
}

const values = computed<ValuePillarCard[]>(() => [
    {
        num: '01',
        title: itemText('val-1', 'title', 'Clarté'),
        description: itemText(
            'val-1',
            'description',
            'Nous expliquons les choix, les délais et les enjeux sans complexité inutile.',
        ),
    },
    {
        num: '02',
        title: itemText('val-2', 'title', 'Exigence'),
        description: itemText(
            'val-2',
            'description',
            "Chaque détail compte lorsqu'il s'agit de créer des solutions qui durent.",
        ),
    },
    {
        num: '03',
        title: itemText('val-3', 'title', 'Proximité'),
        description: itemText(
            'val-3',
            'description',
            'Nous avançons à vos côtés, avec écoute, disponibilité et responsabilité.',
        ),
    },
]);
</script>

<template>
    <section
        id="notre-histoire"
        class="relative overflow-hidden bg-[#edf1f8] py-20 sm:py-28 lg:py-32"
    >
        <!-- Part 1 (Screen 2): "DEPUIS 2018 · ABIDJAN" + Monumental Editorial Story Statement -->
        <div class="mx-auto max-w-[1380px] px-6 sm:px-10 lg:px-12">
            <RevealOnScroll :duration="1350">
                
            </RevealOnScroll>

            <RevealOnScroll :delay="150" :duration="1500" distance="lg">
                <h2
                    class="mt-8 max-w-[1280px] text-[32px] leading-[1.16] font-normal tracking-[-0.03em] text-[#5d687a] sm:mt-10 sm:text-[45px] md:text-[55px] lg:text-[63px]"
                >
                    {{
                        field(
                            'story_before',
                            'Fondée par M. Kadio Kouamé Serge en 2018 et basée à Angré 8e Tranche, Abidjan, KKS Technologies accompagne les organisations qui veulent construire mieux. Notre mission,',
                        )
                    }}
                    <span class="text-[#131b2e]">
                        {{ ' ' + field('story_highlight', 'Innovation & Excellence') }}</span
                    >{{
                        field(
                            'story_after',
                            ', guide chaque choix, de la première idée au suivi quotidien.',
                        )
                    }}
                </h2>
            </RevealOnScroll>
        </div>

        <!-- Part 2 (Screen 3): Three White Value Cards (01 Clarté, 02 Exigence, 03 Proximité) -->
        <div
            class="mx-auto mt-20 max-w-[1380px] px-6 sm:mt-28 sm:px-10 lg:px-12"
        >
            <div class="grid gap-7 lg:grid-cols-3">
                <RevealOnScroll
                    v-for="(item, idx) in values"
                    :key="item.num"
                    :delay="idx * 160"
                    :duration="1450"
                >
                    <article
                        class="group relative flex min-h-[345px] flex-col justify-between overflow-hidden rounded-[32px] border border-white/95 bg-white p-9 shadow-[0_18px_45px_-18px_rgba(19,27,46,0.06)] transition-all duration-500 hover:-translate-y-1.5 hover:shadow-[0_28px_60px_-16px_rgba(19,27,46,0.12)] sm:min-h-[370px] sm:p-11"
                    >
                        <!-- Subtle Dot-Matrix Texture in Top-Right Corner of Each Card -->
                        <div
                            class="pointer-events-none absolute top-0 right-0 size-48 bg-[radial-gradient(#94a3b8_1.15px,transparent_1.15px)] [mask-image:radial-gradient(circle_at_top_right,black_25%,transparent_72%)] [background-size:13px_13px] opacity-30 transition-opacity duration-500 group-hover:opacity-55"
                        />

                        <!-- Top-Left Number ("01", "02", "03") -->
                        <div class="relative z-10">
                            <span
                                class="text-[15px] font-medium tracking-[0.14em] text-[#6c7a96]"
                            >
                                {{ item.num }}
                            </span>
                        </div>

                        <!-- Bottom Title & Description -->
                        <div class="relative z-10 mt-14">
                            <h3
                                class="text-[36px] leading-[1.15] font-normal tracking-[-0.025em] text-[#131b2e] sm:text-[42px]"
                            >
                                {{ item.title }}
                            </h3>
                            <p
                                class="mt-4 max-w-[345px] text-[18px] leading-[1.6] font-normal text-[#5a6578] sm:text-[20px]"
                            >
                                {{ item.description }}
                            </p>
                        </div>
                    </article>
                </RevealOnScroll>
            </div>
        </div>
    </section>
</template>

