@props(['class' => 'h-9 w-auto'])

<img
    src="{{ asset('assets/winnicode.webp') }}"
    alt="{{ config('app.name', 'WinniCode') }}"
    decoding="async"
    {{ $attributes->merge(['class' => $class]) }}
/>
