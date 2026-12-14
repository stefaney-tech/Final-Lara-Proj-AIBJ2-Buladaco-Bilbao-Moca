@props(['user'])

@if ($user->avatar_url)
    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
        {{ $attributes->merge(['class' => 'rounded-full object-cover']) }}>
@else
    <span role="img" aria-label="Avatar for {{ $user->name }}"
        {{ $attributes->merge(['class' => 'flex shrink-0 items-center justify-center rounded-full bg-[#F4F7F0] font-bold text-[#1B1613]']) }}>
        {{ $user->initials }}
    </span>
@endif
