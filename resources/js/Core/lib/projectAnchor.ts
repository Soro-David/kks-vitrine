export const PROJECT_FORM_ANCHOR_ID = 'formulaire-projet';
export const PROJECT_FORM_HASH = `#${PROJECT_FORM_ANCHOR_ID}`;
export const PROJECT_FORM_HREF = `/contact${PROJECT_FORM_HASH}`;

function getDocumentTop(element: HTMLElement): number {
    let top = 0;
    let current: HTMLElement | null = element;

    while (current) {
        top += current.offsetTop;
        current = current.offsetParent as HTMLElement | null;
    }

    return top;
}

export function scrollToProjectForm(
    options: { behavior?: ScrollBehavior; updateHash?: boolean } = {},
): boolean {
    if (typeof window === 'undefined' || typeof document === 'undefined') {
        return false;
    }

    const target = document.getElementById(PROJECT_FORM_ANCHOR_ID);
    if (!target) {
        return false;
    }

    const { behavior = 'smooth', updateHash = true } = options;
    const topOffset = window.innerWidth >= 1024 ? 40 : 24;
    const top = Math.max(0, getDocumentTop(target) - topOffset);

    if (updateHash && window.location.hash !== PROJECT_FORM_HASH) {
        window.history.replaceState(
            window.history.state,
            '',
            `${window.location.pathname}${window.location.search}${PROJECT_FORM_HASH}`,
        );
    }

    window.scrollTo({ top, behavior });
    return true;
}

