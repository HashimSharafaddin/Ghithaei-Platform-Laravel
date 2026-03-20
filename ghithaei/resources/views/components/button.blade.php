@props([
    'size' => 'md',
    'variant' => 'primary',
    'startIcon' => null,
    'endIcon' => null,
    'disabled' => false,
])

<x-ui.button
    :size="$size"
    :variant="$variant"
    :startIcon="$startIcon"
    :endIcon="$endIcon"
    :disabled="$disabled"
    className="{{ $attributes->get('class') }}"
    {{ $attributes->except('class') }}
>
    {{ $slot }}
</x-ui.button>

