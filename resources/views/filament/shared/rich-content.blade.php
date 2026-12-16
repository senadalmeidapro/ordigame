<div class="fi-prose max-w-none">
    @if (filled($contentHtml))
        {!! $contentHtml !!}
    @else
        <span class="text-gray-500">{{ $emptyMessage ?? 'Aucun contenu renseigné.' }}</span>
    @endif
</div>
