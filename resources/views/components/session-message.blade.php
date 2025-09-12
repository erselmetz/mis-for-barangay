@if (session()->has('message'))
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition
        class="p-3 mb-4 text-sm text-green-700 bg-green-100 border border-green-300 rounded-lg dark:bg-green-800 dark:text-green-200 dark:border-green-600">
        {{ session('message') }}
    </div>
@endif