@props([
    'direction' => 'vertical',
    'gap' => '4',
    'align' => 'stretch',
    'justify' => 'start',
    'wrap' => false,
    'as' => 'div',
])

@php
    $isRow = $direction === 'horizontal' || $direction === 'row';
    $gaps = ['0'=>'gap-0','1'=>'gap-1','2'=>'gap-2','3'=>'gap-3','4'=>'gap-4','5'=>'gap-5','6'=>'gap-6','8'=>'gap-8','10'=>'gap-10'];
    $aligns = ['start'=>'items-start','center'=>'items-center','end'=>'items-end','stretch'=>'items-stretch','baseline'=>'items-baseline'];
    $justifies = ['start'=>'justify-start','center'=>'justify-center','end'=>'justify-end','between'=>'justify-between','around'=>'justify-around'];
    $gapClass = $gaps[(string) $gap] ?? 'gap-4';
    $alignClass = $aligns[$align] ?? 'items-stretch';
    $justifyClass = $justifies[$justify] ?? 'justify-start';
    $tag = $as;
@endphp

<{{ $tag }} {{ $attributes->class(['flex', $isRow ? 'flex-row' : 'flex-col', $gapClass, $alignClass, $justifyClass, $wrap ? 'flex-wrap' : '']) }}>
    {{ $slot }}
</{{ $tag }}>
