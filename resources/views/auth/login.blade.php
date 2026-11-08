<x-layouts.guest title="Faculty Login">
    <div class="flex w-full max-w-[430px] flex-col rounded-[22px] border border-line bg-surface p-8 sm:p-10 shadow-[0_12px_40px_rgba(0,0,0,0.08)]">
        <div class="mb-8 text-center">
            <div class="mb-4 inline-flex size-14 items-center justify-center rounded-2xl bg-primary text-2xl font-black text-white shadow-[0_4px_16px_rgba(0,113,227,0.35)]">
                A
            </div>
            <h1 class="mb-2 text-2xl font-extrabold tracking-tight text-fg">Faculty Portal</h1>
            <p class="text-sm font-medium text-muted">Sign in to manage student attendance</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 flex items-center gap-2.5 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm font-medium text-red-600">
                <x-ui.icon name="triangle-alert" class="size-5" />
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            @php
                $input = 'w-full rounded-xl border border-line bg-background-secondary px-4 py-3 text-[.95rem] text-fg outline-hidden transition-all duration-200 placeholder:text-muted/60 focus:border-primary focus:bg-surface focus:ring-[3px] focus:ring-primary/15';
                $label = 'text-[.78rem] font-bold tracking-wider text-muted uppercase';
            @endphp

            <div class="mb-5 flex flex-col gap-2">
                <label for="user_name" class="{{ $label }}">Username</label>
                <input type="text" id="user_name" name="user_name" value="{{ old('user_name') }}" placeholder="Enter username" required autofocus autocomplete="username" class="{{ $input }}">
            </div>

            <div class="mb-7 flex flex-col gap-2">
                <label for="password" class="{{ $label }}">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter password" required autocomplete="current-password" class="{{ $input }}">
            </div>

            <button type="submit" class="w-full rounded-xl bg-primary p-3.5 text-base font-bold text-white shadow-[0_4px_14px_rgba(0,113,227,0.3)] transition-all duration-200 hover:bg-primary-hover hover:-translate-y-px hover:shadow-[0_6px_20px_rgba(0,113,227,0.4)] active:scale-[.98]">
                Sign In
            </button>
        </form>
    </div>
</x-layouts.guest>
