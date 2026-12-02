@props(['class' => 'h-9 w-9'])

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 40 40" fill="none" aria-hidden="true">
    <rect x="1.5" y="1.5" width="37" height="37" rx="4" stroke="currentColor" stroke-width="2.5" />
    <rect x="8" y="10" width="15" height="3.5" fill="#C8401A" />
    <rect x="8" y="17.5" width="24" height="3.5" fill="currentColor" />
    <rect x="8" y="25" width="12" height="3.5" fill="currentColor" opacity="0.55" />
</svg>
