<script setup lang="ts">
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { ShieldCheck, Trash2, UserPlus, Users } from '@lucide/vue';
import { computed, ref } from 'vue';
import { getInitials } from '@/Core/composables/useInitials';
import InputError from '@/Shared/Components/InputError.vue';
import PasswordInput from '@/Shared/Components/PasswordInput.vue';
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
import { Label } from '@/Shared/ui/label';
import { Spinner } from '@/Shared/ui/spinner';
import { dashboard } from '@/routes';
import {
    destroy as destroyUser,
    index as usersIndex,
    store as storeUser,
} from '@/routes/users';

interface AdminUserRow {
    id: number;
    name: string;
    email: string;
    is_verified: boolean;
    is_current: boolean;
    created_at: string | null;
}

interface UsersStats {
    total: number;
    active: number;
}

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Tableau de bord', href: dashboard() },
            { title: 'Utilisateurs', href: usersIndex() },
        ],
    },
});

defineProps<{
    users: PaginatedResponse<AdminUserRow>;
    stats: UsersStats;
}>();

const page = usePage();
const currentUserEmail = computed(() => page.props.auth.user?.email ?? '');

// =========================================================================
// Modal: Ajouter un utilisateur (Nom, Email, Mot de passe)
// =========================================================================
const isCreateOpen = ref(false);

const createForm = useForm({
    name: '',
    email: '',
    password: '',
});

function openCreateModal(): void {
    createForm.reset();
    createForm.clearErrors();
    isCreateOpen.value = true;
}

function submitCreateUser(): void {
    createForm.post(storeUser.url(), {
        preserveScroll: true,
        onSuccess: () => {
            isCreateOpen.value = false;
            createForm.reset();
        },
    });
}

// =========================================================================
// Modal: Confirmer la suppression d'un utilisateur
// =========================================================================
const userToDelete = ref<AdminUserRow | null>(null);
const isDeleting = ref(false);

const isDeleteOpen = computed({
    get: () => userToDelete.value !== null,
    set: (val: boolean) => {
        if (!val) {
            userToDelete.value = null;
        }
    },
});

function askDeleteUser(user: AdminUserRow): void {
    if (user.is_current) {
        return;
    }
    userToDelete.value = user;
}

function confirmDeleteUser(): void {
    if (!userToDelete.value) {
        return;
    }

    isDeleting.value = true;
    router.delete(destroyUser.url(userToDelete.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            userToDelete.value = null;
        },
        onFinish: () => {
            isDeleting.value = false;
        },
    });
}
</script>

<template>
    <Head title="Admin · Utilisateurs" />

    <div class="flex h-full flex-1 flex-col gap-6 p-6">
        <!-- Page Header -->
        <div
            class="flex flex-col justify-between gap-4 rounded-2xl border border-sidebar-border/70 bg-card p-6 sm:flex-row sm:items-center"
        >
            <div class="flex items-start gap-4">
                <div
                    class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-[#131b2e] text-white dark:bg-[#364885]"
                >
                    <Users class="size-5" />
                </div>
                <div>
                    <h1
                        class="text-xl font-semibold tracking-tight text-foreground"
                    >
                        Utilisateurs &amp; Accès Dashboard
                    </h1>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Ajoutez ou gérez les comptes autorisés à se connecter au
                        tableau de bord KKS Technologies.
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <Button
                    type="button"
                    size="sm"
                    class="rounded-xl bg-[#131b2e] text-white hover:bg-[#364885] dark:bg-[#364885] dark:hover:bg-[#465da8]"
                    @click="openCreateModal"
                >
                    <UserPlus class="size-4" />
                    <span>Ajouter un utilisateur</span>
                </Button>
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
                        Total utilisateurs
                    </span>
                    <Users class="size-4 text-[#364885]" />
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
                        Accès dashboard actifs
                    </span>
                    <ShieldCheck class="size-4 text-emerald-600" />
                </div>
                <p class="mt-2 text-2xl font-semibold text-emerald-600">
                    {{ stats.active }}
                </p>
            </div>

            <div
                class="rounded-2xl border border-sidebar-border/70 bg-card p-5"
            >
                <div class="flex items-center justify-between">
                    <span
                        class="text-xs font-medium tracking-wider text-muted-foreground uppercase"
                    >
                        Compte connecté
                    </span>
                    <span class="size-2 rounded-full bg-emerald-500" />
                </div>
                <p class="mt-2 truncate text-sm font-semibold text-foreground">
                    {{ currentUserEmail }}
                </p>
            </div>
        </div>

        <!-- Users Table -->
        <div
            class="overflow-hidden rounded-2xl border border-sidebar-border/70 bg-card"
        >
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead
                        class="border-b border-sidebar-border/70 bg-muted/40 text-xs text-muted-foreground uppercase"
                    >
                        <tr>
                            <th class="px-6 py-3.5">Utilisateur</th>
                            <th class="px-6 py-3.5">Adresse e-mail</th>
                            <th class="px-6 py-3.5">Accès</th>
                            <th class="px-6 py-3.5">Ajouté le</th>
                            <th class="px-6 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sidebar-border/60">
                        <tr v-if="users.data.length === 0">
                            <td
                                colspan="5"
                                class="px-6 py-10 text-center text-sm text-muted-foreground"
                            >
                                Aucun utilisateur enregistré pour le moment.
                            </td>
                        </tr>
                        <tr
                            v-for="user in users.data"
                            :key="user.id"
                            class="transition-colors hover:bg-muted/30"
                        >
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#131b2e]/10 text-xs font-semibold text-[#131b2e] dark:bg-[#364885]/30 dark:text-[#9eb4ff]"
                                    >
                                        {{ getInitials(user.name) }}
                                    </span>
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="font-medium text-foreground"
                                        >
                                            {{ user.name }}
                                        </span>
                                        <Badge
                                            v-if="user.is_current"
                                            variant="secondary"
                                            class="text-[11px]"
                                        >
                                            Vous
                                        </Badge>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-muted-foreground">
                                {{ user.email }}
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    v-if="user.is_verified"
                                    class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/10 px-2.5 py-0.5 text-xs font-medium text-emerald-600 dark:text-emerald-400"
                                >
                                    <span
                                        class="size-1.5 rounded-full bg-emerald-500"
                                    />
                                    <span>Accès dashboard</span>
                                </span>
                                <span
                                    v-else
                                    class="inline-flex items-center rounded-full bg-amber-500/10 px-2.5 py-0.5 text-xs font-medium text-amber-600"
                                >
                                    En attente
                                </span>
                            </td>
                            <td
                                class="px-6 py-4 font-mono text-xs text-muted-foreground"
                            >
                                {{ user.created_at ?? '—' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <Button
                                    v-if="!user.is_current"
                                    type="button"
                                    variant="ghost"
                                    size="sm"
                                    class="rounded-lg text-destructive/80 hover:bg-destructive/10 hover:text-destructive"
                                    title="Supprimer cet utilisateur"
                                    @click="askDeleteUser(user)"
                                >
                                    <Trash2 class="size-4" />
                                </Button>
                                <span
                                    v-else
                                    class="text-xs text-muted-foreground"
                                >
                                    —
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <TablePagination
                :pagination="users"
                item-label="utilisateur"
                item-label-plural="utilisateurs"
            />
        </div>

        <!-- Modal: Ajouter un utilisateur -->
        <Dialog v-model:open="isCreateOpen">
            <DialogContent class="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle>Ajouter un utilisateur</DialogTitle>
                    <DialogDescription>
                        Créez un nouveau compte avec accès immédiat au tableau
                        de bord.
                    </DialogDescription>
                </DialogHeader>

                <form
                    @submit.prevent="submitCreateUser"
                    class="mt-2 space-y-4"
                >
                    <div class="grid gap-1.5">
                        <Label for="new-user-name" class="text-xs">Nom</Label>
                        <Input
                            id="new-user-name"
                            v-model="createForm.name"
                            type="text"
                            required
                            autocomplete="name"
                            placeholder="Ex. Jean Kouassi"
                            class="h-10 rounded-xl text-sm"
                        />
                        <InputError :message="createForm.errors.name" />
                    </div>

                    <div class="grid gap-1.5">
                        <Label for="new-user-email" class="text-xs">
                            Adresse e-mail
                        </Label>
                        <Input
                            id="new-user-email"
                            v-model="createForm.email"
                            type="email"
                            required
                            autocomplete="email"
                            placeholder="nom@kks-technologies.com"
                            class="h-10 rounded-xl text-sm"
                        />
                        <InputError :message="createForm.errors.email" />
                    </div>

                    <div class="grid gap-1.5">
                        <Label for="new-user-password" class="text-xs">
                            Mot de passe
                        </Label>
                        <PasswordInput
                            id="new-user-password"
                            v-model="createForm.password"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Minimum 8 caractères"
                            class="h-10 rounded-xl text-sm"
                        />
                        <InputError :message="createForm.errors.password" />
                    </div>

                    <DialogFooter class="pt-2">
                        <Button
                            type="button"
                            variant="outline"
                            class="rounded-xl"
                            @click="isCreateOpen = false"
                        >
                            Annuler
                        </Button>
                        <Button
                            type="submit"
                            :disabled="createForm.processing"
                            class="rounded-xl bg-[#131b2e] text-white hover:bg-[#364885] dark:bg-[#364885] dark:hover:bg-[#465da8]"
                        >
                            <Spinner v-if="createForm.processing" />
                            <UserPlus v-else class="size-4" />
                            <span>Ajouter l’utilisateur</span>
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>

        <!-- Modal: Confirmer suppression -->
        <Dialog v-model:open="isDeleteOpen">
            <DialogContent class="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle>Supprimer cet utilisateur ?</DialogTitle>
                    <DialogDescription>
                        <strong>{{ userToDelete?.name }}</strong> ({{
                            userToDelete?.email
                        }}) n’aura plus accès au tableau de bord. Cette action
                        est irréversible.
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
                        @click="confirmDeleteUser"
                    >
                        <Spinner v-if="isDeleting" />
                        <span>Supprimer définitivement</span>
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </div>
</template>
