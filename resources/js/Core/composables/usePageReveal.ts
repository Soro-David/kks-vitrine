import { ref } from 'vue';

// Shared global reactive state for splash & page reveal synchronization
const isSplashActive = ref(true);
const isPageRevealed = ref(false);

export function usePageReveal() {
    function startSplash() {
        isSplashActive.value = true;
        isPageRevealed.value = false;
    }

    function triggerPageReveal() {
        isSplashActive.value = false;
        requestAnimationFrame(() => {
            isPageRevealed.value = true;
        });
    }

    return {
        isSplashActive,
        isPageRevealed,
        startSplash,
        triggerPageReveal,
    };
}

