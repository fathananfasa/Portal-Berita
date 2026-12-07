@props(['class' => 'h-10 w-auto'])

<img
    src="{{ asset('assets/Gaskabar.webp') }}"
    alt="{{ config('app.name', 'Gaskabar') }}"
    decoding="async"
    {{ $attributes->merge(['class' => $class]) }}
/>
