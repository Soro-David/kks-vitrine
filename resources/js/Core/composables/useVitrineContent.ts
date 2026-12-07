import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { siteConfig } from '@/Core/config/site';

export interface VitrineSectionItem {
    id: string;
    title?: string;
    subtitle?: string;
    meta?: string;
    description?: string;
    points?: string;
    image?: string;
}

export interface VitrineSectionPayload {
    fields: Record<string, string>;
    items: Record<string, VitrineSectionItem>;
    itemsList?: VitrineSectionItem[];
}

export type VitrinePageContent = Record<string, VitrineSectionPayload>;

export function useVitrineContent(sectionKey: string) {
    const page = usePage();

    const section = computed<VitrineSectionPayload | undefined>(() => {
        const content = page.props.pageContent as
            | VitrinePageContent
            | undefined;
        return content?.[sectionKey];
    });

    const itemsList = computed<VitrineSectionItem[]>(
        () => section.value?.itemsList ?? [],
    );

    function field(key: string, fallback: string): string {
        const val = section.value?.fields?.[key];
        return typeof val === 'string' && val.trim() !== '' ? val : fallback;
    }

    function itemText(
        id: string,
        prop: 'title' | 'subtitle' | 'meta' | 'description' | 'points' | 'image',
        fallback: string,
    ): string {
        const val = section.value?.items?.[id]?.[prop];
        return typeof val === 'string' && val.trim() !== '' ? val : fallback;
    }

    function lines(raw: string, fallback: string[]): string[] {
        const parsed = raw
            .split(/\r?\n/)
            .map((line) => line.trim())
            .filter((line) => line.length > 0);
        return parsed.length > 0 ? parsed : fallback;
    }

    return {
        section,
        itemsList,
        field,
        itemText,
        lines,
    };
}

export function buildPhoneHref(phoneDisplay: string): string {
    const cleaned = phoneDisplay.replace(/[^+\d]/g, '');
    return cleaned ? `tel:${cleaned}` : siteConfig.contact.phoneHref;
}

export function buildWhatsappHref(phoneDisplay: string): string {
    const digits = phoneDisplay.replace(/\D/g, '');
    if (!digits) {
        return siteConfig.contact.whatsappHref;
    }
    return `https://wa.me/${digits}?text=Bonjour%20KKS%20Technologies%2C%20je%20souhaite%20parler%20de%20mon%20projet.`;
}
