@props([
    'leadingAddOn' => false,
    'trailingAddOn' => false,
])

<x-input.field :leading-add-on="$leadingAddOn" :trailing-add-on="$trailingAddOn">
    <input type="email" {{ $attributes->merge(['class' => 'appearance-none block w-full border-none p-0 focus:outline-hidden focus:ring-0 placeholder-gray-400 text-gray-500 focus:text-gray-900']) }}>
</x-input.field>
