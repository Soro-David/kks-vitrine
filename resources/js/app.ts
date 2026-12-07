import { createInertiaApp } from '@inertiajs/vue3';
import type { DefineComponent } from 'vue';
import { initializeTheme } from '@/Core/composables/useAppearance';
import { initializeFlashToast } from '@/Core/lib/flashToast';
import AppLayout from '@/Layouts/AppLayout.vue';
import AuthLayout from '@/Layouts/AuthLayout.vue';
import SettingsLayout from '@/Layouts/settings/Layout.vue';
import VitrineLayout from '@/Layouts/VitrineLayout.vue';

const appName = import.meta.env.VITE_APP_NAME || 'KKS Technologies';

const vitrinePages = import.meta.glob<DefineComponent>('./vitrine/**/*.vue');
const modulePages = import.meta.glob<DefineComponent>(
    './Modules/**/Pages/**/*.vue',
);

async function resolvePageComponent(name: string): Promise<DefineComponent> {
    const candidates: string[] = [
        `./${name}.vue`,
        `./vitrine/${name}.vue`,
        `./Modules/${name}.vue`,
        `./Modules/Dashboard/Pages/${name}.vue`,
    ];

    if (name.startsWith('auth/')) {
        const sub = name.replace(/^auth\//, '');
        candidates.unshift(`./Modules/Auth/Pages/${sub}.vue`);
    } else if (name.startsWith('settings/')) {
        const sub = name.replace(/^settings\//, '');
        candidates.unshift(`./Modules/Settings/Pages/${sub}.vue`);
    } else if (name.includes('/')) {
        const [moduleName, ...rest] = name.split('/');
        const pagePath = rest.join('/');
        const capitalizedModule =
            moduleName.charAt(0).toUpperCase() + moduleName.slice(1);
        candidates.unshift(
            `./Modules/${capitalizedModule}/Pages/${pagePath}.vue`,
            `./Modules/${moduleName}/Pages/${pagePath}.vue`,
        );
    }

    const allPages: Record<string, () => Promise<DefineComponent>> = {
        ...vitrinePages,
        ...modulePages,
    };

    for (const candidate of candidates) {
        const loader = allPages[candidate];
        if (loader) {
            const mod = await loader();
            return (mod as { default?: DefineComponent }).default ?? mod;
        }
    }

    throw new Error(`Page Inertia introuvable : "${name}"`);
}

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    resolve: (name) => resolvePageComponent(name),
    layout: (name) => {
        switch (true) {
            case name.startsWith('vitrine/'):
                return VitrineLayout;
            case name.startsWith('auth/'):
            case name.startsWith('Auth/'):
                return AuthLayout;
            case name.startsWith('settings/'):
            case name.startsWith('Settings/'):
                return [AppLayout, SettingsLayout];
            default:
                return AppLayout;
        }
    },
    withApp: (app) => {
        app.directive('focus', {
            mounted: (el: HTMLElement, shouldFocus) => {
                if (shouldFocus.value !== false) {
                    el.focus();
                }
            },
        });
    },
    progress: {
        color: '#364885',
    },
});

initializeTheme();
initializeFlashToast();
