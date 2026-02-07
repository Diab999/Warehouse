@php
    $label = match (true) {
        $stock == 0 => 'Out of Stock',
        $stock < 10 => 'Low Stock',
        default => 'In Stock'
    };
@endphp

<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
    @if($color === 'danger') bg-red-100 text-red-800
    @elseif($color === 'warning') bg-yellow-100 text-yellow-800
    @else bg-green-100 text-green-800
    @endif">
    {{ $stock }} - {{ $label }}
</span>
