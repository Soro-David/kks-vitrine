<script setup lang="ts">
import { CheckCircle2, Code2, Compass, Globe, LifeBuoy } from '@lucide/vue';
import { siteConfig } from '@/Core/config/site';
import PrimaryButton from '@/Shared/Components/PrimaryButton.vue';
import RevealOnScroll from '@/Shared/Components/RevealOnScroll.vue';
import SecondaryLink from '@/Shared/Components/SecondaryLink.vue';
import SectionHeader from '@/Shared/Components/SectionHeader.vue';

const serviceIcons: Record<string, typeof Globe> = {
    sites: Globe,
    applications: Code2,
    conseil: Compass,
    support: LifeBuoy,
};
</script>

<template>
    <section id="nos-expertises" class="bg-white py-24 sm:py-28">
        <div class="mx-auto max-w-[1380px] px-6 sm:px-10 lg:px-14">
            <RevealOnScroll :duration="1400">
                <div
                    class="flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-end"
                >
                    <SectionHeader
                        badge="NOS EXPERTISES"
                        title="Quatre piliers complémentaires pour vos enjeux numériques."
                        description="De la conception initiale au maintien en condition opérationnelle, nous mobilisons une équipe pluridisciplinaire engagée sur vos résultats."
                    />
                    <SecondaryLink href="/services" class="shrink-0">
                        Explorer tous nos services
                    </SecondaryLink>
                </div>
            </RevealOnScroll>

            <div class="mt-14 grid gap-7 md:grid-cols-2">
                <RevealOnScroll
                    v-for="(service, idx) in siteConfig.services"
                    :key="service.id"
                    :delay="(idx % 2) * 200"
                    :duration="1450"
                >
                    <article
                        class="group relative flex h-full flex-col justify-between rounded-[26px] border border-slate-200/80 bg-[#f8fafd] p-8 transition-all duration-300 hover:-translate-y-1 hover:border-[#364885]/35 hover:bg-white hover:shadow-[0_22px_45px_-16px_rgba(19,27,46,0.12)] sm:p-10"
                    >
                        <div>
                            <div class="mb-6 flex items-center justify-between">
                                <span
                                    class="text-[13.5px] font-semibold tracking-[0.18em] text-[#364885] uppercase"
                                >
                                    {{ service.badge }}
                                </span>
                                <div
                                    class="flex size-11 items-center justify-center rounded-2xl border border-slate-200/80 bg-white text-[#1e2952] shadow-2xs transition-colors group-hover:border-[#364885] group-hover:bg-[#364885] group-hover:text-white"
                                >
                                    <component
                                        :is="serviceIcons[service.id] || Globe"
                                        class="size-5"
                                    />
                                </div>
                            </div>

                            <h3
                                class="text-xl leading-snug font-medium tracking-[-0.02em] text-[#131b2e] sm:text-2xl"
                            >
                                {{ service.title }}
                            </h3>

                            <p
                                class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-[17.5px]"
                            >
                                {{ service.description }}
                            </p>

                            <ul
                                class="mt-6 space-y-2.5 border-t border-slate-200/70 pt-6"
                            >
                                <li
                                    v-for="item in service.deliverables"
                                    :key="item"
                                    class="flex items-start gap-2.5 text-sm text-slate-700"
                                >
                                    <CheckCircle2
                                        class="mt-0.5 size-4 shrink-0 text-[#364885]"
                                    />
                                    <span>{{ item }}</span>
                                </li>
                            </ul>
                        </div>

                        <div
                            class="mt-8 flex items-center justify-between border-t border-slate-200/60 pt-5"
                        >
                            <span
                                class="inline-flex items-center rounded-full bg-[#364885]/8 px-3 py-1 text-xs font-medium text-[#283669]"
                            >
                                {{ service.metrics }}
                            </span>
                            <SecondaryLink href="/contact#formulaire-projet">
                                Demander un cadrage
                            </SecondaryLink>
                        </div>
                    </article>
                </RevealOnScroll>
            </div>

            <RevealOnScroll :delay="200" :duration="1400">
                <div
                    class="mt-12 flex flex-col items-center justify-between gap-6 rounded-[26px] border border-slate-200/80 bg-[#eef3fa]/75 p-8 sm:flex-row sm:px-10"
                >
                    <div>
                        <p class="text-base font-medium text-[#131b2e]">
                            Vous avez un besoin spécifique ou un cahier des
                            charges en cours ?
                        </p>
                        <p class="mt-1 text-sm text-slate-600">
                            {{ siteConfig.reassurance }}
                        </p>
                    </div>
                    <PrimaryButton href="/contact#formulaire-projet">
                        Parler de mon projet
                    </PrimaryButton>
                </div>
            </RevealOnScroll>
        </div>
    </section>
</template>
