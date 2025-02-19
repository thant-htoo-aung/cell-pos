<select {{ $attributes->merge(['class' => 'block w-full mt-1 border-gray-300 rounded-md shadow-sm p-2']) }}>
    {{ $slot }}
</select>