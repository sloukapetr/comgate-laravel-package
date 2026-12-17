@props([
    'tone' => 'light',
    'methods' => ['visa', 'mastercard'],
    'comgate' => false,
    'height' => 24,
])

<div {{ $attributes->merge(['style' => 'display: flex; flex-wrap: wrap; align-items: center; gap: 12px']) }}>
    @foreach ($methods as $method)
        <x-comgate::logo :name="$method" :tone="$tone" :height="$height" />
    @endforeach

    @if ($comgate)
        <a href="https://www.comgate.eu" target="_blank" rel="noopener">
            <x-comgate::logo name="comgate-horizontal" :tone="$tone" :height="$height" />
        </a>
    @endif

    @if (! $slot->isEmpty())
        <div style="flex-basis: 100%">{{ $slot }}</div>
    @endif
</div>
