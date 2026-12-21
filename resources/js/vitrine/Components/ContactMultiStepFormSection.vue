<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import {
    ArrowUpRight,
    CheckCircle2,
    ChevronDown,
    Minus,
    Plus,
    X,
} from '@lucide/vue';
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
const formEmail = computed(() => field('email', siteConfig.contact.email));

const currentStep = ref<1 | 2 | 3>(1);
const showOptionalInfo = ref(false);
const showPrivacyModal = ref(false);
const isSubmitted = ref(false);
const submittedName = ref('');
const submittedWhatsappUrl = ref(siteConfig.contact.whatsappHref);
const step2Error = ref('');

const selectedService = ref('');
const selectedTimeline = ref('');
const consentAccepted = ref(false);

const form = useForm({
    full_name: '',
    email: '',
    company: '',
    phone: '',
    project_types: [] as string[],
    timeline: '',
    budget_range: '',
    message: '',
});

const serviceOptions = [
    'Site web / Plateforme',
    'Application mobile',
    'Application métier / SaaS',
    'Consulting IT & Audit',
    'Accompagnement & Support',
    'Autre besoin numérique',
] as const;

const timelineOptions = [
    'Dès que possible',
    '1 à 3 mois',
    '3 à 6 mois',
    'À définir ensemble',
] as const;

const budgetOptions = [
    'Moins de 500 000 FCFA',
    '500 000 — 1,5 M FCFA',
    '1,5 — 3 M FCFA',
    '3 — 5 M FCFA',
    'Plus de 5 M FCFA',
    'À définir ensemble',
] as const;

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
            rightTag: itemText('step-2', 'meta', 'VOTRE PROJET'),
            eyebrow: itemText('step-2', 'subtitle', 'CADRONS VOTRE BESOIN'),
            title: itemText(
                'step-2',
                'title',
                'Quel projet souhaitez-vous faire avancer ?',
            ),
        };
    }
    return {
        num: '03',
        rightTag: itemText('step-3', 'meta', 'NOUS SOMMES CURIEUX'),
        eyebrow: itemText('step-3', 'subtitle', 'UNE DERNIÈRE CHOSE'),
        title: itemText(
            'step-3',
            'title',
            'Racontez-nous ce que vous avez en tête.',
        ),
    };
});

function selectTimeline(option: string) {
    selectedTimeline.value = selectedTimeline.value === option ? '' : option;
}

function selectBudget(option: string) {
    form.budget_range = option;
}

function buildPrefilledWhatsappUrl(): string {
    const digits = siteConfig.contact.phoneDisplay.replace(/\D/g, '');
    const lines = [
        'Bonjour KKS Technologies,',
        '',
        `Nom : ${form.full_name.trim()}`,
        `E-mail : ${form.email.trim()}`,
    ];

    if (form.company.trim()) {
        lines.push(`Entreprise : ${form.company.trim()}`);
    }
    if (form.phone.trim()) {
        lines.push(`Téléphone : ${form.phone.trim()}`);
    }
    if (selectedService.value) {
        lines.push(`Type de projet : ${selectedService.value}`);
    }
    if (selectedTimeline.value) {
        lines.push(`Échéance souhaitée : ${selectedTimeline.value}`);
    }
    if (form.budget_range) {
        lines.push(`Budget envisagé : ${form.budget_range}`);
    }
    if (form.message.trim()) {
        lines.push('', `Message : ${form.message.trim()}`);
    }

    const encoded = encodeURIComponent(lines.join('\n'));
    return `https://wa.me/${digits}?text=${encoded}`;
}

function handleNextOrSubmit() {
    step2Error.value = '';

    if (currentStep.value === 1) {
        currentStep.value = 2;
        return;
    }

    if (currentStep.value === 2) {
        if (!selectedService.value) {
            step2Error.value = 'Veuillez sélectionner un type de projet.';
            return;
        }
        currentStep.value = 3;
        return;
    }

    form.project_types = selectedService.value ? [selectedService.value] : [];
    form.timeline = selectedTimeline.value;

    const whatsappUrl = buildPrefilledWhatsappUrl();
    const customerName = form.full_name.trim();

    form.post('/contact', {
        preserveScroll: true,
        onSuccess: () => {
            submittedName.value = customerName;
            submittedWhatsappUrl.value = whatsappUrl;
            isSubmitted.value = true;
            if (typeof window !== 'undefined') {
                window.open(whatsappUrl, '_blank', 'noopener,noreferrer');
            }
            form.reset();
            selectedService.value = '';
            selectedTimeline.value = '';
            consentAccepted.value = false;
        },
        onError: (errors) => {
            if (
                errors.full_name ||
                errors.email ||
                errors.company ||
                errors.phone
            ) {
                currentStep.value = 1;
            } else if (
                errors.project_types ||
                errors.timeline ||
                errors.budget_range
            ) {
                currentStep.value = 2;
            }
        },
    });
}

function goBack() {
    step2Error.value = '';
    if (currentStep.value === 3) {
        currentStep.value = 2;
    } else if (currentStep.value === 2) {
        currentStep.value = 1;
    }
}

function resetWizard() {
    isSubmitted.value = false;
    submittedName.value = '';
    submittedWhatsappUrl.value = siteConfig.contact.whatsappHref;
    currentStep.value = 1;
    selectedService.value = '';
    selectedTimeline.value = '';
    consentAccepted.value = false;
    step2Error.value = '';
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
        class="relative flex min-h-[calc(100vh-40px)] items-center overflow-hidden bg-[#edf1f8] py-10 sm:py-12 lg:py-14"
    >
        <!-- Subtle Dot-Matrix Texture in Background -->
        <div
            class="pointer-events-none absolute inset-0 bg-[radial-gradient(#283669_1px,transparent_1px)] [mask-image:radial-gradient(ellipse_at_center,black_30%,transparent_80%)] [background-size:16px_16px] opacity-[0.09]"
        />

        <div
            class="relative z-10 mx-auto w-full max-w-[1380px] px-6 sm:px-10 lg:px-12"
        >
            <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
                <!-- LEFT COLUMN: Availability Pill + "Parlons de votre projet." + Email + Reassurance -->
                <div
                    class="flex flex-col justify-between lg:col-span-5 lg:min-h-[440px]"
                >
                    <RevealOnScroll :duration="1350">
                        <div
                            class="inline-flex items-center gap-2.5 rounded-full border border-slate-300/75 bg-white/55 px-4 py-2 backdrop-blur-xs"
                        >
                            <span class="size-2 rounded-full bg-[#364885]" />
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

                    <RevealOnScroll
                        :delay="150"
                        :duration="1450"
                        class="mt-8 lg:mt-auto"
                    >
                        <p
                            class="text-[13px] font-medium tracking-[0.22em] text-[#364885] uppercase"
                        >
                            {{ field('eyebrow', 'VOTRE PROJET') }}
                        </p>

                        <h2
                            class="mt-3 text-[40px] leading-[1.03] font-normal tracking-[-0.035em] sm:text-[48px] lg:text-[54px]"
                        >
                            <span class="block text-[#131b2e]">
                                {{ field('title_line_1', 'Parlons de') }}
                            </span>
                            <span class="block text-[#273566]">
                                {{ field('title_line_2', 'votre projet.') }}
                            </span>
                        </h2>

                        <div class="mt-5">
                            <a
                                :href="`mailto:${formEmail}`"
                                class="text-[20.5px] font-medium tracking-[-0.015em] text-[#131b2e] transition-colors hover:text-[#364885] sm:text-[23px]"
                            >
                                {{ formEmail }}
                            </a>
                        </div>

                        <p
                            class="mt-4 max-w-[395px] text-[16.5px] leading-[1.6] font-normal text-[#5a6578] sm:text-[17.5px]"
                        >
                            {{
                                field(
                                    'description',
                                    'Trois étapes, deux minutes. Nous étudions chaque demande avec attention et revenons vers vous sous 24h ouvrées.',
                                )
                            }}
                        </p>

                        <p
                            class="mt-6 text-[12.5px] font-medium tracking-[0.2em] text-[#6c7a96] uppercase"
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
                    class="scroll-mt-4 sm:scroll-mt-6 lg:col-span-7"
                >
                    <RevealOnScroll :delay="200" :duration="1500">
                        <div
                            class="relative ml-auto flex min-h-[420px] max-w-[660px] flex-col justify-between rounded-[28px] border border-white/95 bg-white p-5 shadow-[0_24px_65px_-20px_rgba(19,27,46,0.09)] sm:min-h-[440px] sm:p-7"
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
                                    class="text-[13px] font-semibold tracking-[0.2em] text-[#5665bd] uppercase"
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
                                    class="mt-3 max-w-[440px] text-[17px] leading-[1.6] text-[#5a6578]"
                                >
                                    Votre demande a bien été transmise à notre
                                    équipe. Si WhatsApp ne s’est pas ouvert
                                    automatiquement, cliquez ci-dessous pour
                                    poursuivre l’échange.
                                </p>

                                <div
                                    class="mt-8 flex flex-wrap items-center justify-center gap-4"
                                >
                                    <a
                                        :href="submittedWhatsappUrl"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex h-[52px] items-center justify-center gap-3 rounded-[16px] bg-[#222d54] px-7 text-[15.5px] font-medium text-white shadow-[0_12px_28px_-8px_rgba(24,34,70,0.45)] transition hover:-translate-y-0.5 hover:bg-[#2b396b]"
                                    >
                                        <span>Ouvrir sur WhatsApp</span>
                                        <ArrowUpRight class="size-4" />
                                    </a>

                                    <button
                                        type="button"
                                        class="inline-flex h-[52px] items-center justify-center rounded-[16px] border border-slate-200 px-6 text-[15.5px] font-medium text-[#131b2e] transition hover:bg-slate-50"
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
                                    <!-- Top Step Header Row: "01 / 03" on left | Tag on right -->
                                    <div
                                        class="flex items-center justify-between border-b border-slate-200/80 pb-3"
                                    >
                                        <div
                                            class="text-[13.5px] tracking-[0.06em]"
                                        >
                                            <span
                                                class="font-semibold text-[#1e2a56]"
                                            >
                                                {{ stepMeta.num }}
                                            </span>
                                            <span class="mx-1 text-[#94a3b8]">
                                                /
                                            </span>
                                            <span class="text-[#8a95a8]">
                                                03
                                            </span>
                                        </div>

                                        <span
                                            class="text-[11px] font-medium tracking-[0.14em] text-[#6472c2] uppercase"
                                        >
                                            {{ stepMeta.rightTag }}
                                        </span>
                                    </div>

                                    <!-- Step Eyebrow & Question Title -->
                                    <div class="mt-4">
                                        <p
                                            class="text-[11px] font-semibold tracking-[0.15em] text-[#5665bd] uppercase"
                                        >
                                            {{ stepMeta.eyebrow }}
                                        </p>

                                        <h3
                                            class="mt-1.5 max-w-[500px] text-[24px] leading-[1.12] font-normal tracking-[-0.03em] text-[#131b2e] sm:text-[28px] lg:text-[30px]"
                                        >
                                            {{ stepMeta.title }}
                                        </h3>
                                    </div>

                                    <!-- =========================================
                                         STEP 01 / 03 — QUI ÊTES-VOUS ?
                                         ========================================= -->
                                    <div v-if="currentStep === 1" class="mt-5">
                                        <div
                                            class="grid gap-5 sm:grid-cols-2 sm:gap-7"
                                        >
                                            <!-- NOM ET PRÉNOM -->
                                            <div>
                                                <label
                                                    for="contact-fullname"
                                                    class="block text-[11px] font-semibold tracking-[0.14em] text-[#64748b] uppercase"
                                                >
                                                    NOM ET PRÉNOM
                                                </label>
                                                <input
                                                    id="contact-fullname"
                                                    v-model="form.full_name"
                                                    type="text"
                                                    required
                                                    placeholder="Votre nom"
                                                    class="mt-2 w-full border-0 border-b border-slate-200 bg-transparent pb-2.5 text-[16.5px] font-normal text-[#131b2e] placeholder-[#94a3b8] transition-colors outline-none focus:border-[#222d54]"
                                                />
                                                <p
                                                    v-if="form.errors.full_name"
                                                    class="mt-1.5 text-xs text-red-600"
                                                >
                                                    {{ form.errors.full_name }}
                                                </p>
                                            </div>

                                            <!-- E-MAIL PROFESSIONNEL -->
                                            <div>
                                                <label
                                                    for="contact-email"
                                                    class="block text-[11px] font-semibold tracking-[0.14em] text-[#64748b] uppercase"
                                                >
                                                    E-MAIL PROFESSIONNEL
                                                </label>
                                                <input
                                                    id="contact-email"
                                                    v-model="form.email"
                                                    type="email"
                                                    required
                                                    placeholder="vous@entreprise.ci"
                                                    class="mt-2 w-full border-0 border-b border-slate-200 bg-transparent pb-2.5 text-[16.5px] font-normal text-[#131b2e] placeholder-[#94a3b8] transition-colors outline-none focus:border-[#222d54]"
                                                />
                                                <p
                                                    v-if="form.errors.email"
                                                    class="mt-1.5 text-xs text-red-600"
                                                >
                                                    {{ form.errors.email }}
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Accordion Row: "Ajouter des informations  FACULTATIF  +" -->
                                        <div
                                            class="mt-5 border-y border-slate-200/80"
                                        >
                                            <button
                                                type="button"
                                                class="flex w-full items-center justify-between py-3 text-left transition-colors hover:text-[#364885]"
                                                :aria-expanded="
                                                    showOptionalInfo
                                                "
                                                @click="
                                                    showOptionalInfo =
                                                        !showOptionalInfo
                                                "
                                            >
                                                <div
                                                    class="flex items-center gap-2.5"
                                                >
                                                    <span
                                                        class="text-[14px] font-medium text-[#1e2a56]"
                                                    >
                                                        Ajouter des informations
                                                    </span>
                                                    <span
                                                        class="text-[10.5px] font-medium tracking-[0.14em] text-[#7b8798] uppercase"
                                                    >
                                                        FACULTATIF
                                                    </span>
                                                </div>

                                                <Plus
                                                    v-if="!showOptionalInfo"
                                                    class="size-4 text-[#364885]"
                                                />
                                                <Minus
                                                    v-else
                                                    class="size-4 text-[#364885]"
                                                />
                                            </button>

                                            <!-- Expandable Optional Fields -->
                                            <div
                                                v-if="showOptionalInfo"
                                                class="grid gap-5 pt-1 pb-4 sm:grid-cols-2 sm:gap-7"
                                            >
                                                <div>
                                                    <label
                                                        for="contact-company"
                                                        class="block text-[11px] font-semibold tracking-[0.14em] text-[#64748b] uppercase"
                                                    >
                                                        ENTREPRISE / STRUCTURE
                                                    </label>
                                                    <input
                                                        id="contact-company"
                                                        v-model="form.company"
                                                        type="text"
                                                        placeholder="Nom de votre organisation"
                                                        class="mt-2 w-full border-0 border-b border-slate-200 bg-transparent pb-2 text-[16px] text-[#131b2e] placeholder-[#94a3b8] transition-colors outline-none focus:border-[#222d54]"
                                                    />
                                                </div>

                                                <div>
                                                    <label
                                                        for="contact-phone"
                                                        class="block text-[11px] font-semibold tracking-[0.14em] text-[#64748b] uppercase"
                                                    >
                                                        TÉLÉPHONE / WHATSAPP
                                                    </label>
                                                    <input
                                                        id="contact-phone"
                                                        v-model="form.phone"
                                                        type="tel"
                                                        placeholder="+225 / +33 ..."
                                                        class="mt-2 w-full border-0 border-b border-slate-200 bg-transparent pb-2 text-[16px] text-[#131b2e] placeholder-[#94a3b8] transition-colors outline-none focus:border-[#222d54]"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- =========================================
                                         STEP 02 / 03 — VOTRE PROJET
                                         ========================================= -->
                                    <div
                                        v-else-if="currentStep === 2"
                                        class="mt-4 space-y-3.5"
                                    >
                                        <!-- TYPE DE PROJET (Select Dropdown) -->
                                        <div>
                                            <label
                                                for="contact-service"
                                                class="block text-[11px] font-semibold tracking-[0.14em] text-[#64748b] uppercase"
                                            >
                                                TYPE DE PROJET
                                            </label>
                                            <div class="relative mt-1.5">
                                                <select
                                                    id="contact-service"
                                                    v-model="selectedService"
                                                    required
                                                    class="w-full cursor-pointer appearance-none border-0 border-b border-slate-200 bg-transparent py-2 pr-10 text-[16.5px] font-normal transition-colors outline-none focus:border-[#222d54]"
                                                    :class="
                                                        selectedService
                                                            ? 'text-[#131b2e]'
                                                            : 'text-[#1e293b]'
                                                    "
                                                >
                                                    <option value="" disabled>
                                                        Sélectionnez un service
                                                    </option>
                                                    <option
                                                        v-for="service in serviceOptions"
                                                        :key="service"
                                                        :value="service"
                                                        class="text-[#131b2e]"
                                                    >
                                                        {{ service }}
                                                    </option>
                                                </select>
                                                <ChevronDown
                                                    class="pointer-events-none absolute top-1/2 right-1 size-5 -translate-y-1/2 text-[#131b2e]"
                                                />
                                            </div>
                                            <p
                                                v-if="
                                                    step2Error ||
                                                    form.errors.project_types
                                                "
                                                class="mt-1.5 text-xs text-red-600"
                                            >
                                                {{
                                                    step2Error ||
                                                    form.errors.project_types
                                                }}
                                            </p>
                                        </div>

                                        <!-- ÉCHÉANCE SOUHAITÉE · facultatif (2x2 Radio Cards) -->
                                        <div>
                                            <p
                                                class="text-[11px] font-semibold tracking-[0.14em] text-[#64748b] uppercase"
                                            >
                                                ÉCHÉANCE SOUHAITÉE
                                                <span
                                                    class="ml-1 font-normal tracking-normal text-[#94a3b8] normal-case"
                                                >
                                                    · facultatif
                                                </span>
                                            </p>
                                            <div
                                                role="radiogroup"
                                                aria-label="Échéance souhaitée"
                                                class="mt-2.5 grid gap-2.5 sm:grid-cols-2"
                                            >
                                                <button
                                                    v-for="option in timelineOptions"
                                                    :key="option"
                                                    type="button"
                                                    role="radio"
                                                    :aria-checked="
                                                        selectedTimeline ===
                                                        option
                                                    "
                                                    class="flex items-center justify-between gap-3 rounded-[12px] border px-4 py-2.5 text-left text-[14px] font-medium transition-all duration-200"
                                                    :class="
                                                        selectedTimeline ===
                                                        option
                                                            ? 'border-[#222d54] bg-[#222d54] text-white shadow-[0_10px_24px_-10px_rgba(34,45,84,0.45)]'
                                                            : 'border-[#dce3f0] bg-[#f4f7fc] text-[#131b2e] hover:border-[#b7c4e0] hover:bg-[#edf2fa]'
                                                    "
                                                    @click="
                                                        selectTimeline(option)
                                                    "
                                                >
                                                    <span>{{ option }}</span>
                                                    <span
                                                        class="flex size-3.5 shrink-0 items-center justify-center rounded-full border transition-colors"
                                                        :class="
                                                            selectedTimeline ===
                                                            option
                                                                ? 'border-white bg-white'
                                                                : 'border-[#5665bd] bg-transparent'
                                                        "
                                                    >
                                                        <span
                                                            v-if="
                                                                selectedTimeline ===
                                                                option
                                                            "
                                                            class="size-1.5 rounded-full bg-[#222d54]"
                                                        />
                                                    </span>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- BUDGET ENVISAGÉ (3x2 Radio Cards) -->
                                        <div>
                                            <p
                                                class="text-[11px] font-semibold tracking-[0.14em] text-[#64748b] uppercase"
                                            >
                                                BUDGET ENVISAGÉ
                                            </p>
                                            <div
                                                role="radiogroup"
                                                aria-label="Budget envisagé"
                                                class="mt-2.5 grid gap-2.5 sm:grid-cols-2 lg:grid-cols-3"
                                            >
                                                <button
                                                    v-for="budget in budgetOptions"
                                                    :key="budget"
                                                    type="button"
                                                    role="radio"
                                                    :aria-checked="
                                                        form.budget_range ===
                                                        budget
                                                    "
                                                    class="flex items-center justify-between gap-1.5 rounded-[12px] border px-3 py-2.5 text-left text-[11.5px] font-medium tracking-[-0.01em] transition-all duration-200 xl:text-[12px]"
                                                    :class="
                                                        form.budget_range ===
                                                        budget
                                                            ? 'border-[#222d54] bg-[#222d54] text-white shadow-[0_10px_24px_-10px_rgba(34,45,84,0.45)]'
                                                            : 'border-[#dce3f0] bg-[#f4f7fc] text-[#131b2e] hover:border-[#b7c4e0] hover:bg-[#edf2fa]'
                                                    "
                                                    @click="
                                                        selectBudget(budget)
                                                    "
                                                >
                                                    <span
                                                        class="leading-none whitespace-nowrap"
                                                    >
                                                        {{ budget }}
                                                    </span>
                                                    <span
                                                        class="flex size-3.5 shrink-0 items-center justify-center rounded-full border transition-colors"
                                                        :class="
                                                            form.budget_range ===
                                                            budget
                                                                ? 'border-white bg-white'
                                                                : 'border-[#5665bd] bg-transparent'
                                                        "
                                                    >
                                                        <span
                                                            v-if="
                                                                form.budget_range ===
                                                                budget
                                                            "
                                                            class="size-1.5 rounded-full bg-[#222d54]"
                                                        />
                                                    </span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- =========================================
                                         STEP 03 / 03 — NOUS SOMMES CURIEUX
                                         ========================================= -->
                                    <div v-else class="mt-4">
                                        <div>
                                            <label
                                                for="contact-message"
                                                class="block text-[11px] font-semibold tracking-[0.14em] text-[#64748b] uppercase"
                                            >
                                                VOTRE MESSAGE
                                                <span
                                                    class="ml-1 font-normal tracking-normal text-[#94a3b8] normal-case"
                                                >
                                                    · facultatif
                                                </span>
                                            </label>
                                            <textarea
                                                id="contact-message"
                                                v-model="form.message"
                                                rows="3"
                                                placeholder="Le contexte, votre objectif, le principal défi à résoudre..."
                                                class="mt-2 min-h-[84px] w-full resize-y border-0 border-b border-slate-200 bg-transparent pb-2 text-[16px] leading-relaxed font-normal text-[#131b2e] placeholder-[#94a3b8] transition-colors outline-none focus:border-[#222d54]"
                                            />
                                            <p
                                                v-if="form.errors.message"
                                                class="mt-1.5 text-xs text-red-600"
                                            >
                                                {{ form.errors.message }}
                                            </p>
                                        </div>

                                        <!-- Consent Checkbox Card -->
                                        <div class="mt-3.5">
                                            <label
                                                for="contact-consent"
                                                class="flex cursor-pointer items-center gap-3 rounded-[14px] border px-4 py-2.5 transition-all duration-200"
                                                :class="
                                                    consentAccepted
                                                        ? 'border-[#222d54] bg-[#222d54] text-white shadow-[0_10px_24px_-10px_rgba(34,45,84,0.45)]'
                                                        : 'border-[#dce3f0] bg-[#f4f7fc] text-[#1e293b] hover:border-[#b7c4e0]'
                                                "
                                            >
                                                <input
                                                    id="contact-consent"
                                                    v-model="consentAccepted"
                                                    type="checkbox"
                                                    required
                                                    class="size-4 shrink-0 cursor-pointer rounded border-slate-300 accent-[#364885]"
                                                />
                                                <span
                                                    class="text-[13.5px] leading-snug font-normal"
                                                >
                                                    J’accepte que mes
                                                    informations soient
                                                    utilisées pour répondre à ma
                                                    demande et transmises via
                                                    WhatsApp.
                                                </span>
                                            </label>

                                            <p
                                                class="mt-2 text-[12px] text-[#64748b]"
                                            >
                                                Données traitées conformément à
                                                notre
                                                <button
                                                    type="button"
                                                    class="font-medium text-[#364885] underline-offset-2 transition-colors hover:text-[#222d54] hover:underline"
                                                    @click="
                                                        showPrivacyModal = true
                                                    "
                                                >
                                                    politique de confidentialité
                                                </button>
                                                .
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Bottom Action Footer inside the Card -->
                                <div
                                    class="mt-5 border-t border-slate-200/80 pt-3.5"
                                >
                                    <div
                                        class="flex items-center justify-between gap-4"
                                    >
                                        <button
                                            v-if="currentStep > 1"
                                            type="button"
                                            class="text-[14.5px] font-normal text-[#64748b] transition-colors hover:text-[#131b2e]"
                                            @click="goBack"
                                        >
                                            Retour
                                        </button>
                                        <div v-else />

                                        <button
                                            type="submit"
                                            :disabled="form.processing"
                                            class="group inline-flex h-[44px] items-center justify-center gap-4 rounded-[14px] bg-[#222d54] px-6 text-[14.5px] font-medium text-white shadow-[0_14px_30px_-8px_rgba(24,34,70,0.45)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#2b396b] disabled:pointer-events-none disabled:opacity-60"
                                        >
                                            <span>
                                                {{
                                                    form.processing
                                                        ? 'Envoi en cours...'
                                                        : currentStep < 3
                                                          ? 'Continuer'
                                                          : 'Continuer sur WhatsApp'
                                                }}
                                            </span>

                                            <!-- Arrow icon on Steps 1 & 2 -->
                                            <ArrowUpRight
                                                v-if="currentStep < 3"
                                                class="size-4 text-white/90 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5"
                                            />

                                            <!-- WhatsApp icon on Step 3 -->
                                            <svg
                                                v-else
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                class="size-4.5 text-white/95 transition-transform duration-200 group-hover:scale-105"
                                                aria-hidden="true"
                                            >
                                                <path
                                                    d="M3 21l1.65-3.8a9 9 0 1 1 3.4 2.9L3 21"
                                                />
                                                <path
                                                    d="M9 10a.5.5 0 0 0 1 0V9a.5.5 0 0 0-1 0v1a5 5 0 0 0 5 5h1a.5.5 0 0 0 0-1h-1a.5.5 0 0 0 0 1"
                                                />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </RevealOnScroll>
                </div>
            </div>
        </div>

        <!-- Privacy Policy Modal -->
        <Teleport to="body">
            <div
                v-if="showPrivacyModal"
                class="fixed inset-0 z-50 flex items-center justify-center bg-[#131b2e]/50 p-4 backdrop-blur-xs"
                role="dialog"
                aria-modal="true"
                aria-labelledby="privacy-modal-title"
                @click.self="showPrivacyModal = false"
            >
                <div
                    class="relative w-full max-w-lg rounded-[28px] bg-white p-8 shadow-2xl"
                >
                    <button
                        type="button"
                        aria-label="Fermer"
                        class="absolute top-5 right-5 flex size-9 items-center justify-center rounded-full text-[#64748b] transition hover:bg-slate-100 hover:text-[#131b2e]"
                        @click="showPrivacyModal = false"
                    >
                        <X class="size-4" />
                    </button>

                    <p
                        class="text-[11.5px] font-semibold tracking-[0.16em] text-[#5665bd] uppercase"
                    >
                        CONFIDENTIALITÉ
                    </p>
                    <h4
                        id="privacy-modal-title"
                        class="mt-2 text-[24px] font-normal tracking-[-0.02em] text-[#131b2e]"
                    >
                        Politique de confidentialité
                    </h4>
                    <div
                        class="mt-4 space-y-3 text-[14.5px] leading-relaxed text-[#5a6578]"
                    >
                        <p>
                            Les informations recueillies via ce formulaire
                            (nom, adresse e-mail, coordonnées facultatives et
                            éléments de cadrage de votre projet) sont utilisées
                            exclusivement par KKS Technologies afin de répondre
                            à votre demande et préparer un premier échange.
                        </p>
                        <p>
                            Vos données ne sont jamais revendues à des tiers.
                            Vous pouvez demander leur modification ou leur
                            suppression à tout moment en écrivant à
                            <a
                                :href="`mailto:${formEmail}`"
                                class="font-medium text-[#222d54] underline"
                            >
                                {{ formEmail }}
                            </a>
                            .
                        </p>
                    </div>
                    <div class="mt-6 flex justify-end">
                        <button
                            type="button"
                            class="inline-flex h-[44px] items-center justify-center rounded-[12px] bg-[#222d54] px-6 text-[14.5px] font-medium text-white transition hover:bg-[#2b396b]"
                            @click="showPrivacyModal = false"
                        >
                            Compris
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>
    </section>
</template>
