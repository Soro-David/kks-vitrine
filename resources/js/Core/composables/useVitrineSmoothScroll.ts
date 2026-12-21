import { router, usePage } from '@inertiajs/vue3';
import { nextTick, onMounted, onUnmounted, watch } from 'vue';

// Gentle slowdown multiplier (< 1 = slightly slower, calmer scroll)
const WHEEL_MULTIPLIER = 0.72;
// Frame-rate independent damping speed (lower = smoother / slower settle)
const DAMPING_SPEED = 7.5;

function canScrollElementInDirection(el: HTMLElement, deltaY: number): boolean {
    const style = window.getComputedStyle(el);
    const overflowY = style.overflowY;
    if (
        overflowY !== 'auto' &&
        overflowY !== 'scroll' &&
        overflowY !== 'overlay'
    ) {
        return false;
    }
    if (el.scrollHeight <= el.clientHeight + 1) {
        return false;
    }
    if (deltaY > 0) {
        return el.scrollTop + el.clientHeight < el.scrollHeight - 1;
    }
    return el.scrollTop > 1;
}

function hasScrollableAncestor(
    target: EventTarget | null,
    deltaY: number,
): boolean {
    let node = target instanceof HTMLElement ? target : null;
    while (node && node !== document.body && node !== document.documentElement) {
        if (canScrollElementInDirection(node, deltaY)) {
            return true;
        }
        node = node.parentElement;
    }
    return false;
}

export function useVitrineSmoothScroll() {
    const page = usePage();

    let rafId: number | null = null;
    let rebindTimeout: ReturnType<typeof setTimeout> | null = null;
    let removeNavigateListener: (() => void) | null = null;
    let currentY = 0;
    let targetY = 0;
    let lastFrameTime = 0;
    let isAnimating = false;

    function cancelAnimation() {
        isAnimating = false;
        if (rafId !== null) {
            cancelAnimationFrame(rafId);
            rafId = null;
        }
    }

    function step(now: number) {
        if (!isAnimating) {
            rafId = null;
            return;
        }

        const dt = Math.min(0.05, Math.max(0.001, (now - lastFrameTime) / 1000));
        lastFrameTime = now;

        const maxScroll = Math.max(
            0,
            document.documentElement.scrollHeight - window.innerHeight,
        );
        targetY = Math.min(maxScroll, Math.max(0, targetY));

        const factor = 1 - Math.exp(-DAMPING_SPEED * dt);
        currentY += (targetY - currentY) * factor;

        if (Math.abs(targetY - currentY) < 0.5) {
            window.scrollTo({ top: targetY, behavior: 'auto' });
            cancelAnimation();
            return;
        }

        window.scrollTo({ top: currentY, behavior: 'auto' });
        rafId = requestAnimationFrame(step);
    }

    function handleWheel(event: WheelEvent) {
        if (
            event.defaultPrevented ||
            event.ctrlKey ||
            event.metaKey ||
            Math.abs(event.deltaX) > Math.abs(event.deltaY)
        ) {
            cancelAnimation();
            return;
        }

        if (hasScrollableAncestor(event.target, event.deltaY)) {
            cancelAnimation();
            return;
        }

        let deltaY = event.deltaY;
        if (event.deltaMode === 1) {
            deltaY *= 18;
        } else if (event.deltaMode === 2) {
            deltaY *= window.innerHeight;
        }

        if (Math.abs(deltaY) < 0.5) {
            return;
        }

        event.preventDefault();

        const maxScroll = Math.max(
            0,
            document.documentElement.scrollHeight - window.innerHeight,
        );

        if (!isAnimating) {
            currentY = window.scrollY;
            targetY = currentY;
            lastFrameTime = performance.now();
            isAnimating = true;
            rafId = requestAnimationFrame(step);
        }

        targetY = Math.min(
            maxScroll,
            Math.max(0, targetY + deltaY * WHEEL_MULTIPLIER),
        );
    }

    function handleUserInterrupt() {
        cancelAnimation();
    }

    function bindWheelListenerLast() {
        window.removeEventListener('wheel', handleWheel);
        window.addEventListener('wheel', handleWheel, { passive: false });
    }

    function scheduleRebindAfterNavigation() {
        cancelAnimation();
        if (rebindTimeout) {
            clearTimeout(rebindTimeout);
        }
        nextTick(() => {
            rebindTimeout = setTimeout(() => {
                bindWheelListenerLast();
            }, 0);
        });
    }

    watch(
        () => page.url,
        () => {
            scheduleRebindAfterNavigation();
        },
    );

    onMounted(() => {
        if (
            typeof window === 'undefined' ||
            window.matchMedia('(prefers-reduced-motion: reduce)').matches
        ) {
            return;
        }

        bindWheelListenerLast();
        window.addEventListener('mousedown', handleUserInterrupt, {
            passive: true,
        });
        window.addEventListener('touchstart', handleUserInterrupt, {
            passive: true,
        });
        window.addEventListener('keydown', handleUserInterrupt, {
            passive: true,
        });

        removeNavigateListener = router.on('navigate', () => {
            scheduleRebindAfterNavigation();
        });
    });

    onUnmounted(() => {
        cancelAnimation();
        if (rebindTimeout) {
            clearTimeout(rebindTimeout);
            rebindTimeout = null;
        }
        window.removeEventListener('wheel', handleWheel);
        window.removeEventListener('mousedown', handleUserInterrupt);
        window.removeEventListener('touchstart', handleUserInterrupt);
        window.removeEventListener('keydown', handleUserInterrupt);
        if (removeNavigateListener) {
            removeNavigateListener();
            removeNavigateListener = null;
        }
    });
}
