@props(['column', 'sort', 'direction'])

@php
    $active = $sort === $column;
    $next = $active && $direction === 'asc' ? 'desc' : 'asc';
@endphp
{{-- Link sorting: mempertahankan search/filter yang sedang aktif --}}
<a href="{{ route('products.index', array_merge(request()->query(), ['sort' => $column, 'direction' => $next, 'page' => null])) }}"
   class="{{ $active ? 'on' : '' }}">
    {{ $slot }} @if ($active){{ $direction === 'asc' ? '▲' : '▼' }}@endif
</a>
