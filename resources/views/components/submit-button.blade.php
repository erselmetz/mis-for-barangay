<button {{ $attributes->merge(['type'=>'submit','class'=>'px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700']) }}>
    {{ $slot }}
</button>