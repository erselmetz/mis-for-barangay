<div>
    {{-- show top progress bar for button --}}
    <div wire:loading class="fixed top-0 left-0 w-full h-1 bg-blue-600 animate-[slide_2s_linear_infinite]"></div>
    
    {{-- Search Bar --}}
    <div class="flex items-center mb-4 gap-2">
        <input type="text" wire:model.debounce.500ms="query" placeholder="Search resident..."
            class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700 dark:text-gray-100 border-gray-300">

        <button wire:click="search" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow">
            Search
        </button>
    </div>
</div>