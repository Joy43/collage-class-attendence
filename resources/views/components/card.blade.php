{{--
    <x-card title="Session Details">
        <x-slot:actions> …header right side… </x-slot:actions>
        <x-slot:toolbar> …search/filters row… </x-slot:toolbar>
        body
        <x-slot:footer> … </x-slot:footer>
    </x-card>
    Pass :flush="true" to drop body padding (tables, lists).
--}}
@props(['title' => null, 'icon' => null, 'flush' => false])

<div {{ $attributes->class('overflow-hidden rounded-[16px] border border-line bg-surface shadow-[0_2px_10px_rgba(0,0,0,0.04)] transition-all duration-200') }}>
    @if ($title || isset($actions))
        <div class="flex flex-wrap items-center justify-between gap-2.5 border-b border-line px-5 py-4">
            <span class="flex items-center gap-2 text-[.925rem] font-bold tracking-tight text-fg">@if ($icon)<x-ui.icon :name="$icon" class="size-[18px] text-primary" />@endif{{ $title }}</span>
            {{ $actions ?? '' }}
        </div>
    @endif

    @isset($toolbar)
        <div class="flex flex-wrap items-center gap-2.5 border-b border-line bg-background-secondary/60 px-4 py-3">{{ $toolbar }}</div>
    @endisset

    <div @class(['p-5' => ! $flush])>{{ $slot }}</div>

    @isset($footer)
        <div class="border-t border-line bg-background-secondary/30 px-5 py-3 text-[.8rem] text-muted">{{ $footer }}</div>
    @endisset
</div>
