@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-[#88B063] text-start text-base font-medium text-[#1B1613] bg-[#F4F7F0] focus:outline-none focus:text-[#1B1613] focus:bg-[#E9EEDD] focus:border-[#4A6636] transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-[#5A6352] hover:text-[#1B1613] hover:bg-[#F4F7F0] hover:border-[#E2E8DC] focus:outline-none focus:text-[#1B1613] focus:bg-[#F4F7F0] focus:border-[#E2E8DC] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
