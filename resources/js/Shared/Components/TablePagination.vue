<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { ChevronLeft, ChevronRight } from '@lucide/vue';
import { computed } from 'vue';
import { Button } from '@/Shared/ui/button';

export interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

export interface PaginatedResponse<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
    prev_page_url: string | null;
    next_page_url: string | null;
    links: PaginationLink[];
}

const props = withDefaults(
    defineProps<{
        pagination: PaginatedResponse<unknown>;
        itemLabel?: string;
        itemLabelPlural?: string;
    }>(),
    {
        itemLabel: 'élément',
        itemLabelPlural: 'éléments',
    },
);

const pageLinks = computed(() => {
    // Laravel paginator links array has [Previous, ...pages, Next]
    if (props.pagination.links.length <= 2) {
        return [];
    }

    return props.pagination.links.slice(1, -1);
});

const summaryLabel = computed(() => {
    const { from, to, total } = props.pagination;
    const noun = total > 1 ? props.itemLabelPlural : props.itemLabel;

    if (total === 0 || from === null || to === null) {
        return `0 ${props.itemLabel}`;
    }

    return `Affichage de ${from} à ${to} sur ${total} ${noun}`;
});

function visitPage(url: string | null): void {
    if (!url) {
        return;
    }

    router.get(
        url,
        {},
        {
            preserveScroll: true,
            preserveState: true,
        },
    );
}
</script>

<template>
    <div
        class="flex flex-col items-center justify-between gap-3 border-t border-sidebar-border/70 bg-muted/20 px-6 py-3.5 sm:flex-row"
    >
        <div class="flex items-center gap-2 text-xs text-muted-foreground">
            <span>{{ summaryLabel }}</span>
            <span class="text-muted-foreground/50">·</span>
            <span class="font-medium text-foreground/80">
                {{ pagination.per_page }} / page
            </span>
        </div>

        <div class="flex flex-wrap items-center gap-1.5">
            <Button
                type="button"
                variant="outline"
                size="sm"
                class="h-8 rounded-lg px-2.5 text-xs"
                :disabled="!pagination.prev_page_url"
                @click="visitPage(pagination.prev_page_url)"
            >
                <ChevronLeft class="size-3.5" />
                <span>Précédent</span>
            </Button>

            <template
                v-for="(link, idx) in pageLinks"
                :key="`${link.label}-${idx}`"
            >
                <span
                    v-if="link.label === '...'"
                    class="px-1.5 text-xs text-muted-foreground select-none"
                >
                    ...
                </span>
                <Button
                    v-else
                    type="button"
                    :variant="link.active ? 'default' : 'outline'"
                    size="sm"
                    class="h-8 min-w-8 rounded-lg px-2.5 text-xs"
                    :class="
                        link.active
                            ? 'bg-[#131b2e] text-white hover:bg-[#364885] dark:bg-[#364885] dark:hover:bg-[#465da8]'
                            : ''
                    "
                    :disabled="!link.url || link.active"
                    @click="visitPage(link.url)"
                >
                    {{ link.label }}
                </Button>
            </template>

            <Button
                type="button"
                variant="outline"
                size="sm"
                class="h-8 rounded-lg px-2.5 text-xs"
                :disabled="!pagination.next_page_url"
                @click="visitPage(pagination.next_page_url)"
            >
                <span>Suivant</span>
                <ChevronRight class="size-3.5" />
            </Button>
        </div>
    </div>
</template>
