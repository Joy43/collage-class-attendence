{{-- Dashboard KPI tile. tone: primary | present | absent | late | leave | holiday --}}
@props(['tone' => 'primary', 'icon', 'label', 'value', 'footer' => null, 'progress' => null])

@php
    $tones = [
        'primary' => ['bar' => 'bg-primary', 'icon' => 'bg-primary-soft text-primary border border-primary/20'],
        'present' => ['bar' => 'bg-present', 'icon' => 'bg-present-soft text-present border border-present/20'],
        'absent' => ['bar' => 'bg-absent', 'icon' => 'bg-absent-soft text-absent border border-absent/20'],
        'late' => ['bar' => 'bg-late', 'icon' => 'bg-late-soft text-late border border-late/20'],
        'leave' => ['bar' => 'bg-leave', 'icon' => 'bg-leave-soft text-leave border border-leave/20'],
        'holiday' => ['bar' => 'bg-primary', 'icon' => 'bg-primary-soft text-primary border border-primary/20'],
    ][$tone];
@endphp

<div class="group relative flex flex-col gap-3 overflow-hidden rounded-[16px] border border-line bg-surface p-5 shadow-[0_2px_10px_rgba(0,0,0,0.04)] transition-all duration-200 hover:-translate-y-1 hover:border-primary/40 hover:shadow-[0_8px_24px_rgba(0,113,227,0.12)]">
    <div class="absolute inset-x-0 top-0 h-[3px] {{ $tones['bar'] }}"></div>
    <div class="absolute top-4 right-4 flex size-11 items-center justify-center rounded-[12px] transition-transform duration-200 group-hover:scale-110 {{ $tones['icon'] }}"><x-ui.icon :name="$icon" class="size-[22px]" /></div>
    <div class="text-[.72rem] font-bold tracking-wider text-muted uppercase">{{ $label }}</div>
    <div class="text-[2.1rem] font-black tracking-tight text-fg">{{ $value }}</div>
    @if ($footer) <div class="text-xs text-muted">{{ $footer }}</div> @endif
    @if ($progress !== null)
        <div class="mt-1 h-1.5 overflow-hidden rounded-full bg-background-secondary">
            <div class="h-full rounded-full transition-[width] duration-500 {{ $tones['bar'] }}" style="width: {{ (int) $progress }}%"></div>
        </div>
    @endif
</div>
