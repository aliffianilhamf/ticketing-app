@props(['label', 'active' => false])

<div @class([
    'badge badge-lg p-4 font-semibold transition-all duration-200 hover:scale-105 cursor-pointer',
    'bg-button-primary-blue text-white shadow-md' => $active, // Style saat aktif
    'badge-outline hover:bg-button-primary-blue hover:text-white hover:border-base-300' => !$active, // Style saat tidak aktif
])>
    {{ $label }}
</div>
