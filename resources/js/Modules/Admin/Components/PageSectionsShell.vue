<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import {
    ArrowDown,
    ArrowUp,
    ExternalLink,
    FileText,
    FolderPlus,
    Layers,
    ListOrdered,
    Plus,
    Save,
    Trash2,
    Type,
    UserPlus,
} from '@lucide/vue';
import type { Component } from 'vue';
import { computed, reactive, ref, watch } from 'vue';
import ImageUploadField from '@/Modules/Admin/Components/ImageUploadField.vue';
import type {
    SiteSectionData,
    SiteSectionField,
    SiteSectionItem,
    SiteSectionItemEditableKey,
} from '@/Modules/Admin/types';
import { Badge } from '@/Shared/ui/badge';
import { Button } from '@/Shared/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/Shared/ui/dialog';
import { Input } from '@/Shared/ui/input';
import { Label } from '@/Shared/ui/label';
import { Spinner } from '@/Shared/ui/spinner';
import { update as updateSection } from '@/routes/admin/sections';

const props = defineProps<{
    pageSlug: string;
    pageTitle: string;
    pageDescription: string;
    publicUrl: string;
    publicUrlLabel: string;
    icon: Component;
    sections: SiteSectionData[];
}>();

const selectedId = ref<number | null>(props.sections[0]?.id ?? null);

const activeSection = computed<SiteSectionData | undefined>(
    () =>
        props.sections.find((s) => s.id === selectedId.value) ??
        props.sections[0],
);

const itemKeysOrder: SiteSectionItemEditableKey[] = [
    'subtitle',
    'title',
    'meta',
    'description',
    'points',
    'image',
];

const defaultItemLabels: Record<SiteSectionItemEditableKey, string> = {
    title: 'Titre',
    subtitle: 'Sous-titre',
    meta: 'Information complémentaire',
    description: 'Description',
    points: 'Points clés (1 par ligne)',
    image: 'Image',
};

function getItemEditableKeys(
    item: SiteSectionItem,
): SiteSectionItemEditableKey[] {
    return itemKeysOrder.filter((key) => item[key] !== undefined);
}

function getItemFieldLabel(
    item: SiteSectionItem,
    key: SiteSectionItemEditableKey,
): string {
    return item.labels?.[key] ?? defaultItemLabels[key];
}

function countSectionFields(section: SiteSectionData): number {
    const itemFields = section.items.reduce(
        (sum, item) => sum + getItemEditableKeys(item).length,
        0,
    );
    return section.fields.length + itemFields;
}

const totalEditableCount = computed(() =>
    props.sections.reduce((sum, s) => sum + countSectionFields(s), 0),
);

const totalItemsCount = computed(() =>
    props.sections.reduce((sum, s) => sum + s.items.length, 0),
);

function cloneFields(fields: SiteSectionField[]): SiteSectionField[] {
    return fields.map((f) => ({
        id: f.id,
        key: f.key,
        label: f.label,
        type: f.type,
        value: f.value ?? '',
    }));
}

function cloneItems(items: SiteSectionItem[]): SiteSectionItem[] {
    return items.map((item) => {
        const cloned: SiteSectionItem = {
            id: item.id,
            ...(item.labels ? { labels: { ...item.labels } } : {}),
        };
        for (const key of itemKeysOrder) {
            if (item[key] !== undefined) {
                cloned[key] = item[key] ?? '';
            }
        }
        return cloned;
    });
}

const editForm = useForm<{
    fields: SiteSectionField[];
    items: SiteSectionItem[];
}>({
    fields: [],
    items: [],
});

function syncEditForm(section: SiteSectionData | undefined): void {
    if (!section) {
        editForm.reset();
        return;
    }

    editForm.fields = cloneFields(section.fields ?? []);
    editForm.items = cloneItems(section.items ?? []);
    editForm.clearErrors();
    editForm.defaults();
}

watch(
    activeSection,
    (section) => {
        syncEditForm(section);
    },
    { immediate: true },
);

watch(
    () => props.sections,
    (nextSections) => {
        if (nextSections.length === 0) {
            selectedId.value = null;
            return;
        }

        const stillExists = nextSections.find((s) => s.id === selectedId.value);
        if (!stillExists) {
            selectedId.value = nextSections[0].id;
            syncEditForm(nextSections[0]);
        } else {
            syncEditForm(stillExists);
        }
    },
);

function selectSection(sectionId: number): void {
    selectedId.value = sectionId;
}

function saveActiveSection(): void {
    const current = activeSection.value;
    if (!current) {
        return;
    }

    editForm.put(updateSection.url(current.id), {
        preserveScroll: true,
    });
}

// =========================================================================
// Dynamic Items CRUD (Services, Équipe & Projets Réalisés) via Modal
// =========================================================================
const dynamicSection = computed<SiteSectionData | undefined>(() =>
    props.sections.find((s) => s.allow_add_items),
);

const isTeamDynamicSection = computed(
    () => dynamicSection.value?.section_key === 'team',
);

const isPortfolioDynamicSection = computed(
    () => dynamicSection.value?.section_key === 'portfolio',
);

const isActiveSectionTeam = computed(
    () => activeSection.value?.section_key === 'team',
);

const isActiveSectionPortfolio = computed(
    () => activeSection.value?.section_key === 'portfolio',
);

const isAddServiceOpen = ref(false);
const isAddTeamMemberOpen = ref(false);
const isAddPortfolioProjectOpen = ref(false);

const newServiceDraft = reactive({
    title: '',
    description: '',
    subtitle: '',
    meta: '',
    points: '',
    image: '/images/service-pc-kks.svg',
});

const newTeamMemberDraft = reactive({
    title: '',
    meta: '',
    subtitle: '',
    description: '',
    image: '/images/team-engineering.jpg',
});

const newPortfolioProjectDraft = reactive({
    title: '',
    category: 'WEB' as 'WEB' | 'MOBILE',
    sector: '',
    description: '',
    meta: '',
    image: '',
});

const portfolioBadgePreview = computed(() => {
    const sector = newPortfolioProjectDraft.sector.trim().toUpperCase();
    return sector
        ? `${newPortfolioProjectDraft.category} · ${sector}`
        : newPortfolioProjectDraft.category;
});

const nextDynamicNumber = computed(() => {
    const count = activeSection.value?.allow_add_items
        ? editForm.items.length
        : (dynamicSection.value?.items.length ?? 0);
    return String(count + 1).padStart(2, '0');
});

function openAddDynamicModal(): void {
    const target = dynamicSection.value;
    if (!target) {
        return;
    }

    if (activeSection.value?.id !== target.id) {
        selectedId.value = target.id;
        syncEditForm(target);
    }

    if (target.section_key === 'team') {
        newTeamMemberDraft.title = '';
        newTeamMemberDraft.meta = '';
        newTeamMemberDraft.subtitle = '';
        newTeamMemberDraft.description = '';
        newTeamMemberDraft.image = '/images/team-engineering.jpg';
        isAddTeamMemberOpen.value = true;
        return;
    }

    if (target.section_key === 'portfolio') {
        newPortfolioProjectDraft.title = '';
        newPortfolioProjectDraft.category = 'WEB';
        newPortfolioProjectDraft.sector = '';
        newPortfolioProjectDraft.description = '';
        newPortfolioProjectDraft.meta = '';
        newPortfolioProjectDraft.image = '';
        isAddPortfolioProjectOpen.value = true;
        return;
    }

    newServiceDraft.title = '';
    newServiceDraft.description = '';
    newServiceDraft.subtitle = '';
    newServiceDraft.meta = '';
    newServiceDraft.points = '';
    newServiceDraft.image = '/images/service-pc-kks.svg';
    isAddServiceOpen.value = true;
}

function submitAddService(): void {
    const current = activeSection.value;
    if (!current || !newServiceDraft.title.trim()) {
        return;
    }

    const id = `service-${Date.now()}-${Math.random().toString(36).slice(2, 6)}`;

    editForm.items.push({
        id,
        title: newServiceDraft.title.trim(),
        description: newServiceDraft.description.trim(),
        subtitle: newServiceDraft.subtitle.trim(),
        meta: newServiceDraft.meta.trim(),
        points: newServiceDraft.points.trim(),
        image: newServiceDraft.image.trim() || '/images/service-pc-kks.svg',
        labels: {
            title: 'Titre du service',
            description: 'Description',
            subtitle: 'Idéal pour — Cible',
            meta: 'Idéal pour — Précision',
            points: 'Points clés (1 par ligne)',
            image: 'Illustration / Image du service',
        },
    });

    editForm.put(updateSection.url(current.id), {
        preserveScroll: true,
        onSuccess: () => {
            isAddServiceOpen.value = false;
        },
        onError: () => {
            editForm.items.pop();
        },
    });
}

function submitAddTeamMember(): void {
    const current = activeSection.value;
    if (!current || !newTeamMemberDraft.title.trim()) {
        return;
    }

    const id = `member-${Date.now()}-${Math.random().toString(36).slice(2, 6)}`;

    editForm.items.push({
        id,
        title: newTeamMemberDraft.title.trim(),
        meta: newTeamMemberDraft.meta.trim(),
        subtitle: newTeamMemberDraft.subtitle.trim(),
        description: newTeamMemberDraft.description.trim(),
        image:
            newTeamMemberDraft.image.trim() || '/images/team-engineering.jpg',
        labels: {
            title: 'Nom complet / Pôle',
            meta: 'Badge rôle (optionnel)',
            subtitle: 'Fonction / Spécialité',
            description: 'Présentation',
            image: 'Photo du membre (format portrait)',
        },
    });

    editForm.put(updateSection.url(current.id), {
        preserveScroll: true,
        onSuccess: () => {
            isAddTeamMemberOpen.value = false;
        },
        onError: () => {
            editForm.items.pop();
        },
    });
}

function submitAddPortfolioProject(): void {
    const current = activeSection.value;
    if (!current || !newPortfolioProjectDraft.title.trim()) {
        return;
    }

    const id = `project-${Date.now()}-${Math.random().toString(36).slice(2, 6)}`;

    editForm.items.push({
        id,
        title: newPortfolioProjectDraft.title.trim(),
        subtitle: portfolioBadgePreview.value,
        description: newPortfolioProjectDraft.description.trim(),
        meta: newPortfolioProjectDraft.meta.trim(),
        image: newPortfolioProjectDraft.image.trim(),
        labels: {
            title: 'Nom du projet',
            subtitle: 'Badge catégorie (WEB · ... ou MOBILE · ...)',
            description: 'Défi / Contexte',
            meta: 'Résultat',
            image: 'Image personnalisée (optionnel)',
        },
    });

    editForm.put(updateSection.url(current.id), {
        preserveScroll: true,
        onSuccess: () => {
            isAddPortfolioProjectOpen.value = false;
        },
        onError: () => {
            editForm.items.pop();
        },
    });
}

function removeDynamicItem(index: number): void {
    if (editForm.items.length <= 1) {
        return;
    }
    editForm.items.splice(index, 1);
}

function moveDynamicItem(index: number, direction: -1 | 1): void {
    const target = index + direction;
    if (target < 0 || target >= editForm.items.length) {
        return;
    }
    const [moved] = editForm.items.splice(index, 1);
    editForm.items.splice(target, 0, moved);
}

function formatOrder(index: number): string {
    return String(index + 1).padStart(2, '0');
}

function formatCounter(index: number, total: number): string {
    return `${String(index + 1).padStart(2, '0')} / ${String(total).padStart(2, '0')}`;
}
</script>

<template>
    <div class="flex h-full flex-1 flex-col gap-6 p-6">
        <!-- Page Header -->
        <div
            class="flex flex-col justify-between gap-4 rounded-2xl border border-sidebar-border/70 bg-card p-6 sm:flex-row sm:items-center"
        >
            <div class="flex items-start gap-4">
                <div
                    class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-[#131b2e] text-white dark:bg-[#364885]"
                >
                    <component :is="icon" class="size-5" />
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h1
                            class="text-xl font-semibold tracking-tight text-foreground"
                        >
                            {{ pageTitle }}
                        </h1>
                        <Badge
                            variant="secondary"
                            class="font-mono text-[11px]"
                        >
                            {{ publicUrlLabel }}
                        </Badge>
                    </div>
                    <p class="mt-1 text-sm text-muted-foreground">
                        {{ pageDescription }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <Button
                    v-if="dynamicSection"
                    type="button"
                    size="sm"
                    class="rounded-xl bg-[#131b2e] text-white hover:bg-[#364885] dark:bg-[#364885] dark:hover:bg-[#465da8]"
                    @click="openAddDynamicModal"
                >
                    <UserPlus v-if="isTeamDynamicSection" class="size-4" />
                    <FolderPlus
                        v-else-if="isPortfolioDynamicSection"
                        class="size-4"
                    />
                    <Plus v-else class="size-4" />
                    <span>{{
                        isTeamDynamicSection
                            ? 'Ajouter un membre de l’équipe'
                            : isPortfolioDynamicSection
                              ? 'Ajouter un projet'
                              : 'Ajouter un service'
                    }}</span>
                </Button>

                <Button as-child variant="outline" size="sm" class="rounded-xl">
                    <a
                        :href="publicUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <ExternalLink class="size-4" />
                        <span>Voir la page</span>
                    </a>
                </Button>
            </div>
        </div>

        <!-- Summary Strip -->
        <div class="grid gap-4 sm:grid-cols-3">
            <div
                class="rounded-2xl border border-sidebar-border/70 bg-card p-4"
            >
                <div class="flex items-center justify-between">
                    <span
                        class="text-xs font-medium tracking-wider text-muted-foreground uppercase"
                    >
                        Sections
                    </span>
                    <Layers class="size-4 text-[#364885]" />
                </div>
                <p class="mt-1.5 text-2xl font-semibold text-foreground">
                    {{ sections.length }}
                </p>
            </div>

            <div
                class="rounded-2xl border border-sidebar-border/70 bg-card p-4"
            >
                <div class="flex items-center justify-between">
                    <span
                        class="text-xs font-medium tracking-wider text-muted-foreground uppercase"
                    >
                        Contenus modifiables
                    </span>
                    <Type class="size-4 text-[#364885]" />
                </div>
                <p class="mt-1.5 text-2xl font-semibold text-foreground">
                    {{ totalEditableCount }}
                </p>
            </div>

            <div
                class="rounded-2xl border border-sidebar-border/70 bg-card p-4"
            >
                <div class="flex items-center justify-between">
                    <span
                        class="text-xs font-medium tracking-wider text-muted-foreground uppercase"
                    >
                        Blocs / Éléments
                    </span>
                    <ListOrdered class="size-4 text-[#364885]" />
                </div>
                <p class="mt-1.5 text-2xl font-semibold text-foreground">
                    {{ totalItemsCount }}
                </p>
            </div>
        </div>

        <!-- Master / Detail Editor -->
        <div class="grid items-start gap-6 lg:grid-cols-[320px_1fr]">
            <!-- Left: Fixed Sections List -->
            <div
                class="flex flex-col gap-2 rounded-2xl border border-sidebar-border/70 bg-card p-3"
            >
                <div class="px-2 py-1.5">
                    <p
                        class="text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                    >
                        Sections de la page ({{ sections.length }})
                    </p>
                </div>

                <div
                    v-if="sections.length === 0"
                    class="rounded-xl border border-dashed border-sidebar-border p-6 text-center"
                >
                    <p class="text-sm font-medium text-foreground">
                        Aucune section disponible
                    </p>
                </div>

                <button
                    v-for="(section, index) in sections"
                    :key="section.id"
                    type="button"
                    @click="selectSection(section.id)"
                    class="flex w-full items-start gap-3 rounded-xl border p-2.5 text-left transition-all"
                    :class="
                        activeSection?.id === section.id
                            ? 'border-[#364885]/40 bg-[#364885]/8 text-foreground shadow-xs dark:border-[#9eb4ff]/40 dark:bg-[#364885]/25'
                            : 'border-transparent hover:bg-muted/60'
                    "
                >
                    <span
                        class="mt-0.5 flex size-7 shrink-0 items-center justify-center rounded-lg font-mono text-xs font-semibold"
                        :class="
                            activeSection?.id === section.id
                                ? 'bg-[#131b2e] text-white dark:bg-[#364885]'
                                : 'bg-muted text-muted-foreground'
                        "
                    >
                        {{ formatOrder(index) }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium">
                            {{ section.title }}
                        </p>
                        <p class="mt-0.5 text-[11px] text-muted-foreground">
                            <template v-if="section.allow_add_items">
                                <template v-if="section.section_key === 'team'">
                                    {{ section.items.length }} membre(s)
                                    d’équipe
                                </template>
                                <template
                                    v-else-if="
                                        section.section_key === 'portfolio'
                                    "
                                >
                                    {{ section.items.length }} projet(s) ·
                                    PROJET 01 à
                                    {{
                                        String(section.items.length).padStart(
                                            2,
                                            '0',
                                        )
                                    }}
                                </template>
                                <template v-else>
                                    {{ section.items.length }} service(s) ·
                                    01/{{
                                        String(section.items.length).padStart(
                                            2,
                                            '0',
                                        )
                                    }}
                                    à
                                    {{
                                        String(section.items.length).padStart(
                                            2,
                                            '0',
                                        )
                                    }}/{{
                                        String(section.items.length).padStart(
                                            2,
                                            '0',
                                        )
                                    }}
                                </template>
                            </template>
                            <template v-else>
                                {{ countSectionFields(section) }} contenu(s)
                                modifiable(s)
                            </template>
                        </p>
                    </div>
                </button>
            </div>

            <!-- Right: Active Section Editor -->
            <form
                v-if="activeSection"
                @submit.prevent="saveActiveSection"
                class="flex flex-col gap-6 rounded-2xl border border-sidebar-border/70 bg-card p-6"
            >
                <!-- Editor Top Bar -->
                <div
                    class="flex flex-wrap items-start justify-between gap-4 border-b border-sidebar-border/60 pb-5"
                >
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <Badge variant="secondary" class="gap-1.5">
                                <FileText class="size-3" />
                                <span>{{
                                    activeSection.allow_add_items
                                        ? isActiveSectionTeam
                                            ? `Équipe dynamique (${editForm.items.length} profil${editForm.items.length > 1 ? 's' : ''})`
                                            : isActiveSectionPortfolio
                                              ? `Projets dynamiques (PROJET 01 → PROJET ${String(editForm.items.length).padStart(2, '0')})`
                                              : `Services dynamiques (01/${String(editForm.items.length).padStart(2, '0')} → ${String(editForm.items.length).padStart(2, '0')}/${String(editForm.items.length).padStart(2, '0')})`
                                        : 'Textes & images dynamiques'
                                }}</span>
                            </Badge>
                            <Badge
                                v-if="editForm.isDirty"
                                variant="outline"
                                class="border-amber-500/40 bg-amber-500/10 text-amber-700 dark:text-amber-400"
                            >
                                Modifications non enregistrées
                            </Badge>
                        </div>
                        <h2
                            class="mt-2.5 text-lg font-semibold text-foreground"
                        >
                            {{ activeSection.title }}
                        </h2>
                        <p
                            v-if="activeSection.description"
                            class="mt-1 text-xs text-muted-foreground"
                        >
                            {{ activeSection.description }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <Button
                            v-if="editForm.isDirty"
                            type="button"
                            variant="outline"
                            size="sm"
                            class="rounded-xl"
                            @click="syncEditForm(activeSection)"
                        >
                            Annuler
                        </Button>
                        <Button
                            type="submit"
                            size="sm"
                            :disabled="editForm.processing || !editForm.isDirty"
                            class="rounded-xl bg-[#131b2e] text-white hover:bg-[#364885] dark:bg-[#364885] dark:hover:bg-[#465da8]"
                        >
                            <Spinner v-if="editForm.processing" />
                            <Save v-else class="size-4" />
                            <span>Enregistrer</span>
                        </Button>
                    </div>
                </div>

                <!-- Fields Block (Texts & Images) -->
                <div v-if="editForm.fields.length > 0" class="space-y-4">
                    <div>
                        <h3 class="text-sm font-semibold text-foreground">
                            Contenus principaux
                        </h3>
                        <p class="text-xs text-muted-foreground">
                            Modifiez les textes et images de cette section. Les
                            icônes et la mise en page restent fixes.
                        </p>
                    </div>

                    <div class="grid gap-4">
                        <div
                            v-for="field in editForm.fields"
                            :key="field.id"
                            class="grid gap-2 rounded-xl border border-sidebar-border/60 bg-background/50 p-4"
                        >
                            <Label
                                :for="`field-value-${field.id}`"
                                class="text-xs font-medium text-foreground"
                            >
                                {{ field.label }}
                            </Label>

                            <ImageUploadField
                                v-if="field.type === 'image'"
                                :id="`field-value-${field.id}`"
                                v-model="field.value"
                            />

                            <textarea
                                v-else-if="field.type === 'textarea'"
                                :id="`field-value-${field.id}`"
                                v-model="field.value"
                                rows="3"
                                placeholder="Saisissez le texte..."
                                class="flex w-full rounded-lg border border-input bg-background px-3 py-2 text-sm shadow-xs transition-colors placeholder:text-muted-foreground focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none"
                            />

                            <Input
                                v-else
                                :id="`field-value-${field.id}`"
                                v-model="field.value"
                                :type="
                                    field.type === 'email' ? 'email' : 'text'
                                "
                                placeholder="Saisissez le texte..."
                                class="h-10 rounded-lg text-sm"
                            />
                        </div>
                    </div>
                </div>

                <!-- Items Block -->
                <div
                    v-if="
                        editForm.items.length > 0 ||
                        activeSection.allow_add_items
                    "
                    class="space-y-4"
                >
                    <div
                        class="flex flex-wrap items-center justify-between gap-3"
                    >
                        <div>
                            <h3 class="text-sm font-semibold text-foreground">
                                {{
                                    activeSection.allow_add_items
                                        ? isActiveSectionTeam
                                            ? `Membres de l’équipe (${editForm.items.length})`
                                            : isActiveSectionPortfolio
                                              ? `Projets réalisés (${editForm.items.length})`
                                              : `Services affichés (${editForm.items.length})`
                                        : `Éléments de la section (${editForm.items.length})`
                                }}
                            </h3>
                            <p class="text-xs text-muted-foreground">
                                {{
                                    activeSection.allow_add_items
                                        ? isActiveSectionTeam
                                            ? 'Ajoutez, réordonnez ou modifiez les membres de L’Équipe KKS Technologies avec leur photo cadrée automatiquement.'
                                            : isActiveSectionPortfolio
                                              ? 'Ajoutez, réordonnez, modifiez ou supprimez vos projets réalisés : la numérotation PROJET 01, 02… et le compteur se mettent à jour automatiquement.'
                                              : 'Ajoutez, réordonnez ou modifiez vos services : la numérotation 01/04, 01/05… se met à jour automatiquement.'
                                        : 'Modifiez les textes et images de chaque élément. Les icônes et la structure restent fixes.'
                                }}
                            </p>
                        </div>

                        <Button
                            v-if="activeSection.allow_add_items"
                            type="button"
                            size="sm"
                            variant="outline"
                            class="rounded-xl"
                            @click="openAddDynamicModal"
                        >
                            <UserPlus
                                v-if="isActiveSectionTeam"
                                class="size-4"
                            />
                            <FolderPlus
                                v-else-if="isActiveSectionPortfolio"
                                class="size-4"
                            />
                            <Plus v-else class="size-4" />
                            <span>{{
                                isActiveSectionTeam
                                    ? 'Ajouter un membre de l’équipe'
                                    : isActiveSectionPortfolio
                                      ? 'Ajouter un projet'
                                      : 'Ajouter un service'
                            }}</span>
                        </Button>
                    </div>

                    <div class="space-y-4">
                        <div
                            v-for="(item, idx) in editForm.items"
                            :key="item.id"
                            class="space-y-3.5 rounded-xl border border-sidebar-border/70 bg-background/60 p-4"
                        >
                            <div
                                class="flex items-center justify-between gap-2"
                            >
                                <div class="flex items-center gap-2.5">
                                    <span
                                        class="inline-flex h-6 items-center justify-center rounded-md bg-[#131b2e]/10 px-2 font-mono text-[11px] font-semibold text-[#131b2e] dark:bg-[#364885]/30 dark:text-[#9eb4ff]"
                                    >
                                        {{
                                            activeSection.allow_add_items
                                                ? isActiveSectionPortfolio
                                                    ? `PROJET ${formatOrder(idx)}`
                                                    : formatCounter(
                                                          idx,
                                                          editForm.items.length,
                                                      )
                                                : formatOrder(idx)
                                        }}
                                    </span>
                                    <span
                                        class="text-xs font-semibold text-foreground"
                                    >
                                        {{
                                            item.title ||
                                            `Élément ${formatOrder(idx)}`
                                        }}
                                    </span>
                                </div>

                                <div
                                    v-if="activeSection.allow_add_items"
                                    class="flex items-center gap-1"
                                >
                                    <button
                                        type="button"
                                        :disabled="idx === 0"
                                        @click="moveDynamicItem(idx, -1)"
                                        class="rounded-lg p-1.5 text-muted-foreground transition-colors hover:bg-muted hover:text-foreground disabled:pointer-events-none disabled:opacity-30"
                                        :title="
                                            isActiveSectionTeam
                                                ? 'Monter ce membre'
                                                : isActiveSectionPortfolio
                                                  ? 'Monter ce projet'
                                                  : 'Monter ce service'
                                        "
                                    >
                                        <ArrowUp class="size-3.5" />
                                    </button>
                                    <button
                                        type="button"
                                        :disabled="
                                            idx === editForm.items.length - 1
                                        "
                                        @click="moveDynamicItem(idx, 1)"
                                        class="rounded-lg p-1.5 text-muted-foreground transition-colors hover:bg-muted hover:text-foreground disabled:pointer-events-none disabled:opacity-30"
                                        :title="
                                            isActiveSectionTeam
                                                ? 'Descendre ce membre'
                                                : isActiveSectionPortfolio
                                                  ? 'Descendre ce projet'
                                                  : 'Descendre ce service'
                                        "
                                    >
                                        <ArrowDown class="size-3.5" />
                                    </button>
                                    <button
                                        type="button"
                                        :disabled="editForm.items.length <= 1"
                                        @click="removeDynamicItem(idx)"
                                        class="rounded-lg p-1.5 text-destructive/80 transition-colors hover:bg-destructive/10 hover:text-destructive disabled:pointer-events-none disabled:opacity-30"
                                        :title="
                                            isActiveSectionTeam
                                                ? 'Supprimer ce membre'
                                                : isActiveSectionPortfolio
                                                  ? 'Supprimer ce projet'
                                                  : 'Supprimer ce service'
                                        "
                                    >
                                        <Trash2 class="size-3.5" />
                                    </button>
                                </div>
                            </div>

                            <div class="grid gap-3 md:grid-cols-2">
                                <template
                                    v-for="itemKey in getItemEditableKeys(item)"
                                    :key="`${item.id}-${itemKey}`"
                                >
                                    <div
                                        class="grid gap-1.5"
                                        :class="
                                            itemKey === 'description' ||
                                            itemKey === 'points' ||
                                            itemKey === 'image'
                                                ? 'md:col-span-2'
                                                : ''
                                        "
                                    >
                                        <Label
                                            :for="`item-${itemKey}-${item.id}`"
                                            class="text-xs"
                                        >
                                            {{
                                                getItemFieldLabel(item, itemKey)
                                            }}
                                        </Label>

                                        <ImageUploadField
                                            v-if="itemKey === 'image'"
                                            :id="`item-image-${item.id}`"
                                            :model-value="item.image ?? ''"
                                            :preview-variant="
                                                isActiveSectionTeam
                                                    ? 'portrait'
                                                    : 'landscape'
                                            "
                                            :allow-clear="
                                                activeSection.section_key ===
                                                'portfolio'
                                            "
                                            @update:model-value="
                                                (val) => {
                                                    item.image = val;
                                                }
                                            "
                                        />

                                        <textarea
                                            v-else-if="
                                                itemKey === 'description' ||
                                                itemKey === 'points'
                                            "
                                            :id="`item-${itemKey}-${item.id}`"
                                            v-model="item[itemKey]"
                                            :rows="itemKey === 'points' ? 4 : 2"
                                            placeholder="Saisissez le texte..."
                                            class="flex w-full rounded-lg border border-input bg-background px-3 py-2 text-sm shadow-xs transition-colors placeholder:text-muted-foreground focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none"
                                        />

                                        <Input
                                            v-else
                                            :id="`item-${itemKey}-${item.id}`"
                                            v-model="item[itemKey]"
                                            type="text"
                                            placeholder="Saisissez le texte..."
                                            class="h-9 rounded-lg text-sm"
                                        />
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bottom Save Bar -->
                <div
                    class="flex flex-wrap items-center justify-between gap-3 border-t border-sidebar-border/60 pt-5"
                >
                    <p class="text-xs text-muted-foreground">
                        Les icônes et animations du site sont préservées
                        automatiquement.
                    </p>

                    <div class="flex items-center gap-2.5">
                        <Button
                            v-if="editForm.isDirty"
                            type="button"
                            variant="ghost"
                            size="sm"
                            class="rounded-xl"
                            @click="syncEditForm(activeSection)"
                        >
                            Annuler
                        </Button>
                        <Button
                            type="submit"
                            size="sm"
                            :disabled="editForm.processing || !editForm.isDirty"
                            class="rounded-xl bg-[#131b2e] text-white hover:bg-[#364885] dark:bg-[#364885] dark:hover:bg-[#465da8]"
                        >
                            <Spinner v-if="editForm.processing" />
                            <Save v-else class="size-4" />
                            <span>Enregistrer les modifications</span>
                        </Button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Modal: Ajouter un service (01/N -> 01/N+1) -->
        <Dialog v-model:open="isAddServiceOpen">
            <DialogContent class="max-h-[90vh] overflow-y-auto sm:max-w-xl">
                <DialogHeader>
                    <DialogTitle>
                        Ajouter un service ({{ nextDynamicNumber }} /
                        {{ nextDynamicNumber }})
                    </DialogTitle>
                    <DialogDescription>
                        Renseignez les textes et l’image du nouveau service. La
                        numérotation passera automatiquement à
                        <strong>01 / {{ nextDynamicNumber }}</strong> →
                        <strong
                            >{{ nextDynamicNumber }} /
                            {{ nextDynamicNumber }}</strong
                        >
                        sur les pages Accueil et Services.
                    </DialogDescription>
                </DialogHeader>

                <form @submit.prevent="submitAddService" class="mt-2 space-y-4">
                    <div class="grid gap-1.5">
                        <Label for="modal-service-title" class="text-xs">
                            Titre du service
                        </Label>
                        <Input
                            id="modal-service-title"
                            v-model="newServiceDraft.title"
                            required
                            placeholder="Ex. Intelligence Artificielle & Data"
                            class="h-10 rounded-xl text-sm"
                        />
                    </div>

                    <div class="grid gap-1.5">
                        <Label for="modal-service-description" class="text-xs">
                            Description
                        </Label>
                        <textarea
                            id="modal-service-description"
                            v-model="newServiceDraft.description"
                            required
                            rows="3"
                            placeholder="Décrivez la valeur apportée par ce service..."
                            class="flex w-full rounded-xl border border-input bg-background px-3 py-2 text-sm shadow-xs transition-colors placeholder:text-muted-foreground focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none"
                        />
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div class="grid gap-1.5">
                            <Label for="modal-service-subtitle" class="text-xs">
                                Idéal pour — Cible
                            </Label>
                            <Input
                                id="modal-service-subtitle"
                                v-model="newServiceDraft.subtitle"
                                placeholder="Ex. Entreprises et institutions"
                                class="h-9 rounded-xl text-sm"
                            />
                        </div>

                        <div class="grid gap-1.5">
                            <Label for="modal-service-meta" class="text-xs">
                                Idéal pour — Précision
                            </Label>
                            <Input
                                id="modal-service-meta"
                                v-model="newServiceDraft.meta"
                                placeholder="Ex. Périmètre défini après cadrage"
                                class="h-9 rounded-xl text-sm"
                            />
                        </div>
                    </div>

                    <div class="grid gap-1.5">
                        <Label for="modal-service-points" class="text-xs">
                            Points clés (1 par ligne)
                        </Label>
                        <textarea
                            id="modal-service-points"
                            v-model="newServiceDraft.points"
                            rows="3"
                            placeholder="Point clé 01&#10;Point clé 02&#10;Point clé 03"
                            class="flex w-full rounded-xl border border-input bg-background px-3 py-2 text-sm shadow-xs transition-colors placeholder:text-muted-foreground focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none"
                        />
                    </div>

                    <div class="grid gap-1.5">
                        <Label for="modal-service-image" class="text-xs">
                            Illustration / Image du service
                        </Label>
                        <ImageUploadField
                            id="modal-service-image"
                            v-model="newServiceDraft.image"
                        />
                    </div>

                    <DialogFooter class="pt-2">
                        <Button
                            type="button"
                            variant="outline"
                            class="rounded-xl"
                            @click="isAddServiceOpen = false"
                        >
                            Annuler
                        </Button>
                        <Button
                            type="submit"
                            :disabled="
                                editForm.processing ||
                                !newServiceDraft.title.trim()
                            "
                            class="rounded-xl bg-[#131b2e] text-white hover:bg-[#364885] dark:bg-[#364885] dark:hover:bg-[#465da8]"
                        >
                            <Spinner v-if="editForm.processing" />
                            <Plus v-else class="size-4" />
                            <span>Ajouter le service</span>
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>

        <!-- Modal: Ajouter un membre de l'équipe -->
        <Dialog v-model:open="isAddTeamMemberOpen">
            <DialogContent class="max-h-[90vh] overflow-y-auto sm:max-w-xl">
                <DialogHeader>
                    <DialogTitle>
                        Ajouter un membre de l’équipe ({{ nextDynamicNumber }} /
                        {{ nextDynamicNumber }})
                    </DialogTitle>
                    <DialogDescription>
                        Ajoutez un nouveau profil à
                        <strong>L’Équipe KKS Technologies</strong>. La photo
                        sera cadrée automatiquement dans le carrousel de la page
                        À propos.
                    </DialogDescription>
                </DialogHeader>

                <form
                    @submit.prevent="submitAddTeamMember"
                    class="mt-2 space-y-4"
                >
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div class="grid gap-1.5">
                            <Label for="modal-team-title" class="text-xs">
                                Nom complet / Pôle
                            </Label>
                            <Input
                                id="modal-team-title"
                                v-model="newTeamMemberDraft.title"
                                required
                                placeholder="Ex. Awa Koné"
                                class="h-10 rounded-xl text-sm"
                            />
                        </div>

                        <div class="grid gap-1.5">
                            <Label for="modal-team-meta" class="text-xs">
                                Badge rôle (optionnel)
                            </Label>
                            <Input
                                id="modal-team-meta"
                                v-model="newTeamMemberDraft.meta"
                                placeholder="Ex. DIRECTRICE TECHNIQUE"
                                class="h-10 rounded-xl text-sm"
                            />
                        </div>
                    </div>

                    <div class="grid gap-1.5">
                        <Label for="modal-team-subtitle" class="text-xs">
                            Fonction / Spécialité
                        </Label>
                        <Input
                            id="modal-team-subtitle"
                            v-model="newTeamMemberDraft.subtitle"
                            required
                            placeholder="Ex. Architecture logicielle, Web & Mobile"
                            class="h-10 rounded-xl text-sm"
                        />
                    </div>

                    <div class="grid gap-1.5">
                        <Label for="modal-team-description" class="text-xs">
                            Présentation
                        </Label>
                        <textarea
                            id="modal-team-description"
                            v-model="newTeamMemberDraft.description"
                            rows="3"
                            placeholder="Présentez le rôle, le parcours ou l’expertise du membre..."
                            class="flex w-full rounded-xl border border-input bg-background px-3 py-2 text-sm shadow-xs transition-colors placeholder:text-muted-foreground focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none"
                        />
                    </div>

                    <div class="grid gap-1.5">
                        <Label for="modal-team-image" class="text-xs">
                            Photo du membre (format portrait recommandé)
                        </Label>
                        <ImageUploadField
                            id="modal-team-image"
                            v-model="newTeamMemberDraft.image"
                            preview-variant="portrait"
                        />
                        <p class="text-[11px] text-muted-foreground">
                            Cadrage automatique centré sur le haut du portrait
                            (formats JPG, PNG ou WebP, max 5 Mo).
                        </p>
                    </div>

                    <DialogFooter class="pt-2">
                        <Button
                            type="button"
                            variant="outline"
                            class="rounded-xl"
                            @click="isAddTeamMemberOpen = false"
                        >
                            Annuler
                        </Button>
                        <Button
                            type="submit"
                            :disabled="
                                editForm.processing ||
                                !newTeamMemberDraft.title.trim()
                            "
                            class="rounded-xl bg-[#131b2e] text-white hover:bg-[#364885] dark:bg-[#364885] dark:hover:bg-[#465da8]"
                        >
                            <Spinner v-if="editForm.processing" />
                            <UserPlus v-else class="size-4" />
                            <span>Ajouter le membre</span>
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>

        <!-- Modal: Ajouter un projet réalisé (Portfolio) -->
        <Dialog v-model:open="isAddPortfolioProjectOpen">
            <DialogContent class="max-h-[90vh] overflow-y-auto sm:max-w-xl">
                <DialogHeader>
                    <DialogTitle>
                        Ajouter un projet réalisé (PROJET
                        {{ nextDynamicNumber }})
                    </DialogTitle>
                    <DialogDescription>
                        Renseignez les informations du nouveau projet. Il
                        apparaîtra automatiquement dans le portfolio
                        <strong>/realisations</strong> et dans l’aperçu de la
                        page d’accueil.
                    </DialogDescription>
                </DialogHeader>

                <form
                    @submit.prevent="submitAddPortfolioProject"
                    class="mt-2 space-y-4"
                >
                    <div class="grid gap-1.5">
                        <Label for="modal-project-title" class="text-xs">
                            Nom du projet
                        </Label>
                        <Input
                            id="modal-project-title"
                            v-model="newPortfolioProjectDraft.title"
                            required
                            placeholder="Ex. KKS Pay"
                            class="h-10 rounded-xl text-sm"
                        />
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div class="grid gap-1.5">
                            <Label class="text-xs">Catégorie (filtre)</Label>
                            <div class="grid grid-cols-2 gap-2">
                                <button
                                    type="button"
                                    class="h-9 rounded-xl border text-xs font-medium transition-colors"
                                    :class="
                                        newPortfolioProjectDraft.category ===
                                        'WEB'
                                            ? 'border-[#131b2e] bg-[#131b2e] text-white dark:border-[#364885] dark:bg-[#364885]'
                                            : 'border-input bg-background text-muted-foreground hover:bg-muted'
                                    "
                                    @click="
                                        newPortfolioProjectDraft.category =
                                            'WEB'
                                    "
                                >
                                    Web
                                </button>
                                <button
                                    type="button"
                                    class="h-9 rounded-xl border text-xs font-medium transition-colors"
                                    :class="
                                        newPortfolioProjectDraft.category ===
                                        'MOBILE'
                                            ? 'border-[#131b2e] bg-[#131b2e] text-white dark:border-[#364885] dark:bg-[#364885]'
                                            : 'border-input bg-background text-muted-foreground hover:bg-muted'
                                    "
                                    @click="
                                        newPortfolioProjectDraft.category =
                                            'MOBILE'
                                    "
                                >
                                    Mobile
                                </button>
                            </div>
                        </div>

                        <div class="grid gap-1.5">
                            <Label for="modal-project-sector" class="text-xs">
                                Secteur / Domaine
                            </Label>
                            <Input
                                id="modal-project-sector"
                                v-model="newPortfolioProjectDraft.sector"
                                placeholder="Ex. FINTECH, SANTÉ, TRANSPORT"
                                class="h-9 rounded-xl text-sm"
                            />
                        </div>
                    </div>

                    <p class="text-[11px] text-muted-foreground">
                        Badge affiché :
                        <span class="font-mono font-medium text-foreground">
                            {{ portfolioBadgePreview }}
                        </span>
                    </p>

                    <div class="grid gap-1.5">
                        <Label for="modal-project-description" class="text-xs">
                            Défi / Contexte
                        </Label>
                        <textarea
                            id="modal-project-description"
                            v-model="newPortfolioProjectDraft.description"
                            required
                            rows="3"
                            placeholder="Quel besoin ou problème initial ce projet résout-il ?"
                            class="flex w-full rounded-xl border border-input bg-background px-3 py-2 text-sm shadow-xs transition-colors placeholder:text-muted-foreground focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none"
                        />
                    </div>

                    <div class="grid gap-1.5">
                        <Label for="modal-project-meta" class="text-xs">
                            Résultat
                        </Label>
                        <textarea
                            id="modal-project-meta"
                            v-model="newPortfolioProjectDraft.meta"
                            required
                            rows="2"
                            placeholder="Quel impact concret ou bénéfice a été obtenu ?"
                            class="flex w-full rounded-xl border border-input bg-background px-3 py-2 text-sm shadow-xs transition-colors placeholder:text-muted-foreground focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none"
                        />
                    </div>

                    <div class="grid gap-1.5">
                        <Label for="modal-project-image" class="text-xs">
                            Image / Visuel du projet (optionnel)
                        </Label>
                        <ImageUploadField
                            id="modal-project-image"
                            v-model="newPortfolioProjectDraft.image"
                            allow-clear
                        />
                        <p class="text-[11px] text-muted-foreground">
                            Importez une capture ou maquette (JPG, PNG, WebP ou
                            SVG, max 5 Mo). Si laissé vide, une carte visuelle
                            KKS est générée automatiquement.
                        </p>
                    </div>

                    <DialogFooter class="pt-2">
                        <Button
                            type="button"
                            variant="outline"
                            class="rounded-xl"
                            @click="isAddPortfolioProjectOpen = false"
                        >
                            Annuler
                        </Button>
                        <Button
                            type="submit"
                            :disabled="
                                editForm.processing ||
                                !newPortfolioProjectDraft.title.trim()
                            "
                            class="rounded-xl bg-[#131b2e] text-white hover:bg-[#364885] dark:bg-[#364885] dark:hover:bg-[#465da8]"
                        >
                            <Spinner v-if="editForm.processing" />
                            <FolderPlus v-else class="size-4" />
                            <span>Ajouter le projet</span>
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    </div>
</template>
