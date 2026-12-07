export type SiteSectionFieldType = 'text' | 'textarea' | 'email' | 'image';

export type SiteSectionItemEditableKey =
    | 'title'
    | 'subtitle'
    | 'meta'
    | 'description'
    | 'points'
    | 'image';

export interface SiteSectionField {
    id: string;
    key: string;
    label: string;
    type: SiteSectionFieldType;
    value: string;
}

export interface SiteSectionItem {
    id: string;
    title?: string;
    subtitle?: string;
    meta?: string;
    description?: string;
    points?: string;
    image?: string;
    labels?: Partial<Record<SiteSectionItemEditableKey, string>>;
}

export interface SiteSectionData {
    id: number;
    page_slug: string;
    section_key: string;
    sort_order: number;
    title: string;
    description: string;
    allow_add_items: boolean;
    fields: SiteSectionField[];
    items: SiteSectionItem[];
}
