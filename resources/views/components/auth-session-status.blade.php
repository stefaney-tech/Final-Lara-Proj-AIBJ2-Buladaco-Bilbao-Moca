@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-full bg-[#88B063]/20 px-4 py-2 text-sm font-semibold text-[#DDEFC8]']) }}>
        {{ $status }}
    </div>
@endif
