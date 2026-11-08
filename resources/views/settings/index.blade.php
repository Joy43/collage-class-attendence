@php
    $tabs = ['faculty' => ['Faculty Users', 'users'], 'sessions' => ['Academic Sessions', 'calendar-days'], 'courses' => ['Courses', 'book-open']];
@endphp

<x-layouts.app title="Settings">
    <x-page-header title="Settings Configuration" :crumbs="['System', 'Settings']" />

    <div class="mb-5 flex gap-1.5 overflow-x-auto border-b border-line pb-px">
        @foreach ($tabs as $key => [$label, $tabIcon])
            <a href="{{ route('settings.index', ['tab' => $key]) }}"
               class="-mb-px rounded-t-[12px] border border-b-0 px-5 inline-flex items-center gap-2 py-2.5 text-sm font-bold whitespace-nowrap transition-all duration-150 {{ $tab === $key ? 'border-line border-b-transparent bg-surface text-primary shadow-xs' : 'border-transparent text-muted hover:bg-background-secondary hover:text-fg' }}"><x-ui.icon :name="$tabIcon" class="size-4" />{{ $label }}</a>
        @endforeach
    </div>

    @include("settings.partials.{$tab}")
</x-layouts.app>
