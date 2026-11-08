@props([
    'size' => 'size-10',
    'rounded' => 'rounded-xl',
])

<div {{ $attributes->class(["flex $size shrink-0 items-center justify-center $rounded overflow-hidden bg-gradient-to-br from-[#0071E3] to-[#005BB5] shadow-xs"]) }}>
    <svg viewBox="0 0 48 48" fill="none" class="size-full p-1.5" xmlns="http://www.w3.org/2000/svg">
        <!-- Clipboard card -->
        <rect x="11" y="10" width="26" height="30" rx="4.5" fill="white" fill-opacity="0.18"/>
        <rect x="11" y="10" width="26" height="30" rx="4.5" stroke="white" stroke-width="2"/>
        <!-- Clip header -->
        <rect x="18" y="7" width="12" height="5.5" rx="2" fill="white"/>
        <!-- Checkmark on card -->
        <path d="M17.5 20.5L21.5 24.5L29.5 16.5" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
        <!-- Attendance list lines -->
        <line x1="17" y1="29.5" x2="31" y2="29.5" stroke="white" stroke-width="2" stroke-linecap="round"/>
        <line x1="17" y1="34.5" x2="26" y2="34.5" stroke="white" stroke-width="2" stroke-linecap="round"/>
    </svg>
</div>
