<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, Layers, ShieldCheck, Sparkles } from '@lucide/vue';
import KksBrandLogo from '@/Shared/Components/KksBrandLogo.vue';
import { home } from '@/routes';

defineProps<{
    title?: string;
    description?: string;
}>();

const highlights = [
    {
        icon: Layers,
        title: 'Contenu vitrine modulable',
        description:
            'Administrez chaque section des 6 pages publiques depuis une interface unique.',
    },
    {
        icon: ShieldCheck,
        title: 'Sécurité renforcée',
        description:
            'Protection par mot de passe, authentification 2FA et clés d’accès Passkeys.',
    },
    {
        icon: Sparkles,
        title: 'Mises à jour immédiates',
        description:
            'Gardez vos offres, réalisations, équipe et coordonnées toujours à jour.',
    },
];
</script>

<template>
    <div
        class="relative grid min-h-svh bg-background lg:grid-cols-[1.05fr_1fr]"
    >
        <!-- Left KKS Brand Panel (Desktop) -->
        <aside
            class="relative hidden flex-col justify-between overflow-hidden bg-[#131b2e] p-10 text-white lg:flex xl:p-14"
        >
            <!-- Ambient gradient & dot-matrix matching the KKS vitrine -->
            <div
                class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_18%_18%,rgba(54,72,133,0.55),transparent_55%),radial-gradient(circle_at_85%_85%,rgba(54,72,133,0.35),transparent_50%)]"
            />
            <div
                class="pointer-events-none absolute inset-0 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:18px_18px] opacity-[0.06]"
            />

            <!-- Top brand header -->
            <div class="relative z-10 flex items-center justify-between">
                <Link
                    :href="home()"
                    class="inline-flex items-center gap-3 transition-opacity hover:opacity-85"
                >
                    <KksBrandLogo variant="inline" light />
                </Link>
                <span
                    class="rounded-full border border-white/15 bg-white/5 px-3 py-1 text-[11px] font-medium tracking-[0.16em] text-white/80 uppercase"
                >
                    Espace Administration
                </span>
            </div>

            <!-- Center editorial message -->
            <div class="relative z-10 my-auto max-w-lg py-10">
                <p
                    class="mb-4 text-xs font-medium tracking-[0.22em] text-[#9eb4ff] uppercase"
                >
                    KKS TECHNOLOGIES · BACK-OFFICE
                </p>
                <h2
                    class="text-3xl leading-[1.12] font-medium tracking-[-0.03em] text-white xl:text-4xl"
                >
                    Pilotez votre site vitrine et vos contenus en toute
                    simplicité.
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-white/70">
                    Une console d’administration structurée pour faire évoluer
                    chaque composant de vos pages Accueil, Services,
                    Réalisations, Accompagnement, Contact et À propos.
                </p>

                <div class="mt-8 space-y-4">
                    <div
                        v-for="item in highlights"
                        :key="item.title"
                        class="flex items-start gap-3.5 rounded-2xl border border-white/10 bg-white/[0.04] p-4 backdrop-blur-sm"
                    >
                        <div
                            class="mt-0.5 flex size-9 shrink-0 items-center justify-center rounded-xl bg-[#364885]/50 text-[#c6d4ff]"
                        >
                            <component :is="item.icon" class="size-4" />
                        </div>
                        <div>
                            <p class="text-sm font-medium text-white">
                                {{ item.title }}
                            </p>
                            <p
                                class="mt-0.5 text-xs leading-relaxed text-white/65"
                            >
                                {{ item.description }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom footer -->
            <div
                class="relative z-10 flex items-center justify-between border-t border-white/10 pt-6 text-xs text-white/60"
            >
                <span>© {{ new Date().getFullYear() }} KKS Technologies</span>
                <Link
                    :href="home()"
                    class="inline-flex items-center gap-1.5 text-white/80 transition-colors hover:text-white"
                >
                    <ArrowLeft class="size-3.5" />
                    <span>Retour au site vitrine</span>
                </Link>
            </div>
        </aside>

        <!-- Right Form Panel -->
        <main class="flex flex-col justify-between px-6 py-8 sm:px-10 lg:px-14">
            <!-- Mobile / Top bar -->
            <div class="flex items-center justify-between">
                <Link
                    :href="home()"
                    class="inline-flex items-center lg:hidden"
                    aria-label="KKS Technologies"
                >
                    <KksBrandLogo variant="inline" />
                </Link>
                <div class="hidden lg:block" />
                <Link
                    :href="home()"
                    class="inline-flex items-center gap-1.5 rounded-full border border-border px-3.5 py-1.5 text-xs font-medium text-muted-foreground transition-colors hover:border-foreground/30 hover:text-foreground"
                >
                    <ArrowLeft class="size-3.5" />
                    <span>Site vitrine</span>
                </Link>
            </div>

            <!-- Form Card Container -->
            <div class="mx-auto my-auto w-full max-w-[410px] py-10">
                <div class="mb-8 space-y-2">
                    <h1
                        v-if="title"
                        class="text-2xl font-semibold tracking-tight text-foreground"
                    >
                        {{ title }}
                    </h1>
                    <p
                        v-if="description"
                        class="text-sm leading-relaxed text-muted-foreground"
                    >
                        {{ description }}
                    </p>
                </div>

                <slot />
            </div>

            <!-- Subtle bottom note -->
            <p class="text-center text-xs text-muted-foreground">
                Accès réservé à l’équipe KKS Technologies · Abidjan &amp;
                International
            </p>
        </main>
    </div>
</template>
