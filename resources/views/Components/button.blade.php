<a
    {{ $attributes->merge([
        'class' => 'inline-flex items-center px-4 py-2 text-sm font-medium
                    text-gray-700 bg-white border border-gray-300
                    hover:bg-gray-100 hover:text-gray-900
                    rounded-md',
    ]) }}>
    {{ $slot }}
</a>
