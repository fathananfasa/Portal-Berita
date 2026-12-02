@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded border border-signal-green/25 bg-moss-soft px-4 py-3 text-sm font-medium text-moss-dark']) }}>
        {{ $status }}
    </div>
@endif
