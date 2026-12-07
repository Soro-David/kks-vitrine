<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    BriefcaseBusiness,
    Building2,
    FolderKanban,
    Globe,
    Handshake,
    Home,
    LayoutGrid,
    Mail,
    MessageSquareText,
    Users,
} from '@lucide/vue';
import { computed } from 'vue';
import type { NavItem } from '@/Core/types';
import NavFooter from '@/Layouts/Components/NavFooter.vue';
import NavMain from '@/Layouts/Components/NavMain.vue';
import NavUser from '@/Layouts/Components/NavUser.vue';
import AppLogo from '@/Shared/Components/AppLogo.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/Shared/ui/sidebar';
import { dashboard } from '@/routes';
import {
    accompagnement,
    accueil,
    apropos,
    contact,
    realisations,
    services,
} from '@/routes/admin';
import { index as messagesIndex } from '@/routes/messages';

const page = usePage();
const unreadMessagesCount = computed(
    () => Number(page.props.unreadMessagesCount ?? 0),
);

const overviewNavItems = computed<NavItem[]>(() => [
    {
        title: 'Tableau de bord',
        href: dashboard(),
        icon: LayoutGrid,
    },
    {
        title: 'Messages',
        href: messagesIndex(),
        icon: MessageSquareText,
        badge: unreadMessagesCount.value,
    },
]);

const vitrineNavItems: NavItem[] = [
    {
        title: 'Accueil',
        href: accueil(),
        icon: Home,
    },
    {
        title: 'Services',
        href: services(),
        icon: BriefcaseBusiness,
    },
    {
        title: 'Réalisations',
        href: realisations(),
        icon: FolderKanban,
    },
    {
        title: 'Accompagnement',
        href: accompagnement(),
        icon: Handshake,
    },
    {
        title: 'Contact',
        href: contact(),
        icon: Mail,
    },
    {
        title: 'À propos',
        href: apropos(),
        icon: Building2,
    },
];

const adminNavItems: NavItem[] = [
    {
        title: 'Utilisateurs',
        href: '/users',
        icon: Users,
    },
];

const footerNavItems: NavItem[] = [
    {
        title: 'Voir le site vitrine',
        href: '/',
        icon: Globe,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain label="Vue d’ensemble" :items="overviewNavItems" />
            <NavMain label="Pages du site" :items="vitrineNavItems" />
            <NavMain label="Administration" :items="adminNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
