<div>
    {{-- If your happiness depends on money, you will never be happy with yourself. --}}
    {{-- Show Top Progress Bar --}}
    <x-top-progress-bar />

    {{-- Tab Navigation --}}
    <div class="flex space-x-4 border-b mb-4">
        @auth
            <button wire:click="$set('active_tab', 'form')" class="px-4 py-2 font-medium rounded-t-lg {{ $active_tab === 'form'? 'bg-blue-600 text-white': 'bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-200' }}">
                + Issue Certificate
            </button>
        @endauth
        <!-- <button wire:click="$set('active_tab', 'list')" class="px-4 py-2 font-medium rounded-t-lg {{ $active_tab === 'list'? 'bg-blue-600 text-white': 'bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-200' }}">
            Certificates
        </button> -->
    </div>

    {{-- Certificates List --}}
    @if ($active_tab === 'list')
        <livewire:pages.certificates.list-certificates />
    @endif

    {{-- Add / Issue Certificate Form --}}
    @if ($active_tab === 'form')
        <livewire:pages.certificates.add-certificates />
    @endif

    {{-- Edit Certificate Details --}}
    @if ($active_tab === 'edit_certificate_details')
        <livewire:pages.certificates.edit-certificates :selected_certificate_id="$selected_certificate_id" />
    @endif
</div>