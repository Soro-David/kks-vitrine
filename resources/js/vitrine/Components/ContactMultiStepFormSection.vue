<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ArrowLeft, ArrowUpRight, CheckCircle2, Minus, Plus } from '@lucide/vue';
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';
import { usePageReveal } from '@/Core/composables/usePageReveal';
import { useVitrineContent } from '@/Core/composables/useVitrineContent';
import { siteConfig } from '@/Core/config/site';
import {
    PROJECT_FORM_ANCHOR_ID,
    PROJECT_FORM_HASH,
    scrollToProjectForm,
} from '@/Core/lib/projectAnchor';
import RevealOnScroll from '@/Shared/Components/RevealOnScroll.vue';

const { isPageRevealed } = usePageReveal();
const { field, itemText } = useVitrineContent('multi-step-form');
const formEmail = computed(() => field('email', 'kks-technologies@outlook.com'));

const currentStep = ref<1 | 2 | 3>(1);
const showOptionalInfo = ref(false);
const isSubmitted = ref(false);
const submittedName = ref('');

const form = useForm({
    full_name: '',
    email: '',
    company: '',
    phone: '',
    project_types: ['Site web / Plateforme'] as string[],
    budget_range: 'Sur devis / À définir ensemble',
    message: '',
});

const projectTypeOptions = [
    'Site web / Plateforme',
    'Application mobile',
    'Application métier / SaaS',
    'Consulting IT & Audit',
    'Accompagnement & Support',
    'Autre besoin numérique',
];

const budgetOptions = [
    'Moins de 2 M FCFA',
    '2 M – 5 M FCFA',
    'Plus de 5 M FCFA',
    'Sur devis / À définir ensemble',
];

const stepMeta = computed(() => {
    if (currentStep.value === 1) {
        return {
            num: '01',
            rightTag: itemText('step-1', 'meta', 'QUI ÊTES-VOUS ?'),
            eyebrow: itemText('step-1', 'subtitle', 'FAISONS CONNAISSANCE'),
            title: itemText(
                'step-1',
                'title',
                'À qui avons-nous le plaisir de parler ?',
            ),
        };
    }
    if (currentStep.value === 2) {
        return {
            num: '02',
            rightTag: itemText('step-2', 'meta', 'VOTRE BESOIN'),
            eyebrow: itemText('step-2', 'subtitle', 'NATURE DU PROJET'),
            title: itemText(
                'step-2',
                'title',
                'Quel type de solution souhaitez-vous construire ?',
            ),
        };
    }
    return {
        num: '03',
        rightTag: itemText('step-3', 'meta', 'VOTRE VISION'),
        eyebrow: itemText('step-3', 'subtitle', 'DERNIÈRE ÉTAPE'),
        title: itemText(
            'step-3',
            'title',
            'Racontez-nous votre projet en quelques mots.',
        ),
    };
});

function toggleProjectType(option: string) {
    const idx = form.project_types.indexOf(option);
    if (idx >= 0) {
        if (form.project_types.length > 1) {
            form.project_types.splice(idx, 1);
        }
    } else {
        form.project_types.push(option);
    }
}

function handleNextOrSubmit() {
    if (currentStep.value === 1) {
        currentStep.value = 2;
        return;
    }
    if (currentStep.value === 2) {
        currentStep.value = 3;
        return;
    }

    form.post('/contact', {
        preserveScroll: true,
        onSuccess: () => {
            submittedName.value = form.full_name.trim();
            isSubmitted.value = true;
            form.reset();
        },
        onError: (errors) => {
            if (errors.full_name || errors.email || errors.company || errors.phone) {
                currentStep.value = 1;
            } else if (errors.project_types || errors.budget_range) {
                currentStep.value = 2;
            }
        },
    });
}

function goBack() {
    if (currentStep.value === 3) {
        currentStep.value = 2;
    } else if (currentStep.value === 2) {
        currentStep.value = 1;
    }
}

function resetWizard() {
    isSubmitted.value = false;
    submittedName.value = '';
    currentStep.value = 1;
    form.reset();
    form.clearErrors();
}

function scrollIfAnchored() {
    if (
        typeof window !== 'undefined' &&
        window.location.hash === PROJECT_FORM_HASH
    ) {
        requestAnimationFrame(() => {
            scrollToProjectForm({ behavior: 'smooth', updateHash: false });
        });
    }
}

onMounted(() => {
    if (isPageRevealed.value) {
        scrollIfAnchored();
    }
    window.addEventListener('hashchange', scrollIfAnchored);
});

watch(isPageRevealed, (revealed) => {
    if (revealed) {
        scrollIfAnchored();
    }
});

onUnmounted(() => {
    window.removeEventListener('hashchange', scrollIfAnchored);
});
</script>

<template>
    <section
        class="relative overflow-hidden bg-[#edf1f8] py-20 sm:py-28 lg:py-32"
    >
        <!-- Subtle Dot-Matrix Texture in Background -->
        <div
            class="pointer-events-none absolute inset-0 bg-[radial-gradient(#283669_1px,transparent_1px)] [mask-image:radial-gradient(ellipse_at_center,black_30%,transparent_80%)] [background-size:16px_16px] opacity-[0.09]"
        />

        <div
            class="relative z-10 mx-auto max-w-[1380px] px-6 sm:px-10 lg:px-12"
        >
            <div
                class="grid items-start gap-14 lg:grid-cols-12 lg:gap-12"
            >
                <!-- LEFT COLUMN: Availability Pill + "Parlons de votre projet." + Email + Reassurance (Screens 5 & 6) -->
                <div
                    class="flex flex-col justify-between lg:col-span-5 lg:min-h-[610px]"
                >
                    <!-- Top Pill: "• UN CRÉNEAU DISPONIBLE CE MOIS-CI" -->
                    <RevealOnScroll :duration="1350">
                        <div
                            class="inline-flex items-center gap-2.5 rounded-full border border-slate-300/75 bg-white/55 px-4 py-2 backdrop-blur-xs"
                        >
                            <span
                                class="size-2 rounded-full bg-[#364885]"
                            />
                            <span
                                class="text-[13px] font-medium tracking-[0.18em] text-[#4a5568] uppercase"
                            >
                                {{
                                    field(
                                        'availability_badge',
                                        'UN CRÉNEAU DISPONIBLE CE MOIS-CI',
                                    )
                                }}
                            </span>
                        </div>
                    </RevealOnScroll>

                    <!-- Middle/Bottom Info Block -->
                    <RevealOnScroll
                        :delay="150"
                        :duration="1450"
                        class="mt-14 lg:mt-auto"
                    >
                        <p
                            class="text-[13.5px] font-medium tracking-[0.22em] text-[#364885] uppercase"
                        >
                            {{ field('eyebrow', 'VOTRE PROJET') }}
                        </p>

                        <h2
                            class="mt-4 text-[44px] leading-[1.03] font-normal tracking-[-0.035em] sm:text-[55px] lg:text-[63px]"
                        >
                            <span class="block text-[#131b2e]">
                                {{ field('title_line_1', 'Parlons de') }}
                            </span>
                            <span class="block text-[#273566]">
                                {{ field('title_line_2', 'votre projet.') }}
                            </span>
                        </h2>

                        <div class="mt-7">
                            <a
                                :href="`mailto:${formEmail}`"
                                class="text-[22.5px] font-medium tracking-[-0.015em] text-[#131b2e] transition-colors hover:text-[#364885] sm:text-[25.5px]"
                            >
                                {{ formEmail }}
                            </a>
                        </div>

                        <p
                            class="mt-6 max-w-[395px] text-[17.5px] leading-[1.65] font-normal text-[#5a6578] sm:text-[18.5px]"
                        >
                            {{
                                field(
                                    'description',
                                    'Trois étapes, deux minutes. Nous étudions chaque demande avec attention et revenons vers vous sous 24h ouvrées.',
                                )
                            }}
                        </p>

                        <p
                            class="mt-8 text-[13px] font-medium tracking-[0.2em] text-[#6c7a96] uppercase"
                        >
                            {{
                                field(
                                    'reassurance',
                                    '01 — 03 · SIMPLE ET CONFIDENTIEL',
                                )
                            }}
                        </p>
                    </RevealOnScroll>
                </div>

                <!-- RIGHT COLUMN: White Rounded Multi-Step Form Card (01/03 .. 03/03) -->
                <div
                    :id="PROJECT_FORM_ANCHOR_ID"
                    class="scroll-mt-6 sm:scroll-mt-10 lg:col-span-7"
                >
                    <RevealOnScroll :delay="200" :duration="1500">
                        <div
                            class="relative flex min-h-[600px] flex-col justify-between rounded-[36px] border border-white/95 bg-white p-8 shadow-[0_24px_65px_-20px_rgba(19,27,46,0.09)] sm:p-12 lg:p-14"
                        >
                            <!-- SUBMITTED CONFIRMATION STATE -->
                            <div
                                v-if="isSubmitted"
                                class="my-auto flex flex-col items-center py-12 text-center"
                            >
                                <div
                                    class="mb-5 flex size-16 items-center justify-center rounded-full bg-[#e3f5ec] text-[#1d9a6c]"
                                >
                                    <CheckCircle2 class="size-8 stroke-[1.9]" />
                                </div>

                                <p
                                    class="text-[13.5px] font-semibold tracking-[0.2em] text-[#364885] uppercase"
                                >
                                    DEMANDE ENREGISTRÉE
                                </p>

                                <h3
                                    class="mt-3 text-[28px] leading-[1.2] font-normal tracking-[-0.025em] text-[#131b2e] sm:text-[34px]"
                                >
                                    Merci{{
                                        submittedName
                                            ? `, ${submittedName}`
                                            : ''
                                    }}.
                                </h3>

                                <p
                                    class="mt-3 max-w-[430px] text-[18px] leading-[1.6] text-[#5a6578]"
                                >
                                    Votre demande a bien été transmise à notre
                                    équipe. Nous l’analysons et vous répondons
                                    sous 24h ouvrées.
                                </p>

                                <div
                                    class="mt-8 flex flex-wrap items-center justify-center gap-4"
                                >
                                    <a
                                        :href="siteConfig.contact.whatsappHref"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex h-[52px] items-center justify-center gap-2.5 rounded-[16px] bg-[#222d54] px-7 text-[16.5px] font-medium text-white shadow-[0_12px_28px_-8px_rgba(24,34,70,0.45)] transition hover:-translate-y-0.5 hover:bg-[#2b396b]"
                                    >
                                        <span>Écrire sur WhatsApp</span>
                                        <ArrowUpRight class="size-4" />
                                    </a>

                                    <button
                                        type="button"
                                        class="inline-flex h-[52px] items-center justify-center rounded-[16px] border border-slate-200 px-6 text-[16.5px] font-medium text-[#131b2e] transition hover:bg-slate-50"
                                        @click="resetWizard"
                                    >
                                        Envoyer un autre message
                                    </button>
                                </div>
                            </div>

                            <!-- ACTIVE 3-STEP WIZARD -->
                            <form
                                v-else
                                class="flex flex-1 flex-col justify-between"
                                @submit.prevent="handleNextOrSubmit"
                            >
                                <div>
                                    <!-- Top Step Header Row: "01 / 03" on left | "QUI ÊTES-VOUS ?" on right -->
                                    <div
                                        class="flex items-center justify-between border-b border-slate-200/75 pb-6"
                                    >
                                        <div
                                            class="text-[15.5px] tracking-[0.08em]"
                                        >
                                            <span
                                                class="font-semibold text-[#131b2e]"
                                            >
                                                {{ stepMeta.num }}
                                            </span>
                                            <span class="mx-1 text-[#94a3b8]">
                                                /
                                            </span>
                                            <span class="text-[#94a3b8]">
                                                03
                                            </span>
                                        </div>

                                        <span
                                            class="text-[13px] font-medium tracking-[0.2em] text-[#7b8798] uppercase"
                                        >
                                            {{ stepMeta.rightTag }}
                                        </span>
                                    </div>

                                    <!-- Step Eyebrow & Question Title -->
                                    <div class="mt-9">
                                        <p
                                            class="text-[13px] font-semibold tracking-[0.2em] text-[#364885] uppercase"
                                        >
                                            {{ stepMeta.eyebrow }}
                                        </p>

                                        <h3
                                            class="mt-3 text-[26px] leading-[1.22] font-normal tracking-[-0.025em] text-[#131b2e] sm:text-[32px]"
                                        >
                                            {{ stepMeta.title }}
                                        </h3>
                                    </div>

                                    <!-- STEP 01 / 03 FIELDS (Screens 5 & 6) -->
                                    <div v-if="currentStep === 1" class="mt-10">
                                        <div
                                            class="grid gap-8 sm:grid-cols-2 sm:gap-9"
                                        >
                                            <!-- NOM ET PRÉNOM -->
                                            <div>
                                                <label
                                                    for="contact-fullname"
                                                    class="block text-[13px] font-medium tracking-[0.18em] text-[#4a5568] uppercase"
                                                >
                                                    NOM ET PRÉNOM
                                                </label>
                                                <input
                                                    id="contact-fullname"
                                                    v-model="form.full_name"
                                                    type="text"
                                                    required
                                                    placeholder="Votre nom"
                                                    class="mt-3 w-full border-0 border-b border-slate-200 bg-transparent pb-3.5 text-[18.5px] font-normal text-[#131b2e] placeholder-[#94a3b8] transition-colors outline-none focus:border-[#222d54]"
                                                />
                                                <p
                                                    v-if="form.errors.full_name"
                                                    class="mt-2 text-xs text-red-600"
                                                >
                                                    {{ form.errors.full_name }}
                                                </p>
                                            </div>

                                            <!-- E-MAIL PROFESSIONNEL -->
                                            <div>
                                                <label
                                                    for="contact-email"
                                                    class="block text-[13px] font-medium tracking-[0.18em] text-[#4a5568] uppercase"
                                                >
                                                    E-MAIL PROFESSIONNEL
                                                </label>
                                                <input
                                                    id="contact-email"
                                                    v-model="form.email"
                                                    type="email"
                                                    required
                                                    placeholder="vous@entreprise.ci"
                                                    class="mt-3 w-full border-0 border-b border-slate-200 bg-transparent pb-3.5 text-[18.5px] font-normal text-[#131b2e] placeholder-[#94a3b8] transition-colors outline-none focus:border-[#222d54]"
                                                />
                                                <p
                                                    v-if="form.errors.email"
                                                    class="mt-2 text-xs text-red-600"
                                                >
                                                    {{ form.errors.email }}
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Accordion Row: "Ajouter des informations  FACULTATIF   +" -->
                                        <div
                                            class="mt-11 border-y border-slate-200/75"
                                        >
                                            <button
                                                type="button"
                                                class="flex w-full items-center justify-between py-4.5 text-left transition-colors hover:text-[#364885]"
                                                @click="
                                                    showOptionalInfo =
                                                        !showOptionalInfo
                                                "
                                            >
                                                <div
                                                    class="flex items-center gap-2.5"
                                                >
                                                    <span
                                                        class="text-[15px] font-medium text-[#222d54]"
                                                    >
                                                        Ajouter des informations
                                                    </span>
                                                    <span
                                                        class="text-[12.5px] font-medium tracking-[0.18em] text-[#94a3b8] uppercase"
                                                    >
                                                        FACULTATIF
                                                    </span>
                                                </div>

                                                <Plus
                                                    v-if="!showOptionalInfo"
                                                    class="size-4 text-[#4a5568]"
                                                />
                                                <Minus
                                                    v-else
                                                    class="size-4 text-[#4a5568]"
                                                />
                                            </button>

                                            <!-- Expandable Optional Fields (Company & Phone/WhatsApp) -->
                                            <div
                                                v-if="showOptionalInfo"
                                                class="grid gap-7 pt-2 pb-6 sm:grid-cols-2 sm:gap-9"
                                            >
                                                <div>
                                                    <label
                                                        for="contact-company"
                                                        class="block text-[13px] font-medium tracking-[0.18em] text-[#4a5568] uppercase"
                                                    >
                                                        ENTREPRISE / STRUCTURE
                                                    </label>
                                                    <input
                                                        id="contact-company"
                                                        v-model="form.company"
                                                        type="text"
                                                        placeholder="Nom de votre organisation"
                                                        class="mt-2.5 w-full border-0 border-b border-slate-200 bg-transparent pb-3 text-[17.5px] text-[#131b2e] placeholder-[#94a3b8] transition-colors outline-none focus:border-[#222d54]"
                                                    />
                                                </div>

                                                <div>
                                                    <label
                                                        for="contact-phone"
                                                        class="block text-[13px] font-medium tracking-[0.18em] text-[#4a5568] uppercase"
                                                    >
                                                        TÉLÉPHONE / WHATSAPP
                                                    </label>
                                                    <input
                                                        id="contact-phone"
                                                        v-model="form.phone"
                                                        type="tel"
                                                        placeholder="+225 / +33 ..."
                                                        class="mt-2.5 w-full border-0 border-b border-slate-200 bg-transparent pb-3 text-[17.5px] text-[#131b2e] placeholder-[#94a3b8] transition-colors outline-none focus:border-[#222d54]"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- STEP 02 / 03 FIELDS (Nature du besoin & Budget) -->
                                    <div
                                        v-else-if="currentStep === 2"
                                        class="mt-9 space-y-8"
                                    >
                                        <div>
                                            <p
                                                class="text-[13px] font-medium tracking-[0.18em] text-[#4a5568] uppercase"
                                            >
                                                SÉLECTIONNEZ UN OU PLUSIEURS
                                                VOLETS
                                            </p>
                                            <div
                                                class="mt-4 flex flex-wrap gap-2.5"
                                            >
                                                <button
                                                    v-for="option in projectTypeOptions"
                                                    :key="option"
                                                    type="button"
                                                    class="rounded-full border px-5 py-2.5 text-[16px] font-normal transition-all duration-200"
                                                    :class="
                                                        form.project_types.includes(
                                                            option,
                                                        )
                                                            ? 'border-[#222d54] bg-[#222d54] text-white shadow-xs'
                                                            : 'border-slate-200 bg-[#f8fafd] text-[#1e293b] hover:border-slate-300 hover:bg-white'
                                                    "
                                                    @click="
                                                        toggleProjectType(
                                                            option,
                                                        )
                                                    "
                                                >
                                                    {{ option }}
                                                </button>
                                            </div>
                                            <p
                                                v-if="form.errors.project_types"
                                                class="mt-2 text-xs text-red-600"
                                            >
                                                {{ form.errors.project_types }}
                                            </p>
                                        </div>

                                        <div>
                                            <p
                                                class="text-[13px] font-medium tracking-[0.18em] text-[#4a5568] uppercase"
                                            >
                                                ENVELOPPE BUDGÉTAIRE ESTIMÉE
                                            </p>
                                            <div
                                                class="mt-4 flex flex-wrap gap-2.5"
                                            >
                                                <button
                                                    v-for="budget in budgetOptions"
                                                    :key="budget"
                                                    type="button"
                                                    class="rounded-full border px-5 py-2.5 text-[16px] font-normal transition-all duration-200"
                                                    :class="
                                                        form.budget_range ===
                                                        budget
                                                            ? 'border-[#222d54] bg-[#222d54] text-white shadow-xs'
                                                            : 'border-slate-200 bg-[#f8fafd] text-[#1e293b] hover:border-slate-300 hover:bg-white'
                                                    "
                                                    @click="
                                                        form.budget_range =
                                                            budget
                                                    "
                                                >
                                                    {{ budget }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- STEP 03 / 03 FIELDS (Contexte & Objectifs) -->
                                    <div v-else class="mt-9 space-y-7">
                                        <div>
                                            <label
                                                for="contact-message"
                                                class="block text-[13px] font-medium tracking-[0.18em] text-[#4a5568] uppercase"
                                            >
                                                VOTRE CONTEXTE, VOS OBJECTIFS OU
                                                VOS DÉLAIS
                                            </label>
                                            <textarea
                                                id="contact-message"
                                                v-model="form.message"
                                                rows="4"
                                                required
                                                minlength="5"
                                                placeholder="Décrivez brièvement l'idée, le problème à résoudre ou les résultats attendus..."
                                                class="mt-3 w-full resize-none border-0 border-b border-slate-200 bg-transparent pb-3 text-[18.5px] leading-relaxed font-normal text-[#131b2e] placeholder-[#94a3b8] transition-colors outline-none focus:border-[#222d54]"
                                            />
                                            <p
                                                v-if="form.errors.message"
                                                class="mt-2 text-xs text-red-600"
                                            >
                                                {{ form.errors.message }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Bottom Action Footer inside the Card (Divider + "Continuer ↗" Button on Bottom-Right) -->
                                <div
                                    class="mt-14 border-t border-slate-200/75 pt-7"
                                >
                                    <div
                                        class="flex items-center justify-between gap-4"
                                    >
                                        <button
                                            v-if="currentStep > 1"
                                            type="button"
                                            class="inline-flex items-center gap-2 text-[16px] font-medium text-[#5a6578] transition-colors hover:text-[#131b2e]"
                                            @click="goBack"
                                        >
                                            <ArrowLeft class="size-4" />
                                            <span>Étape précédente</span>
                                        </button>
                                        <div v-else />

                                        <button
                                            type="submit"
                                            :disabled="form.processing"
                                            class="group inline-flex h-[54px] items-center justify-center gap-5 rounded-[18px] bg-[#222d54] px-8 text-[16.5px] font-medium text-white shadow-[0_14px_30px_-8px_rgba(24,34,70,0.45)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#2b396b] disabled:pointer-events-none disabled:opacity-60"
                                        >
                                            <span>
                                                {{
                                                    form.processing
                                                        ? 'Envoi en cours...'
                                                        : currentStep < 3
                                                          ? 'Continuer'
                                                          : 'Envoyer ma demande'
                                                }}
                                            </span>
                                            <ArrowUpRight
                                                class="size-4 text-white/90 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5"
                                            />
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </RevealOnScroll>
                </div>
            </div>
        </div>
    </section>
</template>

