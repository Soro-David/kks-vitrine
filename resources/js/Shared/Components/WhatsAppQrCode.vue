<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { siteConfig } from '@/Core/config/site';
import { cn } from '@/Core/lib/utils';

const props = withDefaults(
    defineProps<{
        class?: string;
    }>(),
    {
        class: '',
    },
);

const page = usePage();

const qrImageUrl = computed(
    () => page.props.whatsapp?.qrImageUrl ?? '/whatsapp-qr.svg',
);

const phoneDisplay = computed(
    () => page.props.whatsapp?.phoneDisplay ?? siteConfig.contact.phoneDisplay,
);
</script>

<template>
    <img
        :src="qrImageUrl"
        :alt="`QR Code WhatsApp KKS Technologies (${phoneDisplay})`"
        draggable="false"
        loading="eager"
        :class="cn('size-full object-contain', props.class)"
    />
</template>

