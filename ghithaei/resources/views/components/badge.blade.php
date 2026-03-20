@props([
    'variant' => 'light',
    'size' => 'md',
    'color' => 'primary',
])

<x-ui.badge
    :variant="$variant"
    :size="$size"
    :color="$color"
    {{ $attributes }}
>
    {{ $slot }}
</x-ui.badge>

