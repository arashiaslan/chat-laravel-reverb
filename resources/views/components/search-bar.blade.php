@props(['placeholder' => 'Search messages...', 'wire:model' => 'search'])

<div class="w-full">
    <input
        type="text"
        {{ $attributes->merge(['class' => 'w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500']) }}
        placeholder="{{ $placeholder }}"
        {{ $attributes }}
    />
</div>