@props(['name', 'label'])

<div class="mb-4">
    <label for="{{ $name }}" class="mb-1 block text-sm font-medium text-gray-700">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}"
        @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
        {{ $attributes->merge(['class' => 'block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-base text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500']) }}>
        {{ $slot }}
    </select>
    @error($name)
        <p class="mt-1 text-sm text-red-600" id="{{ $name }}-error">{{ $message }}</p>
    @enderror
</div>
