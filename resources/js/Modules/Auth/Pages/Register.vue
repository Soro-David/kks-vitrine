<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/Shared/Components/InputError.vue';
import PasswordInput from '@/Shared/Components/PasswordInput.vue';
import TextLink from '@/Shared/Components/TextLink.vue';
import { Button } from '@/Shared/ui/button';
import { Input } from '@/Shared/ui/input';
import { Label } from '@/Shared/ui/label';
import { Spinner } from '@/Shared/ui/spinner';
import { login } from '@/routes';
import { store } from '@/routes/register';

defineProps<{
    passwordRules: string;
}>();

defineOptions({
    layout: {
        title: 'Créer un compte',
        description:
            'Renseignez vos informations ci-dessous pour rejoindre l’espace d’administration KKS Technologies.',
    },
});
</script>

<template>
    <Head title="Inscription" />

    <Form
        v-bind="store.form()"
        :reset-on-success="['password', 'password_confirmation']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-6"
    >
        <div class="grid gap-5">
            <div class="grid gap-2">
                <Label for="name">Nom complet</Label>
                <Input
                    id="name"
                    type="text"
                    required
                    v-focus
                    :tabindex="1"
                    autocomplete="name"
                    name="name"
                    placeholder="Ex. Kouassi Jean-Marc"
                    class="h-11 rounded-xl"
                />
                <InputError :message="errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="email">Adresse e-mail</Label>
                <Input
                    id="email"
                    type="email"
                    required
                    :tabindex="2"
                    autocomplete="email"
                    name="email"
                    placeholder="nom@kks-technologies.com"
                    class="h-11 rounded-xl"
                />
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-2">
                <Label for="password">Mot de passe</Label>
                <PasswordInput
                    id="password"
                    required
                    :tabindex="3"
                    autocomplete="new-password"
                    name="password"
                    placeholder="Choisissez un mot de passe sécurisé"
                    :passwordrules="passwordRules"
                    class="h-11 rounded-xl"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="grid gap-2">
                <Label for="password_confirmation">
                    Confirmer le mot de passe
                </Label>
                <PasswordInput
                    id="password_confirmation"
                    required
                    :tabindex="4"
                    autocomplete="new-password"
                    name="password_confirmation"
                    placeholder="Répétez le mot de passe"
                    :passwordrules="passwordRules"
                    class="h-11 rounded-xl"
                />
                <InputError :message="errors.password_confirmation" />
            </div>

            <Button
                type="submit"
                class="mt-1 h-11 w-full rounded-xl bg-[#131b2e] font-medium text-white transition-colors hover:bg-[#364885] dark:bg-[#364885] dark:hover:bg-[#465da8]"
                :tabindex="5"
                :disabled="processing"
                data-test="register-user-button"
            >
                <Spinner v-if="processing" />
                Créer mon compte
            </Button>
        </div>

        <div class="text-center text-sm text-muted-foreground">
            Vous avez déjà un compte ?
            <TextLink
                :href="login()"
                class="font-medium text-[#131b2e] underline underline-offset-4 dark:text-white"
                :tabindex="6"
            >
                Se connecter
            </TextLink>
        </div>
    </Form>
</template>
