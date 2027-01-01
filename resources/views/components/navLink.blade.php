@props([
    'active' => false,
    'hoverBackground' => false,
    'activeBackground' => false,
    ])

<a {{ $attributes->class([
    'transition-transform duration-200 ease-in-out hover:scale-105 hover:font-bold',
    'rounded-lg hover:bg-purple-500 p-2' => $hoverBackground,
    'font-bold rounded-lg bg-purple-500 p-2' => $active && $activeBackground,
    'font-bold' => $active,
]) }}>
    {{ $slot }}
</a>
