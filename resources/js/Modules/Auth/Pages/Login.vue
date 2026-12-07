<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/Shared/Components/InputError.vue';
import PasswordInput from '@/Shared/Components/PasswordInput.vue';
import TextLink from '@/Shared/Components/TextLink.vue';
import { Button } from '@/Shared/ui/button';
import { Checkbox } from '@/Shared/ui/checkbox';
import { Input } from '@/Shared/ui/input';
import { Label } from '@/Shared/ui/label';
import { Spinner } from '@/Shared/ui/spinner';
import { store } from '@/routes/login';
import { request } from '@/routes/password';

defineOptions({
    layout: {
        title: 'Connexion',
        description: '',
    },
});

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();
</script>

<template>
    <Head title="Connexion" />

    <div
        v-if="status"
        class="mb-4 rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-center text-sm font-medium text-emerald-700 dark:text-emerald-400"
    >
        {{ status }}
    </div>

    <Form
        v-bind="store.form()"
        :reset-on-success="['password']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-5"
    >
        <div class="grid gap-5">
            <div class="grid gap-2">
                <Label for="email">Adresse e-mail</Label>
                <Input
                    id="email"
                    type="email"
                    name="email"
                    required
                    v-focus
                    :tabindex="1"
                    autocomplete="email"
                    placeholder="admin@gmail.com"
                    class="h-11 rounded-xl"
                />
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-2">
                <Label for="password">Mot de passe</Label>
                <PasswordInput
                    id="password"
                    name="password"
                    required
                    :tabindex="2"
                    autocomplete="current-password"
                    placeholder="Votre mot de passe"
                    class="h-11 rounded-xl"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="flex items-center justify-between gap-3">
                <Label
                    for="remember"
                    class="flex cursor-pointer items-center space-x-2.5 text-sm font-normal text-muted-foreground"
                >
                    <Checkbox id="remember" name="remember" :tabindex="3" />
                    <span>Rester connecté</span>
                </Label>

                <TextLink
                    v-if="canResetPassword"
                    :href="request()"
                    class="text-xs font-medium text-[#364885] dark:text-[#9eb4ff]"
                    :tabindex="5"
                >
                    Mot de passe oublié ?
                </TextLink>
            </div>

            <Button
                type="submit"
                class="mt-1 h-11 w-full rounded-xl bg-[#131b2e] font-medium text-white transition-colors hover:bg-[#364885] dark:bg-[#364885] dark:hover:bg-[#465da8]"
                :tabindex="4"
                :disabled="processing"
                data-test="login-button"
            >
                <Spinner v-if="processing" />
                Se connecter
            </Button>
        </div>
    </Form>
</template>
