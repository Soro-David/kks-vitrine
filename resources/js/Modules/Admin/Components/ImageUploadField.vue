<script setup lang="ts">
import { Image as ImageIcon, Trash2, Upload } from '@lucide/vue';
import { ref } from 'vue';
import { Button } from '@/Shared/ui/button';
import { Input } from '@/Shared/ui/input';
import { Spinner } from '@/Shared/ui/spinner';
import { uploadImage } from '@/routes/admin/sections';

const props = withDefaults(
    defineProps<{
        id: string;
        modelValue: string;
        allowClear?: boolean;
        placeholder?: string;
        previewVariant?: 'landscape' | 'portrait';
    }>(),
    {
        allowClear: false,
        placeholder: '/images/... ou importez un fichier',
        previewVariant: 'landscape',
    },
);

const emit = defineEmits<{
    'update:modelValue': [value: string];
}>();

const fileInputRef = ref<HTMLInputElement | null>(null);
const isUploading = ref(false);
const uploadError = ref<string | null>(null);

function getXsrfToken(): string {
    const match = document.cookie
        .split('; ')
        .find((row) => row.startsWith('XSRF-TOKEN='));
    return match ? decodeURIComponent(match.split('=').slice(1).join('=')) : '';
}

function triggerPicker(): void {
    uploadError.value = null;
    fileInputRef.value?.click();
}

function isPreviewable(src: string): boolean {
    const trimmed = src.trim();
    return (
        trimmed.startsWith('/') ||
        trimmed.startsWith('http://') ||
        trimmed.startsWith('https://')
    );
}

async function handleFileSelected(event: Event): Promise<void> {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0];
    if (!file) {
        return;
    }

    isUploading.value = true;
    uploadError.value = null;

    try {
        const formData = new FormData();
        formData.append('image', file);

        const response = await fetch(uploadImage.url(), {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'X-XSRF-TOKEN': getXsrfToken(),
            },
            body: formData,
        });

        const data = (await response.json().catch(() => ({}))) as {
            url?: string;
            message?: string;
            errors?: Record<string, string[]>;
        };

        if (!response.ok || !data.url) {
            uploadError.value =
                data.errors?.image?.[0] ??
                data.message ??
                'Impossible d’importer cette image (max 5 Mo, formats JPG/PNG/WebP/SVG).';
            return;
        }

        emit('update:modelValue', data.url);
    } catch {
        uploadError.value =
            'Erreur réseau lors de l’import de l’image. Veuillez réessayer.';
    } finally {
        isUploading.value = false;
        input.value = '';
    }
}

function clearImage(): void {
    uploadError.value = null;
    emit('update:modelValue', '');
}
</script>

<template>
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
        <!-- Preview Box -->
        <div
            class="flex shrink-0 items-center justify-center overflow-hidden rounded-xl border border-sidebar-border/80 bg-muted/40"
            :class="
                props.previewVariant === 'portrait'
                    ? 'h-28 w-22'
                    : 'h-20 w-28'
            "
        >
            <img
                v-if="isPreviewable(props.modelValue)"
                :src="props.modelValue"
                alt="Aperçu de l’image"
                class="size-full object-cover"
                :class="
                    props.previewVariant === 'portrait'
                        ? 'object-[center_20%]'
                        : 'object-center'
                "
            />
            <div
                v-else
                class="flex flex-col items-center gap-1 text-muted-foreground/70"
            >
                <ImageIcon class="size-5" />
                <span class="text-[10px]">Aucune</span>
            </div>
        </div>

        <!-- Controls -->
        <div class="flex min-w-0 flex-1 flex-col gap-2">
            <div class="flex flex-wrap items-center gap-2">
                <input
                    :id="`${props.id}-file`"
                    ref="fileInputRef"
                    type="file"
                    accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"
                    class="hidden"
                    @change="handleFileSelected"
                />

                <Button
                    type="button"
                    variant="outline"
                    size="sm"
                    :disabled="isUploading"
                    class="rounded-lg"
                    @click="triggerPicker"
                >
                    <Spinner v-if="isUploading" />
                    <Upload v-else class="size-3.5" />
                    <span>{{
                        isUploading
                            ? 'Import en cours...'
                            : props.modelValue
                              ? 'Changer l’image'
                              : 'Importer une image'
                    }}</span>
                </Button>

                <Button
                    v-if="props.allowClear && props.modelValue"
                    type="button"
                    variant="ghost"
                    size="sm"
                    class="rounded-lg text-destructive hover:bg-destructive/10 hover:text-destructive"
                    @click="clearImage"
                >
                    <Trash2 class="size-3.5" />
                    <span>Retirer</span>
                </Button>
            </div>

            <Input
                :id="props.id"
                :model-value="props.modelValue"
                type="text"
                :placeholder="props.placeholder"
                class="h-8 rounded-lg font-mono text-xs text-muted-foreground"
                @update:model-value="
                    (val) => emit('update:modelValue', String(val ?? ''))
                "
            />

            <p v-if="uploadError" class="text-xs text-destructive">
                {{ uploadError }}
            </p>
        </div>
    </div>
</template>

