@php
    $iconBtn = 'relative flex size-9 sm:size-10 items-center justify-center rounded-xl border border-line bg-surface text-muted transition-all duration-150 hover:border-primary/40 hover:bg-background-secondary hover:text-fg hover:shadow-xs active:scale-95 [&_svg]:size-[18px] sm:[&_svg]:size-[19px]';
@endphp

<header class="flex h-16 shrink-0 items-center gap-3 border-b border-line bg-surface px-4 sm:px-6">
    <button type="button" id="menu-btn" class="{{ $iconBtn }} lg:hidden" aria-label="Open navigation menu">
        <x-ui.icon name="menu" />
    </button>

    <div class="flex max-w-[380px] grow items-center gap-2.5 rounded-full border border-line bg-background-secondary px-4 py-2 transition-all duration-200 focus-within:border-primary focus-within:bg-surface focus-within:ring-[3px] focus-within:ring-primary/15">
        <x-ui.icon name="search" class="size-4 shrink-0 text-muted" />
        <input type="text" placeholder="Search students, courses…" class="w-full border-0 bg-transparent text-sm text-fg outline-hidden placeholder:text-muted">
    </div>

    <div class="ml-auto flex items-center gap-2">
        {{-- Notification bell + dropdown (populated by resources/js/notifications.js) --}}
        <div class="relative" id="notif-wrap">
            <button type="button" id="notif-btn" title="Notifications" class="{{ $iconBtn }}">
                <x-ui.icon name="bell" />
                <span id="notif-dot" class="absolute top-2 right-2 hidden size-2 rounded-full border border-surface bg-primary shadow-xs"></span>
            </button>
            <span id="notif-badge" class="pointer-events-none absolute -top-1 -right-1 hidden h-[18px] min-w-[18px] items-center justify-center rounded-full border-2 border-surface bg-primary px-1 text-[.65rem] leading-none font-black text-white shadow-xs">0</span>

            <div id="notif-panel" class="absolute top-[calc(100%+12px)] right-0 z-[9999] hidden w-[min(380px,calc(100vw-2rem))] overflow-hidden rounded-[18px] border border-line bg-surface shadow-[0_12px_40px_rgba(0,0,0,0.12)]">
                <div class="flex items-center justify-between border-b border-line px-5 py-4">
                    <div class="flex items-center gap-2">
                        <span class="text-base font-bold text-fg">Notifications</span>
                        <span class="size-2 rounded-full bg-primary"></span>
                    </div>
                    <button type="button" id="notif-mark-all" class="text-xs font-bold text-primary transition-colors hover:underline">Mark all read</button>
                </div>
                <div id="notif-list" class="scroll-thin max-h-[380px] overflow-y-auto">
                    <div class="p-8 text-center text-sm text-muted">No notifications yet</div>
                </div>
                <div class="flex items-center justify-between border-t border-line bg-background-secondary/50 px-5 py-3 text-xs">
                    <button type="button" id="notif-clear-read" class="font-medium text-muted transition-colors hover:text-fg">Clear read</button>
                    <a href="{{ route('notifications.index') }}" class="font-bold text-primary transition-colors hover:underline">View all <x-ui.icon name="arrow-right" class="inline size-3.5" /></a>
                </div>
            </div>
        </div>

        <button type="button" id="theme-btn" title="Toggle theme" class="{{ $iconBtn }}">
            <x-ui.icon name="moon" class="dark:hidden" />
            <x-ui.icon name="sun" class="hidden text-primary dark:block" />
        </button>

        <div class="mx-1 h-6 w-px bg-line"></div>

        <x-avatar :text="auth()->user()->initials()" size="size-9 sm:size-10 text-[.825rem]" title="{{ auth()->user()->user_name }}" class="border-2 border-line/80 shadow-xs transition-all duration-200 hover:scale-105 hover:border-primary" />
    </div>
</header>
