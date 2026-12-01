@props(['of'])
@php
    $map = ['aman' => ['b-ok', 'Aman'], 'menipis' => ['b-warn', 'Menipis'], 'habis' => ['b-bad', 'Habis']];
    [$cls, $txt] = $map[$of];
@endphp
<span class="b {{ $cls }}">{{ $txt }}</span>
