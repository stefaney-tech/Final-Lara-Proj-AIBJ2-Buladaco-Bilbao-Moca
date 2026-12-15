@props(['size' => 'h-24 w-24'])

<div class="relative {{ $size }} shrink-0 drop-shadow-[0_0_24px_rgba(152,195,112,0.45)]" aria-hidden="true">
    <div class="absolute inset-0 rounded-full bg-gradient-to-br from-[#98C370] to-[#5F7B47]"></div>
    <div class="absolute left-[27%] top-[12%] h-[76%] w-[46%] rounded-[50%] bg-[#DDE8D2]"></div>
    <img src="{{ asset('images/lately-logo.png') }}" alt=""
        class="brand-logo-image absolute inset-0 h-full w-full object-contain">
</div>
