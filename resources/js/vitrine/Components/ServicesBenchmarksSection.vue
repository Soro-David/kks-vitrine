<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useVitrineContent } from '@/Core/composables/useVitrineContent';
import RevealOnScroll from '@/Shared/Components/RevealOnScroll.vue';

const { field, itemText } = useVitrineContent('benchmarks');
const { itemsList: portfolioItems } = useVitrineContent('portfolio-preview');

const metrics = computed(() => [
    {
        value: itemText('bench-1', 'title', '2018'),
        label: itemText('bench-1', 'subtitle', 'Année de création'),
    },
    {
        value: itemText('bench-2', 'title', '06'),
        label: itemText('bench-2', 'subtitle', 'Projets présentés'),
    },
    {
        value: itemText('bench-3', 'title', '24 h'),
        label: itemText('bench-3', 'subtitle', 'Délai de réponse'),
    },
    {
        value: itemText('bench-4', 'title', 'Abidjan'),
        label: itemText('bench-4', 'subtitle', 'Angré 8e Tranche'),
    },
]);

const fallbackRealisations = [
    { id: 'plateau-apps', title: 'Plateau Apps' },
    { id: 'car225', title: 'CAR225' },
    { id: 'plateau-park', title: 'Plateau Park' },
    { id: 'gemma', title: 'GEMMA' },
    { id: 'amour-du-prochain', title: 'Amour du Prochain' },
    { id: 'nexora', title: 'NEXORA' },
];

const realisations = computed(() => {
    const source =
        portfolioItems.value.length > 0
            ? portfolioItems.value
            : fallbackRealisations;

    return source.map((item, idx) => {
        const num = String(idx + 1).padStart(2, '0');
        return {
            id: item.id || `project-${num}`,
            num,
            name: item.title?.trim() || `Projet ${num}`,
        };
    });
});
</script>

<template>
    <section class="relative bg-[#edf1f8] py-20 sm:py-28">
        <div class="mx-auto max-w-[1380px] px-6 sm:px-10 lg:px-12">
            <!-- Top Row: Left Eyebrow ("DES REPÈRES CONCRETS") + Right Editorial Statement -->
            <RevealOnScroll :duration="1400">
                <div class="grid items-start gap-6 lg:grid-cols-12">
                    <div class="lg:col-span-6">
                        <p
                            class="text-[13.5px] font-medium tracking-[0.2em] text-[#364885] uppercase sm:text-xs"
                        >
                            {{ field('eyebrow', 'DES REPÈRES CONCRETS') }}
                        </p>
                    </div>

                    <div class="lg:col-span-6">
                        <p
                            class="max-w-[590px] text-[24.5px] leading-[1.38] font-normal tracking-[-0.02em] text-[#4a5568] sm:text-[29.5px]"
                        >
                            {{
                                field(
                                    'statement',
                                    'Une expertise construite sur des projets réels, au service d’organisations qui veulent avancer avec clarté.',
                                )
                            }}
                        </p>
                    </div>
                </div>
            </RevealOnScroll>

            <!-- Middle Row: 4-Column Key Benchmarks Table -->
            <RevealOnScroll :delay="150" :duration="1450">
                <div
                    class="mt-14 grid grid-cols-2 border-y border-slate-300/70 lg:grid-cols-4"
                >
                    <div
                        v-for="(metric, idx) in metrics"
                        :key="metric.label"
                        class="flex flex-col justify-between border-slate-300/70 py-10 sm:py-12"
                        :class="[
                            idx % 2 === 1 ? 'pl-6 sm:pl-10' : 'pr-6',
                            idx >= 2 ? 'border-t lg:border-t-0' : '',
                            idx > 0 ? 'lg:border-l lg:pl-10' : '',
                            idx % 2 === 1 ? 'border-l' : '',
                        ]"
                    >
                        <div
                            class="text-[44px] leading-none font-normal tracking-[-0.035em] text-[#131b2e] sm:text-[60px] xl:text-[69px]"
                        >
                            {{ metric.value }}
                        </div>
                        <p
                            class="mt-8 text-[15.5px] font-normal text-[#5a6578] sm:mt-10"
                        >
                            {{ metric.label }}
                        </p>
                    </div>
                </div>
            </RevealOnScroll>

            <!-- Bottom Row: Left "RÉALISATIONS" Eyebrow + Right 3x2 Numbered Projects Grid -->
            <RevealOnScroll :delay="280" :duration="1450">
                <div class="mt-14 grid items-start gap-8 lg:grid-cols-12">
                    <div class="lg:col-span-3">
                        <p
                            class="pt-4 text-[13.5px] font-medium tracking-[0.2em] text-[#364885] uppercase sm:text-xs"
                        >
                            {{ field('projects_heading', 'RÉALISATIONS') }}
                        </p>
                    </div>

                    <div
                        class="grid gap-x-10 gap-y-2 sm:grid-cols-2 lg:col-span-9 lg:grid-cols-3"
                    >
                        <Link
                            v-for="item in realisations"
                            :key="item.id"
                            href="/realisations"
                            class="group flex items-baseline gap-3.5 border-b border-slate-300/70 py-4 transition-colors duration-200 hover:border-[#364885]"
                        >
                            <span
                                class="text-[13.5px] font-medium tracking-[0.14em] text-[#364885]"
                            >
                                {{ item.num }}
                            </span>
                            <span
                                class="text-[18.5px] font-normal text-[#1e293b] transition-transform duration-200 group-hover:translate-x-1 group-hover:text-[#131b2e]"
                            >
                                {{ item.name }}
                            </span>
                        </Link>
                    </div>
                </div>
            </RevealOnScroll>
        </div>
    </section>
</template>
