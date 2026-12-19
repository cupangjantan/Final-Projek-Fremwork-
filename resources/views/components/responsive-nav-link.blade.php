@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full px-4 py-2.5 rounded-full text-start text-base font-medium bg-gray-900 text-white transition'
            : 'block w-full px-4 py-2.5 rounded-full text-start text-base font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
