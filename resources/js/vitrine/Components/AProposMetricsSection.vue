<script setup lang="ts">
import { computed } from 'vue';
import { useVitrineContent } from '@/Core/composables/useVitrineContent';
import RevealOnScroll from '@/Shared/Components/RevealOnScroll.vue';

const { itemText } = useVitrineContent('metrics');

interface KeyMetricItem {
    value: string;
    label: string;
}

const metrics = computed<KeyMetricItem[]>(() => [
    {
        value: itemText('met-1', 'title', '2018'),
        label: itemText('met-1', 'subtitle', 'Année de création'),
    },
    {
        value: itemText('met-2', 'title', '24h'),
        label: itemText('met-2', 'subtitle', 'Délai de réponse'),
    },
    {
        value: itemText('met-3', 'title', '99,9%'),
        label: itemText('met-3', 'subtitle', 'Objectif de disponibilité'),
    },
    {
        value: itemText('met-4', 'title', 'Abidjan'),
        label: itemText('met-4', 'subtitle', "Angré 8e Tranche, Côte d'Ivoire"),
    },
]);
</script>

<template>
    <section
        class="relative overflow-hidden border-t border-slate-200/80 bg-[#edf1f8] py-20 sm:py-28 lg:py-32"
    >
        <div class="mx-auto max-w-[1380px] px-6 sm:px-10 lg:px-12">
            <div
                class="grid grid-cols-1 gap-y-12 sm:grid-cols-2 lg:grid-cols-4"
            >
                <RevealOnScroll
                    v-for="(metric, idx) in metrics"
                    :key="metric.value"
                    :delay="idx * 140"
                    :duration="1400"
                >
                    <div
                        class="flex flex-col justify-center py-4 lg:min-h-[210px]"
                        :class="[
                            idx > 0
                                ? 'lg:border-l lg:border-slate-300/65 lg:pl-12'
                                : '',
                            idx === 1 || idx === 3
                                ? 'sm:border-l sm:border-slate-300/65 sm:pl-10 lg:pl-12'
                                : '',
                        ]"
                    >
                        <div
                            class="text-[58px] leading-[1.05] font-normal tracking-[-0.035em] text-[#131b2e] sm:text-[69px] lg:text-[75px]"
                        >
                            {{ metric.value }}
                        </div>
                        <p
                            class="mt-4 text-[16px] font-normal text-[#64748b] sm:text-[16.5px]"
                        >
                            {{ metric.label }}
                        </p>
                    </div>
                </RevealOnScroll>
            </div>
        </div>
    </section>
</template>

