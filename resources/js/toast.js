import { iconEl } from './icons.js';

const BORDER = { success: 'border-l-present', error: 'border-l-absent', warning: 'border-l-late', info: 'border-l-primary' };
const ICON = { success: ['circle-check', 'text-present'], error: ['circle-x', 'text-absent'], warning: ['triangle-alert', 'text-late'], info: ['info', 'text-primary'] };

/** Small transient message in the bottom-right corner. */
export function showToast(title, message, type = 'success', duration = 3500) {
    const toast = document.createElement('div');
    toast.className = 'animate-slide-toast flex min-w-[280px] max-w-[360px] items-start gap-2.5 rounded-[12px] border border-l-[3px] border-line bg-surface px-4 py-3 shadow-[0_8px_30px_rgba(0,0,0,0.12)] transition-opacity duration-300 '
        + (BORDER[type] ?? BORDER.info);

    const body = document.createElement('div');
    body.innerHTML = '<div class="text-[.85rem] font-bold"></div><div class="text-[.8rem] text-muted"></div>';
    body.children[0].textContent = title;
    body.children[1].textContent = message;

    const [iconName, iconTone] = ICON[type] ?? ICON.info;
    const icon = iconEl(iconName, `mt-px size-5 ${iconTone}`);
    const close = Object.assign(document.createElement('button'), { type: 'button', className: 'ml-auto text-faint transition-colors hover:text-fg', ariaLabel: 'Close' });
    close.append(iconEl('x', 'size-4'));
    close.addEventListener('click', () => toast.remove());

    toast.append(icon, body, close);
    document.getElementById('toast-container').append(toast);

    setTimeout(() => { toast.style.opacity = '0'; setTimeout(() => toast.remove(), 300); }, duration);
}
