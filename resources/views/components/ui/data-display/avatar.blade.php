@props([
    'src' => null,
    'alt' => '',
    'name' => null,
    'size' => 'md',
    'status' => null,
    'rounded' => 'full',
])

@php
    $sizes = [
        'xs' => 'size-6 text-[10px]', 'sm' => 'size-8 text-xs', 'md' => 'size-10 text-sm',
        'lg' => 'size-12 text-base', 'xl' => 'size-16 text-lg',
    ];
    $statusSizes = ['xs' => 'size-1.5', 'sm' => 'size-2', 'md' => 'size-2.5', 'lg' => 'size-3', 'xl' => 'size-3.5'];
    $statusColors = [
        'online' => 'bg-green-500', 'offline' => 'bg-slate-400', 'busy' => 'bg-red-500', 'away' => 'bg-amber-400',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    $statusSize = $statusSizes[$size] ?? $statusSizes['md'];
    $statusColor = $status ? ($statusColors[$status] ?? $status) : null;
    $roundedClass = $rounded === 'md' ? 'rounded-md' : ($rounded === 'lg' ? 'rounded-lg' : 'rounded-full');
    $initials = collect(preg_split('/\s+/', trim((string) $name)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
@endphp

<span {{ $attributes->class(['relative inline-flex shrink-0 align-middle']) }}>
    <span class="{{ $sizeClass }} {{ $roundedClass }} inline-flex items-center justify-center overflow-hidden bg-slate-200 text-slate-700 font-semibold ring-1 ring-black/5 dark:bg-zinc-700 dark:text-zinc-100 dark:ring-white/10">
        @if($src)
            <img src="{{ $src }}" alt="{{ $alt ?: ($name ?? 'Avatar') }}" class="size-full object-cover" loading="lazy" />
        @elseif($initials)
            <span aria-hidden="true">{{ $initials }}</span>
            <span class="sr-only">{{ $name }}</span>
        @else
            <svg class="size-2/3 text-slate-400 dark:text-zinc-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-5.5-2.5a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0zM10 12a5.99 5.99 0 00-4.793 2.39A6.483 6.483 0 0010 16.5a6.483 6.483 0 004.793-2.11A5.99 5.99 0 0010 12z" clip-rule="evenodd"/>
            </svg>
            <span class="sr-only">{{ $name ?? 'Avatar' }}</span>
        @endif
    </span>
    @if($status)
        <span class="absolute bottom-0 right-0 block {{ $statusSize }} {{ $rounded === 'full' ? 'rounded-full' : 'rounded-sm' }} {{ $statusColor }} ring-2 ring-white dark:ring-zinc-900" aria-label="Statut: {{ $status }}"></span>
    @endif
</span>
