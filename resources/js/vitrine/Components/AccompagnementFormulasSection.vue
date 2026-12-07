<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Check, ChevronDown, Code2, X } from '@lucide/vue';
import { computed } from 'vue';
import { useVitrineContent } from '@/Core/composables/useVitrineContent';
import RevealOnScroll from '@/Shared/Components/RevealOnScroll.vue';

const { field, itemText, lines } = useVitrineContent('formulas');

const defaultFeatureLabels = [
    'Surveillance des systèmes',
    'Mises à jour de sécurité',
    'Support par e-mail',
    'Support WhatsApp prioritaire',
    'Interventions sur site',
    'Rapport mensuel de performance',
    'Conseil technique',
];

const essentielIncluded = [true, true, true, false, false, false, true];

export interface AccompagnementFeature {
    label: string;
    included: boolean;
}

export interface AccompagnementPlan {
    id: 'essentiel' | 'professionnel';
    num: string;
    badge: string;
    title: string;
    description: string;
    priceLabel: string;
    priceSubtext: string;
    ctaLabel: string;
    ctaHref: string;
    highlighted?: boolean;
    features: AccompagnementFeature[];
}

const plans = computed<AccompagnementPlan[]>(() => {
    const featureLabels = lines(
        field('features_list', ''),
        defaultFeatureLabels,
    );
    const priceSubtext = field('price_subtext', 'selon votre infrastructure');
    const ctaLabel = field('cta_label', 'Demander un devis');

    return [
        {
            id: 'essentiel',
            num: '01',
            badge: itemText('essentiel', 'subtitle', 'POUR DÉMARRER'),
            title: itemText('essentiel', 'title', 'Essentiel'),
            description: itemText(
                'essentiel',
                'description',
                'La sérénité nécessaire pour maintenir vos outils essentiels en condition.',
            ),
            priceLabel: itemText('essentiel', 'meta', 'Sur devis'),
            priceSubtext,
            ctaLabel,
            ctaHref: '/contact#formulaire-projet',
            highlighted: false,
            features: featureLabels.map((label, idx) => ({
                label,
                included: essentielIncluded[idx] ?? true,
            })),
        },
        {
            id: 'professionnel',
            num: '02',
            badge: itemText('professionnel', 'subtitle', 'LE PLUS CHOISI'),
            title: itemText('professionnel', 'title', 'Professionnel'),
            description: itemText(
                'professionnel',
                'description',
                'Un accompagnement complet pour les systèmes au cœur de votre activité.',
            ),
            priceLabel: itemText('professionnel', 'meta', 'Sur devis'),
            priceSubtext,
            ctaLabel,
            ctaHref: '/contact#formulaire-projet',
            highlighted: true,
            features: featureLabels.map((label) => ({
                label,
                included: true,
            })),
        },
    ];
});

function scrollToMarqueeCta() {
    const nextSection = document.getElementById('accompagnement-cta');
    if (nextSection) {
        nextSection.scrollIntoView({ behavior: 'smooth' });
    }
}
</script>

<template>
    <section
        id="formules-accompagnement"
        class="relative overflow-hidden bg-[#edf1f8] py-20 sm:py-28 lg:py-32"
    >
        <!-- Subtle Dot-Matrix Texture in Background -->
        <div
            class="pointer-events-none absolute inset-0 bg-[radial-gradient(#283669_1px,transparent_1px)] [mask-image:radial-gradient(ellipse_at_center,black_25%,transparent_80%)] [background-size:16px_16px] opacity-[0.08]"
        />

        <!-- Left Floating Decorative "<>" Circle Badge (visible in Screens 2 & 3) -->
        <div
            class="pointer-events-none absolute top-[38%] left-6 z-20 hidden xl:flex"
            aria-hidden="true"
        >
            <div
                class="flex size-13 items-center justify-center rounded-full border border-white/95 bg-white text-[#1e293b] shadow-[0_14px_34px_-10px_rgba(19,27,46,0.12)]"
            >
                <Code2 class="size-4 stroke-[1.75]" />
            </div>
        </div>

        <!-- Right Floating Scroll-Down Circle Button (visible in Screen 2) -->
        <div
            class=" absolute top-[38%] right-6 z-20 hidden xl:flex"
        >
            <button
                type="button"
                aria-label="Aller à la section suivante"
                title="Continuer la lecture"
                class="flex size-13 items-center justify-center rounded-full border border-white/95 bg-white text-[#1e293b] shadow-[0_14px_34px_-10px_rgba(19,27,46,0.12)] transition-all duration-300 hover:-translate-y-0.5 hover:text-[#364885] hover:shadow-[0_18px_40px_-10px_rgba(19,27,46,0.18)]"
                @click="scrollToMarqueeCta"
            >
                <ChevronDown class="size-4 stroke-[1.75]" />
            </button>
        </div>

        <!-- Two Side-by-Side Formula Cards (01 Essentiel | 02 Professionnel) -->
        <div
            class="relative z-10 mx-auto max-w-[1140px] px-6 sm:px-10 lg:px-8"
        >
            <div class="grid items-stretch gap-7 lg:grid-cols-2 lg:gap-8">
                <RevealOnScroll
                    v-for="(plan, idx) in plans"
                    :key="plan.id"
                    :delay="idx * 160"
                    :duration="1450"
                >
                    <article
                        class="relative flex h-full flex-col justify-between overflow-hidden rounded-[36px] border p-8 transition-all duration-500 sm:p-11 lg:p-12"
                        :class="
                            plan.highlighted
                                ? 'border-[#dce3f2]/95 bg-gradient-to-b from-[#dfe6f4]/95 via-[#f4f7fc] via-42% to-white shadow-[0_24px_65px_-20px_rgba(19,27,46,0.1)]'
                                : 'border-white/95 bg-white shadow-[0_22px_55px_-20px_rgba(19,27,46,0.08)]'
                        "
                    >
                        <!-- Subtle Top-Right Radial Glow on Highlighted Card (02 Professionnel) -->
                        <div
                            v-if="plan.highlighted"
                            class="pointer-events-none absolute -top-24 -right-24 size-80 rounded-full bg-[#cdd8ef]/55 blur-3xl"
                        />

                        <div>
                            <!-- Top Row: Number ("01" / "02") + Right Uppercase Tag ("POUR DÉMARRER" / "LE PLUS CHOISI") -->
                            <div
                                class="relative z-10 flex items-center justify-between text-[14.5px] tracking-[0.16em]"
                            >
                                <span class="font-normal text-[#64748b]">
                                    {{ plan.num }}
                                </span>
                                <span
                                    class="text-[13.5px] font-medium uppercase"
                                    :class="
                                        plan.highlighted
                                            ? 'text-[#4d5f99]'
                                            : 'text-[#6c7a96]'
                                    "
                                >
                                    {{ plan.badge }}
                                </span>
                            </div>

                            <!-- Formula Title ("Essentiel" / "Professionnel") -->
                            <h2
                                class="relative z-10 mt-14 text-[45px] leading-[1.04] font-normal tracking-[-0.035em] text-[#131b2e] sm:mt-16 sm:text-[57px] lg:text-[63px]"
                            >
                                {{ plan.title }}
                            </h2>

                            <!-- Formula Subtitle Description -->
                            <p
                                class="relative z-10 mt-5 max-w-[400px] text-[18px] leading-[1.6] font-normal text-[#5a6578] sm:text-[20px]"
                            >
                                {{ plan.description }}
                            </p>

                            <!-- Price Block ("Sur devis" / "selon votre infrastructure") -->
                            <div class="relative z-10 mt-11 sm:mt-13">
                                <div
                                    class="text-[36px] leading-[1.15] font-normal tracking-[-0.025em] text-[#131b2e] sm:text-[40px]"
                                >
                                    {{ plan.priceLabel }}
                                </div>
                                <p
                                    class="mt-1.5 text-[14.5px] font-normal text-[#7b8798]"
                                >
                                    {{ plan.priceSubtext }}
                                </p>
                            </div>

                            <!-- Primary Pill CTA ("Demander un devis") -->
                            <div class="relative z-10 mt-7">
                                <Link
                                    :href="plan.ctaHref"
                                    class="inline-flex h-[52px] items-center justify-center rounded-[16px] bg-[#222d54] px-7 text-[16.5px] font-medium text-white shadow-[0_12px_28px_-8px_rgba(24,34,70,0.42)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#2b396b]"
                                >
                                    {{ plan.ctaLabel }}
                                </Link>
                            </div>
                        </div>

                        <!-- Features Comparison List matching Screen 3 -->
                        <ul
                            class="relative z-10 mt-12 divide-y divide-slate-200/70 border-t border-slate-200/70 sm:mt-14"
                        >
                            <li
                                v-for="feature in plan.features"
                                :key="feature.label"
                                class="flex items-center justify-between gap-4 py-4.5 text-[17.5px] font-normal text-[#1e293b] sm:py-5 sm:text-[18px]"
                            >
                                <span>{{ feature.label }}</span>

                                <!-- Included: Soft Green Circle with Checkmark -->
                                <span
                                    v-if="feature.included"
                                    class="inline-flex size-7 shrink-0 items-center justify-center rounded-full bg-[#e3f5ec] text-[#1d9a6c]"
                                    aria-label="Inclus"
                                >
                                    <Check class="size-3.5 stroke-[2.2]" />
                                </span>

                                <!-- Not Included: Soft Rose Circle with Cross -->
                                <span
                                    v-else
                                    class="inline-flex size-7 shrink-0 items-center justify-center rounded-full bg-[#fbe9eb] text-[#d95368]"
                                    aria-label="Non inclus"
                                >
                                    <X class="size-3.5 stroke-[2.2]" />
                                </span>
                            </li>
                        </ul>
                    </article>
                </RevealOnScroll>
            </div>
        </div>
    </section>
</template>

