@props([
    'striped' => false,
    'hover' => true,
    'compact' => false,
    'empty' => false,
    'emptyTitle' => 'Aucune donnée',
    'emptyDescription' => 'Il n\'y a rien à afficher pour le moment.',
])

@php
    $cell = $compact ? '[&_td]:px-3 [&_td]:py-2 [&_th]:px-3 [&_th]:py-2' : '[&_td]:px-4 [&_td]:py-3 [&_th]:px-4 [&_th]:py-3';
@endphp

<div {{ $attributes->class(['w-full overflow-hidden rounded-xl border border-ui-border bg-white dark:border-zinc-800 dark:bg-zinc-900']) }}>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-ui-border text-sm dark:divide-zinc-800 {{ $cell }}">
            @isset($head)
                <thead class="bg-slate-50 text-left text-xs font-semibold text-ui-muted dark:bg-zinc-950/40 dark:text-zinc-400">
                    {{ $head }}
                </thead>
            @endisset

            <tbody class="divide-y divide-ui-border dark:divide-zinc-800 [&_td]:align-middle [&_th]:align-middle {{ $striped ? '[&>tr:nth-child(even)]:bg-slate-50/60 dark:[&>tr:nth-child(even)]:bg-zinc-950/20' : '' }} {{ $hover ? '[&>tr:hover]:bg-slate-50 dark:[&>tr:hover]:bg-zinc-800/40' : '' }}">
                @if($empty)
                    <tr>
                        <td colspan="100%" class="px-6 py-10">
                            <div class="mx-auto max-w-sm text-center">
                                <p class="font-medium text-ui-text dark:text-zinc-100">{{ $emptyTitle }}</p>
                                <p class="mt-1 text-sm text-ui-muted dark:text-zinc-400">{{ $emptyDescription }}</p>
                                @isset($emptyAction)
                                    <div class="mt-4">{{ $emptyAction }}</div>
                                @endisset
                            </div>
                        </td>
                    </tr>
                @else
                    {{ $slot }}
                @endif
            </tbody>

            @isset($foot)
                <tfoot class="bg-slate-50/70 dark:bg-zinc-950/30">
                    {{ $foot }}
                </tfoot>
            @endisset
        </table>
    </div>
</div>
