<button class=
"rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold
 text-white shadow-sm hover:bg-indigo-500">
    Save
</button>

<button
    {{ $attributes->merge(['class' => 'rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500']) }}>
    {{ $slot }}
</button>
