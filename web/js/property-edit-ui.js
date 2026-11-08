/* Accessibility for the existing completion dialog; no data writes. */
(() => {
    'use strict';
    let returnTarget = null;
    let activeDialog = null;
    let serial = 0;
    const enhanced = new WeakSet();
    const focusable = dialog => [...dialog.querySelectorAll('a[href],button:not(:disabled),input:not(:disabled),select:not(:disabled),textarea:not(:disabled),[tabindex]:not([tabindex="-1"])')]
        .filter(el => el.getClientRects().length && getComputedStyle(el).visibility !== 'hidden');
    function restore() {
        const target = returnTarget;
        activeDialog = null;
        returnTarget = null;
        if (target && target.isConnected) target.focus({preventScroll:true});
    }
    function enhance() {
        document.querySelectorAll('.completion-percentage').forEach(trigger => {
            if (trigger.dataset.progressAccessible) return;
            trigger.dataset.progressAccessible = '1';
            trigger.tabIndex = 0;
            trigger.setAttribute('role', 'button');
            trigger.setAttribute('aria-haspopup', 'dialog');
            trigger.setAttribute('aria-label', `Заполненность блока ${trigger.dataset.block}: ${trigger.dataset.percentage}%. Подробнее`);
            trigger.addEventListener('keydown', event => {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    event.stopPropagation();
                    trigger.click();
                }
            });
        });
        document.querySelectorAll('.block-details-modal').forEach(dialog => {
            if (enhanced.has(dialog)) return;
            enhanced.add(dialog);
            activeDialog = dialog;
            if (!returnTarget) returnTarget = document.activeElement;
            dialog.setAttribute('role', 'dialog');
            dialog.setAttribute('aria-modal', 'true');
            dialog.tabIndex = -1;
            const heading = dialog.querySelector('.modal-header h3');
            if (heading) {
                if (!heading.id) heading.id = `property-progress-title-${++serial}`;
                dialog.setAttribute('aria-labelledby', heading.id);
            }
            const close = dialog.querySelector('.modal-close');
            if (close) {
                close.type = 'button';
                close.setAttribute('aria-label', 'Закрыть подробности заполнения');
            }
            dialog.querySelector('.modal-overlay')?.setAttribute('aria-hidden', 'true');
            (close || focusable(dialog)[0] || dialog).focus({preventScroll:true});
        });
        if (activeDialog && !activeDialog.isConnected) restore();
    }
    document.addEventListener('click', event => {
        const trigger = event.target.closest?.('.completion-percentage');
        if (trigger) returnTarget = trigger;
    }, true);
    document.addEventListener('keydown', event => {
        const dialog = activeDialog;
        if (!dialog || !dialog.isConnected) return;
        if (event.key === 'Escape') {
            event.preventDefault();
            event.stopImmediatePropagation();
            if (typeof window.closeBlockDetails === 'function') window.closeBlockDetails();
            else { dialog.remove();document.body.style.overflow = ''; }
            restore();
        } else if (event.key === 'Tab') {
            const items = focusable(dialog), first = items[0], last = items[items.length - 1];
            if (!first) { event.preventDefault();dialog.focus(); }
            else if (event.shiftKey && (document.activeElement === first || !dialog.contains(document.activeElement))) { event.preventDefault();last.focus(); }
            else if (!event.shiftKey && (document.activeElement === last || !dialog.contains(document.activeElement))) { event.preventDefault();first.focus(); }
        }
    }, true);
    document.addEventListener('focusin', event => {
        if (activeDialog?.isConnected && !activeDialog.contains(event.target)) (focusable(activeDialog)[0] || activeDialog).focus();
    });
    const start = () => {
        enhance();
        new MutationObserver(enhance).observe(document.body, {childList:true, subtree:true});
    };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, {once:true});
    else start();
})();
