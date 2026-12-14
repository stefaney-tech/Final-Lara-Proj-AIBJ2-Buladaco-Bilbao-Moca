@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-[#88B063] text-sm font-medium leading-5 text-[#1B1613] focus:outline-none focus:border-[#4A6636] transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-[#5A6352] hover:text-[#1B1613] hover:border-[#E2E8DC] focus:outline-none focus:text-[#1B1613] focus:border-[#E2E8DC] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
