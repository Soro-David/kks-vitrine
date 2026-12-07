<script setup lang="ts">
import { MessageCircle, Phone, ShieldCheck, Sparkles, Timer } from '@lucide/vue';
import { siteConfig } from '@/Core/config/site';
import PrimaryButton from '@/Shared/Components/PrimaryButton.vue';
import RevealOnScroll from '@/Shared/Components/RevealOnScroll.vue';
</script>

<template>
    <section class="bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-[1380px] px-6 sm:px-10 lg:px-14">
            <RevealOnScroll :duration="1500" distance="lg">
                <div
                    class="relative overflow-hidden rounded-[32px] border border-[#243263]/20 bg-gradient-to-br from-[#eef3fa] via-[#e4ecf8] to-[#d5e1f2] p-8 sm:p-12 lg:p-16"
                >
                    <div class="grid items-center gap-10 lg:grid-cols-12">
                        <div class="lg:col-span-7">
                            <div class="mb-4 inline-flex items-center gap-2">
                                <span class="size-2 rounded-full bg-[#364885]" />
                                <span
                                    class="text-xs font-semibold tracking-[0.2em] text-[#364885] uppercase"
                                >
                                    {{ siteConfig.badgeLabel }}
                                </span>
                            </div>

                            <h2
                                class="text-3xl leading-[1.1] font-normal tracking-[-0.03em] text-[#131b2e] sm:text-4xl lg:text-[44px]"
                            >
                                Prêt à structurer ou accélérer votre projet
                                numérique ?
                            </h2>

                            <p
                                class="mt-4 max-w-xl text-base leading-relaxed text-[#1e293b]"
                            >
                                Échangeons sur vos objectifs métiers, vos délais
                                et l’architecture adaptée à votre croissance.
                            </p>

                            <div class="mt-8 flex flex-wrap items-center gap-4">
                                <PrimaryButton href="/contact#formulaire-projet" size="lg">
                                    Parler de mon projet
                                </PrimaryButton>

                                <a
                                    :href="siteConfig.contact.whatsappHref"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-2.5 rounded-[14px] border border-white/90 bg-white/90 px-6 py-3.5 text-sm font-medium text-[#131b2e] shadow-xs transition hover:bg-white"
                                >
                                    <MessageCircle
                                        class="size-4 text-[#364885]"
                                    />
                                    <span>WhatsApp direct</span>
                                </a>

                                <a
                                    :href="siteConfig.contact.phoneHref"
                                    class="inline-flex items-center gap-2.5 rounded-[14px] border border-white/90 bg-white/90 px-5 py-3.5 text-sm font-medium text-[#131b2e] shadow-xs transition hover:bg-white"
                                >
                                    <Phone class="size-4 text-[#364885]" />
                                    <span>{{
                                        siteConfig.contact.phoneDisplay
                                    }}</span>
                                </a>
                            </div>

                            <p class="mt-4 text-xs text-slate-600">
                                {{ siteConfig.reassurance }}
                            </p>
                        </div>

                        <div
                            class="grid gap-4 sm:grid-cols-3 lg:col-span-5 lg:grid-cols-1"
                        >
                            <RevealOnScroll :delay="200" :duration="1350">
                                <div
                                    class="rounded-2xl border border-white/80 bg-white/85 p-5 backdrop-blur-md"
                                >
                                    <div class="flex items-center gap-3">
                                        <Timer class="size-5 text-[#364885]" />
                                        <h3
                                            class="text-sm font-semibold text-[#131b2e]"
                                        >
                                            Réactivité garantie sous 24 h
                                        </h3>
                                    </div>
                                    <p
                                        class="mt-1.5 text-xs leading-relaxed text-slate-600"
                                    >
                                        Un interlocuteur technique senior
                                        analyse votre besoin dès le premier
                                        contact.
                                    </p>
                                </div>
                            </RevealOnScroll>

                            <RevealOnScroll :delay="380" :duration="1350">
                                <div
                                    class="rounded-2xl border border-white/80 bg-white/85 p-5 backdrop-blur-md"
                                >
                                    <div class="flex items-center gap-3">
                                        <Sparkles
                                            class="size-5 text-[#364885]"
                                        />
                                        <h3
                                            class="text-sm font-semibold text-[#131b2e]"
                                        >
                                            Standards d’ingénierie élevés
                                        </h3>
                                    </div>
                                    <p
                                        class="mt-1.5 text-xs leading-relaxed text-slate-600"
                                    >
                                        Code maintenable, architecture
                                        modulaire, sécurité et design soigné.
                                    </p>
                                </div>
                            </RevealOnScroll>

                            <RevealOnScroll :delay="560" :duration="1350">
                                <div
                                    class="rounded-2xl border border-white/80 bg-white/85 p-5 backdrop-blur-md"
                                >
                                    <div class="flex items-center gap-3">
                                        <ShieldCheck
                                            class="size-5 text-[#364885]"
                                        />
                                        <h3
                                            class="text-sm font-semibold text-[#131b2e]"
                                        >
                                            Support &amp; maintien dans la durée
                                        </h3>
                                    </div>
                                    <p
                                        class="mt-1.5 text-xs leading-relaxed text-slate-600"
                                    >
                                        Supervision, évolutions continues et
                                        accompagnement de vos équipes.
                                    </p>
                                </div>
                            </RevealOnScroll>
                        </div>
                    </div>
                </div>
            </RevealOnScroll>
        </div>
    </section>
</template>
