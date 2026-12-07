<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import {
    Building2,
    Calendar,
    Eye,
    Inbox,
    Mail,
    MessageSquareText,
    Phone,
    Search,
    Trash2,
    Wallet,
} from '@lucide/vue';
import { computed, onUnmounted, ref, watch } from 'vue';
import { getInitials } from '@/Core/composables/useInitials';
import TablePagination, {
    type PaginatedResponse,
} from '@/Shared/Components/TablePagination.vue';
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
import { Spinner } from '@/Shared/ui/spinner';
import { dashboard } from '@/routes';
import {
    destroy as destroyMessage,
    index as messagesIndex,
    read as markMessageRead,
} from '@/routes/messages';

interface ContactMessageRow {
    id: number;
    full_name: string;
    email: string;
    company: string | null;
    phone: string | null;
    project_types: string[];
    budget_range: string | null;
    message: string;
    is_read: boolean;
    read_at: string | null;
    created_at: string | null;
}

interface MessagesStats {
    total: number;
    unread: number;
    read: number;
    latest_at: string | null;
}

type FilterTab = 'all' | 'unread' | 'read';

interface MessagesFilters {
    filter: FilterTab;
    search: string;
}

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Tableau de bord', href: dashboard() },
            { title: 'Messages', href: messagesIndex() },
        ],
    },
});

const props = defineProps<{
    messages: PaginatedResponse<ContactMessageRow>;
    stats: MessagesStats;
    filters: MessagesFilters;
}>();

const activeFilter = ref<FilterTab>(props.filters.filter ?? 'all');
const searchQuery = ref(props.filters.search ?? '');

let searchDebounce: ReturnType<typeof setTimeout> | null = null;

watch(
    () => props.filters,
    (next) => {
        activeFilter.value = next.filter ?? 'all';
        if (searchQuery.value !== (next.search ?? '')) {
            searchQuery.value = next.search ?? '';
        }
    },
    { deep: true },
);

function applyFilters(filter: FilterTab, search: string): void {
    const query: Record<string, string> = {};
    if (filter !== 'all') {
        query.filter = filter;
    }
    if (search.trim() !== '') {
        query.search = search.trim();
    }

    router.get(messagesIndex.url(), query, {
        preserveScroll: true,
        preserveState: true,
        replace: true,
    });
}

function selectFilter(filter: FilterTab): void {
    if (activeFilter.value === filter) {
        return;
    }
    activeFilter.value = filter;
    applyFilters(filter, searchQuery.value);
}

watch(searchQuery, (value) => {
    if (searchDebounce) {
        clearTimeout(searchDebounce);
    }

    if (value.trim() === (props.filters.search ?? '').trim()) {
        return;
    }

    searchDebounce = setTimeout(() => {
        applyFilters(activeFilter.value, value);
    }, 280);
});

onUnmounted(() => {
    if (searchDebounce) {
        clearTimeout(searchDebounce);
    }
});

const latestMessageDate = computed(
    () => props.stats.latest_at ?? 'Aucun message',
);

// =========================================================================
// Modal: Voir les détails d'un message
// =========================================================================
const selectedMessageId = ref<number | null>(null);

const selectedMessage = computed(
    () =>
        props.messages.data.find(
            (item) => item.id === selectedMessageId.value,
        ) ?? null,
);

const isDetailOpen = computed({
    get: () => selectedMessage.value !== null,
    set: (val: boolean) => {
        if (!val) {
            selectedMessageId.value = null;
        }
    },
});

function openMessage(message: ContactMessageRow): void {
    selectedMessageId.value = message.id;

    if (!message.is_read) {
        router.patch(
            markMessageRead.url(message.id),
            {},
            {
                preserveScroll: true,
                preserveState: true,
            },
        );
    }
}

// =========================================================================
// Modal: Confirmer la suppression d'un message
// =========================================================================
const messageToDelete = ref<ContactMessageRow | null>(null);
const isDeleting = ref(false);

const isDeleteOpen = computed({
    get: () => messageToDelete.value !== null,
    set: (val: boolean) => {
        if (!val) {
            messageToDelete.value = null;
        }
    },
});

function askDeleteMessage(message: ContactMessageRow): void {
    messageToDelete.value = message;
}

function confirmDeleteMessage(): void {
    if (!messageToDelete.value) {
        return;
    }

    const deletingId = messageToDelete.value.id;
    isDeleting.value = true;

    router.delete(destroyMessage.url(deletingId), {
        preserveScroll: true,
        onSuccess: () => {
            messageToDelete.value = null;
            if (selectedMessageId.value === deletingId) {
                selectedMessageId.value = null;
            }
        },
        onFinish: () => {
            isDeleting.value = false;
        },
    });
}
</script>

<template>
    <Head title="Admin · Messages" />

    <div class="flex h-full flex-1 flex-col gap-6 p-6">
        <!-- Page Header -->
        <div
            class="flex flex-col justify-between gap-4 rounded-2xl border border-sidebar-border/70 bg-card p-6 sm:flex-row sm:items-center"
        >
            <div class="flex items-start gap-4">
                <div
                    class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-[#131b2e] text-white dark:bg-[#364885]"
                >
                    <MessageSquareText class="size-5" />
                </div>
                <div>
                    <h1
                        class="text-xl font-semibold tracking-tight text-foreground"
                    >
                        Messages &amp; Demandes de contact
                    </h1>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Consultez les demandes envoyées depuis le formulaire de
                        contact du site vitrine et gérez votre boîte de
                        réception.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <Badge
                    v-if="stats.unread > 0"
                    class="rounded-full bg-[#364885] px-3 py-1 text-xs font-medium text-white"
                >
                    {{ stats.unread }} non lu(s)
                </Badge>
                <Badge
                    v-else
                    variant="secondary"
                    class="rounded-full px-3 py-1 text-xs font-medium"
                >
                    Tout est lu
                </Badge>
            </div>
        </div>

        <!-- Summary Strip -->
        <div class="grid gap-4 md:grid-cols-3">
            <div
                class="rounded-2xl border border-sidebar-border/70 bg-card p-5"
            >
                <div class="flex items-center justify-between">
                    <span
                        class="text-xs font-medium tracking-wider text-muted-foreground uppercase"
                    >
                        Total messages
                    </span>
                    <Inbox class="size-4 text-[#364885]" />
                </div>
                <p class="mt-2 text-2xl font-semibold text-foreground">
                    {{ stats.total }}
                </p>
            </div>

            <div
                class="rounded-2xl border border-sidebar-border/70 bg-card p-5"
            >
                <div class="flex items-center justify-between">
                    <span
                        class="text-xs font-medium tracking-wider text-muted-foreground uppercase"
                    >
                        Messages non lus
                    </span>
                    <Mail class="size-4 text-amber-600" />
                </div>
                <p
                    class="mt-2 text-2xl font-semibold"
                    :class="
                        stats.unread > 0
                            ? 'text-[#364885] dark:text-[#9eb4ff]'
                            : 'text-emerald-600'
                    "
                >
                    {{ stats.unread }}
                </p>
            </div>

            <div
                class="rounded-2xl border border-sidebar-border/70 bg-card p-5"
            >
                <div class="flex items-center justify-between">
                    <span
                        class="text-xs font-medium tracking-wider text-muted-foreground uppercase"
                    >
                        Dernière réception
                    </span>
                    <Calendar class="size-4 text-[#364885]" />
                </div>
                <p class="mt-2 truncate text-sm font-semibold text-foreground">
                    {{ latestMessageDate }}
                </p>
            </div>
        </div>

        <!-- Filter & Search Bar -->
        <div
            class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center"
        >
            <div
                class="inline-flex w-fit items-center gap-1 rounded-xl border border-sidebar-border/70 bg-card p-1"
            >
                <button
                    type="button"
                    class="rounded-lg px-3 py-1.5 text-xs font-medium transition-colors"
                    :class="
                        activeFilter === 'all'
                            ? 'bg-[#131b2e] text-white dark:bg-[#364885]'
                            : 'text-muted-foreground hover:text-foreground'
                    "
                    @click="selectFilter('all')"
                >
                    Tous ({{ stats.total }})
                </button>
                <button
                    type="button"
                    class="rounded-lg px-3 py-1.5 text-xs font-medium transition-colors"
                    :class="
                        activeFilter === 'unread'
                            ? 'bg-[#131b2e] text-white dark:bg-[#364885]'
                            : 'text-muted-foreground hover:text-foreground'
                    "
                    @click="selectFilter('unread')"
                >
                    Non lus ({{ stats.unread }})
                </button>
                <button
                    type="button"
                    class="rounded-lg px-3 py-1.5 text-xs font-medium transition-colors"
                    :class="
                        activeFilter === 'read'
                            ? 'bg-[#131b2e] text-white dark:bg-[#364885]'
                            : 'text-muted-foreground hover:text-foreground'
                    "
                    @click="selectFilter('read')"
                >
                    Lus ({{ stats.read }})
                </button>
            </div>

            <div class="relative w-full sm:w-80">
                <Search
                    class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                />
                <Input
                    v-model="searchQuery"
                    type="search"
                    placeholder="Rechercher par nom, e-mail, projet..."
                    class="h-10 rounded-xl pl-9 text-sm"
                />
            </div>
        </div>

        <!-- Messages Table (10 éléments / page) -->
        <div
            class="overflow-hidden rounded-2xl border border-sidebar-border/70 bg-card"
        >
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead
                        class="border-b border-sidebar-border/70 bg-muted/40 text-xs text-muted-foreground uppercase"
                    >
                        <tr>
                            <th class="px-6 py-3.5">Expéditeur</th>
                            <th class="px-6 py-3.5">Projet &amp; Budget</th>
                            <th class="px-6 py-3.5">Message</th>
                            <th class="px-6 py-3.5">Reçu le</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sidebar-border/60">
                        <tr v-if="messages.data.length === 0">
                            <td
                                colspan="5"
                                class="px-6 py-12 text-center text-sm text-muted-foreground"
                            >
                                {{
                                    stats.total === 0
                                        ? 'Aucun message reçu pour le moment.'
                                        : 'Aucun message ne correspond à votre filtre.'
                                }}
                            </td>
                        </tr>
                        <tr
                            v-for="item in messages.data"
                            :key="item.id"
                            class="cursor-pointer transition-colors hover:bg-muted/30"
                            :class="
                                !item.is_read
                                    ? 'bg-[#364885]/[0.04] dark:bg-[#364885]/10'
                                    : ''
                            "
                            @click="openMessage(item)"
                        >
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="flex size-9 shrink-0 items-center justify-center rounded-full text-xs font-semibold"
                                        :class="
                                            !item.is_read
                                                ? 'bg-[#364885] text-white'
                                                : 'bg-[#131b2e]/10 text-[#131b2e] dark:bg-[#364885]/30 dark:text-[#9eb4ff]'
                                        "
                                    >
                                        {{ getInitials(item.full_name) }}
                                    </span>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="truncate text-foreground"
                                                :class="
                                                    !item.is_read
                                                        ? 'font-semibold'
                                                        : 'font-medium'
                                                "
                                            >
                                                {{ item.full_name }}
                                            </span>
                                            <Badge
                                                v-if="!item.is_read"
                                                class="bg-[#364885] px-1.5 py-0 text-[10px] text-white"
                                            >
                                                Nouveau
                                            </Badge>
                                        </div>
                                        <p
                                            class="truncate text-xs text-muted-foreground"
                                        >
                                            {{ item.email }}
                                        </p>
                                        <p
                                            v-if="item.company || item.phone"
                                            class="mt-0.5 truncate text-[11px] text-muted-foreground/80"
                                        >
                                            {{
                                                [item.company, item.phone]
                                                    .filter(Boolean)
                                                    .join(' · ')
                                            }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-1.5">
                                    <Badge
                                        v-for="type in item.project_types.slice(
                                            0,
                                            2,
                                        )"
                                        :key="type"
                                        variant="secondary"
                                        class="text-[11px] font-normal"
                                    >
                                        {{ type }}
                                    </Badge>
                                    <Badge
                                        v-if="item.project_types.length > 2"
                                        variant="outline"
                                        class="text-[11px] font-normal"
                                    >
                                        +{{ item.project_types.length - 2 }}
                                    </Badge>
                                </div>
                                <p
                                    v-if="item.budget_range"
                                    class="mt-1.5 text-xs text-muted-foreground"
                                >
                                    {{ item.budget_range }}
                                </p>
                            </td>

                            <td class="max-w-xs px-6 py-4">
                                <p
                                    class="line-clamp-2 text-xs leading-relaxed text-muted-foreground"
                                >
                                    {{ item.message }}
                                </p>
                            </td>

                            <td
                                class="px-6 py-4 font-mono text-xs whitespace-nowrap text-muted-foreground"
                            >
                                {{ item.created_at ?? '—' }}
                            </td>

                            <td
                                class="px-6 py-4 text-right whitespace-nowrap"
                                @click.stop
                            >
                                <div
                                    class="inline-flex items-center justify-end gap-1"
                                >
                                    <Button
                                        type="button"
                                        variant="ghost"
                                        size="sm"
                                        class="rounded-lg text-muted-foreground hover:bg-muted hover:text-foreground"
                                        title="Voir le message"
                                        @click="openMessage(item)"
                                    >
                                        <Eye class="size-4" />
                                    </Button>

                                    <Button
                                        type="button"
                                        variant="ghost"
                                        size="sm"
                                        class="rounded-lg text-destructive/80 hover:bg-destructive/10 hover:text-destructive"
                                        title="Supprimer ce message"
                                        @click="askDeleteMessage(item)"
                                    >
                                        <Trash2 class="size-4" />
                                    </Button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <TablePagination
                :pagination="messages"
                item-label="message"
                item-label-plural="messages"
            />
        </div>

        <!-- Modal: Détail du message -->
        <Dialog v-model:open="isDetailOpen">
            <DialogContent class="sm:max-w-xl">
                <DialogHeader>
                    <div class="flex items-center gap-3">
                        <span
                            v-if="selectedMessage"
                            class="flex size-10 shrink-0 items-center justify-center rounded-full bg-[#131b2e] text-xs font-semibold text-white dark:bg-[#364885]"
                        >
                            {{ getInitials(selectedMessage.full_name) }}
                        </span>
                        <div>
                            <DialogTitle>
                                {{ selectedMessage?.full_name }}
                            </DialogTitle>
                            <DialogDescription>
                                Reçu le {{ selectedMessage?.created_at ?? '—' }}
                            </DialogDescription>
                        </div>
                    </div>
                </DialogHeader>

                <div v-if="selectedMessage" class="mt-2 space-y-5">
                    <!-- Contact Info Grid -->
                    <div
                        class="grid gap-3 rounded-xl border border-sidebar-border/70 bg-muted/30 p-4 text-sm sm:grid-cols-2"
                    >
                        <div class="flex items-start gap-2.5">
                            <Mail
                                class="mt-0.5 size-4 shrink-0 text-[#364885]"
                            />
                            <div class="min-w-0">
                                <p
                                    class="text-[11px] font-medium tracking-wider text-muted-foreground uppercase"
                                >
                                    E-mail
                                </p>
                                <a
                                    :href="`mailto:${selectedMessage.email}`"
                                    class="block truncate font-medium text-foreground hover:text-[#364885] hover:underline"
                                >
                                    {{ selectedMessage.email }}
                                </a>
                            </div>
                        </div>

                        <div
                            v-if="selectedMessage.phone"
                            class="flex items-start gap-2.5"
                        >
                            <Phone
                                class="mt-0.5 size-4 shrink-0 text-[#364885]"
                            />
                            <div class="min-w-0">
                                <p
                                    class="text-[11px] font-medium tracking-wider text-muted-foreground uppercase"
                                >
                                    Téléphone / WhatsApp
                                </p>
                                <a
                                    :href="`tel:${selectedMessage.phone}`"
                                    class="block truncate font-medium text-foreground hover:text-[#364885] hover:underline"
                                >
                                    {{ selectedMessage.phone }}
                                </a>
                            </div>
                        </div>

                        <div
                            v-if="selectedMessage.company"
                            class="flex items-start gap-2.5"
                        >
                            <Building2
                                class="mt-0.5 size-4 shrink-0 text-[#364885]"
                            />
                            <div class="min-w-0">
                                <p
                                    class="text-[11px] font-medium tracking-wider text-muted-foreground uppercase"
                                >
                                    Entreprise / Structure
                                </p>
                                <p class="truncate font-medium text-foreground">
                                    {{ selectedMessage.company }}
                                </p>
                            </div>
                        </div>

                        <div
                            v-if="selectedMessage.budget_range"
                            class="flex items-start gap-2.5"
                        >
                            <Wallet
                                class="mt-0.5 size-4 shrink-0 text-[#364885]"
                            />
                            <div class="min-w-0">
                                <p
                                    class="text-[11px] font-medium tracking-wider text-muted-foreground uppercase"
                                >
                                    Budget estimé
                                </p>
                                <p class="font-medium text-foreground">
                                    {{ selectedMessage.budget_range }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Project Types -->
                    <div>
                        <p
                            class="text-xs font-medium tracking-wider text-muted-foreground uppercase"
                        >
                            Volets sélectionnés
                        </p>
                        <div class="mt-2 flex flex-wrap gap-2">
                            <Badge
                                v-for="type in selectedMessage.project_types"
                                :key="type"
                                variant="secondary"
                                class="rounded-full px-3 py-1 text-xs"
                            >
                                {{ type }}
                            </Badge>
                        </div>
                    </div>

                    <!-- Full Message -->
                    <div>
                        <p
                            class="text-xs font-medium tracking-wider text-muted-foreground uppercase"
                        >
                            Message
                        </p>
                        <div
                            class="mt-2 max-h-60 overflow-y-auto rounded-xl border border-sidebar-border/70 bg-card p-4 text-sm leading-relaxed whitespace-pre-wrap text-foreground"
                        >
                            {{ selectedMessage.message }}
                        </div>
                    </div>
                </div>

                <DialogFooter class="mt-2 flex-wrap gap-2 sm:justify-between">
                    <Button
                        v-if="selectedMessage"
                        type="button"
                        variant="destructive"
                        class="rounded-xl"
                        @click="askDeleteMessage(selectedMessage)"
                    >
                        <Trash2 class="size-4" />
                        <span>Supprimer</span>
                    </Button>

                    <div class="flex items-center gap-2">
                        <Button
                            type="button"
                            variant="outline"
                            class="rounded-xl"
                            @click="isDetailOpen = false"
                        >
                            Fermer
                        </Button>
                        <Button
                            v-if="selectedMessage"
                            as="a"
                            :href="`mailto:${selectedMessage.email}?subject=${encodeURIComponent('Réponse à votre demande — KKS Technologies')}`"
                            class="rounded-xl bg-[#131b2e] text-white hover:bg-[#364885] dark:bg-[#364885] dark:hover:bg-[#465da8]"
                        >
                            <Mail class="size-4" />
                            <span>Répondre par e-mail</span>
                        </Button>
                    </div>
                </DialogFooter>
            </DialogContent>
        </Dialog>

        <!-- Modal: Confirmer suppression -->
        <Dialog v-model:open="isDeleteOpen">
            <DialogContent class="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle>Supprimer ce message ?</DialogTitle>
                    <DialogDescription>
                        Le message de
                        <strong>{{ messageToDelete?.full_name }}</strong> ({{
                            messageToDelete?.email
                        }}) sera définitivement supprimé du tableau de bord.
                    </DialogDescription>
                </DialogHeader>

                <DialogFooter class="pt-2">
                    <Button
                        type="button"
                        variant="outline"
                        class="rounded-xl"
                        @click="isDeleteOpen = false"
                    >
                        Annuler
                    </Button>
                    <Button
                        type="button"
                        variant="destructive"
                        class="rounded-xl"
                        :disabled="isDeleting"
                        @click="confirmDeleteMessage"
                    >
                        <Spinner v-if="isDeleting" />
                        <span>Supprimer définitivement</span>
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </div>
</template>
