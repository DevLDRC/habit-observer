@props([
    'type' => 'submit',
])

<button type="{{ $type }}"
    {{ $attributes->merge(['class' => 'bg-white border-2 p-2 cursor-pointer hover:rounded-2xl transition-all']) }}>
    {{ $slot }}
</button>
