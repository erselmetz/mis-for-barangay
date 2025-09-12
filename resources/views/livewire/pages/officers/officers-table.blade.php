<div>
    {{-- show top progress bar for button --}}
    <x-top-progress-bar/>
    {{-- Tab Navigation --}}
    <div class="flex space-x-4 border-b mb-4">
        <button wire:click="$set('active_tab', 'list')"
            class="px-4 py-2 font-medium rounded-t-lg 
                {{ $active_tab === 'list' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-200' }}">
            Barangay Officers
        </button>

        @auth
            <button wire:click="$set('active_tab', 'form')"
                class="px-4 py-2 font-medium rounded-t-lg 
                                    {{ $active_tab === 'form' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-200' }}">
                + Add Officer
            </button>
        @endauth
    </div>

    {{-- Add Officer Form --}}
    @if ($active_tab === 'form')
        <livewire:pages.officers.add-officers />
    @endif

    {{-- Officers Table --}}
    @if ($active_tab === 'list')
        <livewire:pages.officers.list-officers />
    @endif
    {{-- Edit Officers Details --}}
    @if ($active_tab === 'edit_officers_details')
        <livewire:pages.officers.edit-officer :selected_officer_id="$selected_officer_id"/>
    @endif
</div>