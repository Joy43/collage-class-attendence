/** Lucide icons for JS-rendered markup. Add icons to the import + map as needed. */
import { createElement, BellOff, CircleCheck, CircleX, Info, SquarePen, Trash2, TriangleAlert, UserPlus, X } from 'lucide';

const ICONS = {
    'bell-off': BellOff, 'circle-check': CircleCheck, 'circle-x': CircleX, info: Info,
    'square-pen': SquarePen, 'trash-2': Trash2, 'triangle-alert': TriangleAlert, 'user-plus': UserPlus, x: X,
};

/** Returns an <svg> element. */
export function iconEl(name, className = 'size-4') {
    const el = createElement(ICONS[name]);
    el.removeAttribute('width');
    el.removeAttribute('height');
    el.setAttribute('class', `shrink-0 ${className}`);
    el.setAttribute('aria-hidden', 'true');
    return el;
}

/** Returns an SVG markup string (for template literals). */
export const iconHtml = (name, className) => iconEl(name, className).outerHTML;
