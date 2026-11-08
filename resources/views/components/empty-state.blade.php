{{-- <x-empty-state icon="users" title="No students yet">Helpful hint</x-empty-state> --}}
@props(['icon' => 'inbox', 'title'])

<div {{ $attributes->class('px-6 py-14 text-center text-sm text-muted') }}>
    <div class="mx-auto mb-4 flex size-16 items-center justify-center rounded-full bg-background-secondary text-faint"><x-ui.icon :name="$icon" class="size-8" /></div>
    <div class="mb-1.5 text-base font-bold text-fg">{{ $title }}</div>
    @if (! $slot->isEmpty()) <p>{{ $slot }}</p> @endif
</div>
