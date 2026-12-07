<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { MessageCircle, Phone } from '@lucide/vue';
import { computed } from 'vue';
import { siteConfig } from '@/Core/config/site';
import { cn } from '@/Core/lib/utils';

const page = usePage();

const props = withDefaults(
    defineProps<{
        class?: string;
        title?: string;
        subtext?: string | null;
        whatsappHref?: string;
        phoneHref?: string;
    }>(),
    {
        class: '',
        title: undefined,
        subtext: undefined,
        whatsappHref: undefined,
        phoneHref: undefined,
    },
);

const resolvedWhatsappHref = computed(
    () =>
        props.whatsappHref ??
        page.props.whatsapp?.whatsappHref ??
        siteConfig.contact.whatsappHref,
);

const resolvedPhoneHref = computed(
    () =>
        props.phoneHref ??
        page.props.whatsapp?.phoneHref ??
        siteConfig.contact.phoneHref,
);
</script>

<template>
    <div
        :class="
            cn(
                'w-full max-w-[295px] rounded-[26px] border border-white/80 bg-white/92 p-6 shadow-[0_22px_50px_-12px_rgba(19,27,46,0.18)] backdrop-blur-md',
                props.class,
            )
        "
    >
        <!-- Header with subtle blue dot -->
        <div class="mb-3 flex items-center gap-2">
            <span class="size-1.5 rounded-full bg-[#364885]" />
            <span
                class="text-[12.5px] font-semibold tracking-[0.2em] text-[#364885] uppercase"
            >
                {{ siteConfig.badgeLabel }}
            </span>
        </div>

        <!-- Partner Title -->
        <h3
            class="mb-4 text-[18px] leading-[1.32] font-medium tracking-[-0.015em] text-[#131b2e]"
        >
            {{ props.title ?? siteConfig.partnerTitle }}
        </h3>

        <!-- Circular Action Buttons (WhatsApp + Phone) with blue hover -->
        <div
            class="flex items-center gap-3"
            :class="props.subtext === null ? '' : 'mb-4'"
        >
            <a
                :href="resolvedWhatsappHref"
                target="_blank"
                rel="noopener noreferrer"
                title="Contacter sur WhatsApp"
                aria-label="Contacter sur WhatsApp"
                class="inline-flex size-11 items-center justify-center rounded-full border border-slate-200/90 bg-white text-[#131b2e] shadow-2xs transition-all duration-200 hover:-translate-y-0.5 hover:border-[#364885] hover:bg-[#364885] hover:text-white hover:shadow-[0_10px_24px_-6px_rgba(54,72,133,0.55)]"
            >
                <MessageCircle class="size-[18px] stroke-[1.75]" />
            </a>

            <a
                :href="resolvedPhoneHref"
                title="Appeler directement"
                aria-label="Appeler directement"
                class="inline-flex size-11 items-center justify-center rounded-full border border-slate-200/90 bg-white text-[#131b2e] shadow-2xs transition-all duration-200 hover:-translate-y-0.5 hover:border-[#364885] hover:bg-[#364885] hover:text-white hover:shadow-[0_10px_24px_-6px_rgba(54,72,133,0.55)]"
            >
                <Phone class="size-[18px] stroke-[1.75]" />
            </a>
        </div>

        <!-- Micro Footer Text -->
        <p
            v-if="props.subtext !== null"
            class="text-[13px] leading-relaxed text-slate-500"
        >
            {{ props.subtext ?? siteConfig.partnerSubtext }}
        </p>
    </div>
</template>
