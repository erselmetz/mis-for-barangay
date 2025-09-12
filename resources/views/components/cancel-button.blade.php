<button {{ $attributes->merge(['type'=>'button','class'=>'px-4 py-2 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600']) }}>
    {{ $slot }}
</button>