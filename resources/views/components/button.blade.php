{{--
    <x-button variant="primary" size="sm">Save</x-button>
    <x-button href="/somewhere" variant="secondary">Link styled as button</x-button>

    variant: primary | secondary | ghost | danger | danger-soft | gradient | gradient-green | gradient-red | cancel | icon
    size:    md (default) | sm | lg
--}}
@props(['variant' => 'primary', 'size' => 'md', 'href' => null, 'type' => 'button'])

@php
    $variants = [
        'primary' => 'bg-primary text-white shadow-[0_2px_8px_rgba(0,113,227,0.3)] hover:bg-primary-hover hover:-translate-y-px hover:shadow-[0_4px_14px_rgba(0,113,227,0.4)]',
        'secondary' => 'border-line! bg-background-secondary text-fg shadow-xs hover:border-primary/40! hover:bg-surface hover:text-primary hover:-translate-y-px',
        'ghost' => 'bg-transparent text-muted hover:border-line hover:bg-background-secondary hover:text-fg',
        'danger' => 'bg-absent text-white shadow-[0_2px_8px_rgba(255,59,48,0.3)] hover:opacity-90 hover:-translate-y-px',
        'danger-soft' => 'border-absent/30! bg-absent-soft text-absent hover:border-absent/60! hover:bg-absent/20 hover:-translate-y-px',
        'gradient' => 'bg-primary text-white font-bold tracking-wide shadow-[0_2px_10px_rgba(0,113,227,0.35)] hover:bg-primary-hover hover:-translate-y-px hover:shadow-[0_4px_16px_rgba(0,113,227,0.45)] active:scale-[.97]',
        'gradient-green' => 'bg-present text-white font-bold tracking-wide shadow-[0_2px_10px_rgba(52,199,89,0.3)] hover:opacity-90 hover:-translate-y-px active:scale-[.97]',
        'gradient-red' => 'bg-absent text-white font-bold tracking-wide shadow-[0_2px_10px_rgba(255,59,48,0.3)] hover:opacity-90 hover:-translate-y-px active:scale-[.97]',
        'cancel' => 'border-line! bg-background-secondary text-muted hover:border-line hover:bg-surface hover:text-fg hover:-translate-y-px active:scale-[.97]',
        'icon' => 'size-8 sm:size-9 rounded-lg border-line! bg-surface text-muted hover:border-primary/50! hover:bg-background-secondary hover:text-primary hover:shadow-xs [&_svg]:size-3.5 sm:[&_svg]:size-4',
    ];
    $sizes = [
        'md' => 'px-4 py-2 text-sm rounded-[12px]',
        'sm' => 'px-3 py-1.5 text-xs rounded-[10px]',
        'lg' => 'px-6 py-3 text-base rounded-[14px]',
    ];
    $classes = 'inline-flex items-center justify-center gap-2 border border-transparent font-semibold leading-snug whitespace-nowrap transition-all duration-150 active:scale-[.98] '
        . $variants[$variant] . ' ' . ($variant === 'icon' ? '' : $sizes[$size]);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif
