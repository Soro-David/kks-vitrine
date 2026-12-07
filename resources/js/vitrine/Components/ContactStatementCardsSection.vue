<script setup lang="ts">
import { ArrowUpRight } from '@lucide/vue';
import { computed } from 'vue';
import { useVitrineContent } from '@/Core/composables/useVitrineContent';
import RevealOnScroll from '@/Shared/Components/RevealOnScroll.vue';

const { field, itemText } = useVitrineContent('statement-cards');

const contactEmail = computed(() =>
    field('email', 'kks-technologies@outlook.com'),
);

interface ContactAssuranceCard {
    id: 'reponse' | 'devis' | 'interlocuteur';
    title: string;
    description: string;
}

const cards = computed<ContactAssuranceCard[]>(() => [
    {
        id: 'reponse',
        title: itemText('reponse', 'title', 'Réponse sous 24h'),
        description: itemText(
            'reponse',
            'description',
            'Votre demande est lue et traitée rapidement par notre équipe.',
        ),
    },
    {
        id: 'devis',
        title: itemText('devis', 'title', 'Devis clair et sans engagement'),
        description: itemText(
            'devis',
            'description',
            'Un périmètre précis, un budget transparent, aucune surprise.',
        ),
    },
    {
        id: 'interlocuteur',
        title: itemText('interlocuteur', 'title', 'Un interlocuteur dédié'),
        description: itemText(
            'interlocuteur',
            'description',
            'Une personne qui connaît votre projet et suit chaque étape.',
        ),
    },
]);
</script>

<template>
    <section class="relative overflow-hidden bg-[#edf1f8] py-20 sm:py-28">
        <!-- Part 1 (Screens 2 & 3): Monumental Two-Tone Statement + Email Pill Bar -->
        <div
            class="mx-auto flex min-h-[60vh] max-w-[1420px] flex-col items-center justify-center px-6 text-center sm:px-10 lg:min-h-[68vh]"
        >
            <RevealOnScroll :duration="1450" distance="lg">
                <h2
                    class="mx-auto text-[28px] leading-[1.16] font-normal tracking-[-0.03em] text-balance sm:text-[38px] md:text-[46px] lg:text-[52px]"
                >
                    <span class="block text-[#131b2e]">
                        {{
                            field(
                                'statement_line_1',
                                'Une idée, un besoin, un problème à résoudre ?',
                            )
                        }}
                    </span>
                    <span class="mt-2 block text-[#5d687a]">
                        {{
                            field(
                                'statement_line_2',
                                'Parlez-nous-en, nous vous répondrons sous 24 h.',
                            )
                        }}
                    </span>
                </h2>
            </RevealOnScroll>

            <!-- Centered White Pill Email Bar ("kks-technologies@outlook.com" + ↗ button) -->
            <RevealOnScroll
                :delay="180"
                :duration="1450"
                class="mt-12 w-full max-w-[680px] sm:mt-16"
            >
                <a
                    :href="`mailto:${contactEmail}`"
                    class="group flex h-[78px] w-full items-center justify-between rounded-[24px] border border-white/95 bg-white pr-4 pl-8 text-left shadow-[0_20px_50px_-16px_rgba(19,27,46,0.08)] transition-all duration-300 hover:-translate-y-0.5 hover:shadow-[0_26px_60px_-14px_rgba(19,27,46,0.13)] sm:h-[88px] sm:pr-5 sm:pl-10"
                >
                    <span
                        class="truncate text-[20.5px] font-normal tracking-[-0.01em] text-[#131b2e] sm:text-[24.5px]"
                    >
                        {{ contactEmail }}
                    </span>

                    <span
                        class="flex size-12 shrink-0 items-center justify-center rounded-full border border-slate-200/80 bg-white text-[#131b2e] shadow-[0_6px_16px_-4px_rgba(19,27,46,0.08)] transition-transform duration-300 group-hover:scale-105 group-hover:border-[#364885] group-hover:text-[#364885] sm:size-13"
                    >
                        <ArrowUpRight class="size-4 stroke-[1.75]" />
                    </span>
                </a>

                <p
                    class="mt-5 text-[15.5px] font-normal tracking-[0.01em] text-[#64748b] sm:text-[16.5px]"
                >
                    {{
                        field(
                            'whatsapp_note',
                            'WhatsApp professionnel : +33 6 99 44 96 19 · ligne internationale',
                        )
                    }}
                </p>
            </RevealOnScroll>
        </div>

        <!-- Part 2 (Screen 4): Three White Commitment Cards -->
        <div
            class="mx-auto mt-16 max-w-[1380px] px-6 pb-8 sm:mt-24 sm:px-10 lg:px-12"
        >
            <div class="grid gap-7 lg:grid-cols-3">
                <RevealOnScroll
                    v-for="(card, idx) in cards"
                    :key="card.id"
                    :delay="idx * 160"
                    :duration="1450"
                >
                    <article
                        class="group relative flex min-h-[340px] flex-col justify-between overflow-hidden rounded-[32px] border border-white/95 bg-white p-9 shadow-[0_18px_45px_-18px_rgba(19,27,46,0.06)] transition-all duration-500 hover:-translate-y-1.5 hover:shadow-[0_28px_60px_-16px_rgba(19,27,46,0.12)] sm:min-h-[365px] sm:p-11"
                    >
                        <!-- Subtle Dot-Matrix Texture in Top-Right Corner of Each Card -->
                        <div
                            class="pointer-events-none absolute top-0 right-0 size-48 bg-[radial-gradient(#94a3b8_1.15px,transparent_1.15px)] [mask-image:radial-gradient(circle_at_top_right,black_25%,transparent_72%)] [background-size:13px_13px] opacity-30 transition-opacity duration-500 group-hover:opacity-55"
                        />

                        <!-- Top-Left Soft Circle Icon Badge -->
                        <div
                            class="relative z-10 flex size-16 items-center justify-center rounded-full bg-[#edf1f9] text-[#1d274b] transition-transform duration-500 group-hover:scale-105"
                        >
                            <!-- Icon 1: 8-Spoke Asterisk / Star (*) -->
                            <svg
                                v-if="card.id === 'reponse'"
                                viewBox="0 0 24 24"
                                fill="none"
                                class="size-5"
                                stroke="currentColor"
                                stroke-width="1.6"
                                stroke-linecap="round"
                            >
                                <path d="M12 4.5v15" />
                                <path d="M4.5 12h15" />
                                <path d="M6.7 6.7l10.6 10.6" />
                                <path d="M17.3 6.7L6.7 17.3" />
                            </svg>

                            <!-- Icon 2: Shield with Checkmark -->
                            <svg
                                v-else-if="card.id === 'devis'"
                                viewBox="0 0 24 24"
                                fill="none"
                                class="size-5"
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

                            <!-- Icon 3: Code Brackets (< >) -->
                            <svg
                                v-else
                                viewBox="0 0 24 24"
                                fill="none"
                                class="size-5"
                                stroke="currentColor"
                                stroke-width="1.6"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="M8.5 8.5L5 12l3.5 3.5" />
                                <path d="M15.5 8.5L19 12l-3.5 3.5" />
                            </svg>
                        </div>

                        <!-- Bottom Title & Description -->
                        <div class="relative z-10 mt-12">
                            <h3
                                class="text-[26px] leading-[1.22] font-normal tracking-[-0.02em] text-[#131b2e] sm:text-[28px]"
                            >
                                {{ card.title }}
                            </h3>
                            <p
                                class="mt-3.5 max-w-[345px] text-[18px] leading-[1.6] font-normal text-[#5a6578] sm:text-[20px]"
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

