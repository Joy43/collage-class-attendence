{{-- <x-alert type="success|error|warning">Message</x-alert> --}}
@props(['type' => 'success'])

@php
    $tone = match ($type) {
        'success' => 'bg-present-soft text-present border-present/30 shadow-xs',
        'error' => 'bg-absent-soft text-absent border-absent/30 shadow-xs',
        default => 'bg-late-soft text-late border-late/30 shadow-xs',
    };
    $icon = match ($type) { 'success' => 'circle-check', 'error' => 'circle-x', default => 'triangle-alert' };
@endphp

<div {{ $attributes->class("mb-5 flex items-center gap-3 rounded-[14px] border px-4 py-3 text-sm font-medium $tone") }} role="alert">
    <x-ui.icon :name="$icon" class="size-5" />
    <span>{{ $slot }}</span>
</div>
