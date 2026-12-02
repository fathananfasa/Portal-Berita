@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block border-l-2 border-accent bg-paper-deep py-2 pe-4 ps-3 text-base font-semibold text-ink focus:outline-none transition duration-150 ease-in-out'
            : 'block border-l-2 border-transparent py-2 pe-4 ps-3 text-base font-medium text-ink-muted hover:border-line-strong hover:bg-paper-deep hover:text-ink focus:outline-none transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
