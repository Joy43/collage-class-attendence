@props(['name'])
@php
// Maps the app's semantic icon names to Lucide icons (mallardduck/blade-lucide-icons).
$map = [
    'grid' => 'layout-dashboard',
    'clipboard' => 'clipboard-check',
    'users' => 'users',
    'book' => 'book-open',
    'bar-chart' => 'chart-column',
    'settings' => 'settings',
    'bell' => 'bell',
    'search' => 'search',
    'sun' => 'sun',
    'moon' => 'moon',
    'mail' => 'mail',
    'log-out' => 'log-out',
    'user-plus' => 'user-plus',
    'menu' => 'menu',
    'check' => 'check',
    'download' => 'download',
    'edit' => 'square-pen',
    'trash' => 'trash-2',
    'eye' => 'eye',
    'calendar' => 'calendar-days',
    'x' => 'x',
    'clock' => 'clock',
    'filter' => 'funnel',
    'chevron-down' => 'chevron-down',
    'chevron-right' => 'chevron-right',
    'chevron-left' => 'chevron-left',
    'sparkles' => 'sparkles',
    'trending-up' => 'trending-up',
    'file-text' => 'file-text',
    'shield' => 'shield-check',
    'arrow-up-right' => 'arrow-up-right',
    'plus' => 'plus',
];
@endphp
{{ svg('lucide-'.($map[$name] ?? $name), 'size-4 shrink-0 transition-transform duration-150 '.$attributes->get('class'), ['aria-hidden' => 'true']) }}
