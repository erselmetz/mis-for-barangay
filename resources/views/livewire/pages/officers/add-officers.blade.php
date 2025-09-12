<div>
    {{-- show top progress bar for button --}}
    <x-top-progress-bar/>
    {{-- The Master doesn't talk, he acts. --}}
    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg w-full">
        <x-session-message/>
        <h2 class="text-xl font-semibold mb-4 text-gray-800 dark:text-gray-100">Add Officer</h2>
        <!-- Searchable Resident Dropdown -->
        <div class="relative">
            <label class="block text-sm text-gray-600 dark:text-gray-300">Select Resident</label>
            <div class="flex gap-2">
                <input type="text" wire:model="searchResident" placeholder="Type resident name..."
                    class="w-full rounded border-gray-300 dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                <button type="button" wire:click="$toggle('showResidents')"
                    class="px-3 py-1 bg-blue-600 text-white rounded">
                    Show
                </button>
            </div>

            @if($showResidents && !empty($searchResident) && count($residents) > 0)
                <div class="absolute z-10 w-full bg-white dark:bg-gray-700 border rounded mt-1 max-h-40 overflow-y-auto">
                    @foreach($residents as $resident)
                        <div wire:click="selectResident({{ $resident->id }})"
                            class="px-3 py-2 hover:bg-gray-200 dark:hover:bg-gray-600 cursor-pointer">
                            {{ $resident->first_name }} {{ $resident->last_name }}
                        </div>
                    @endforeach
                </div>
            @endif

            @error('resident_id')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>
        <form wire:submit.prevent="save" class="space-y-4">
            <!-- Position -->
            <div>
                <label class="block text-sm">Position</label>
                <input type="text" wire:model="position"
                    class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white" />
                @error('position') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Term -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm">Term Start</label>
                    <input type="date" wire:model="term_start"
                        class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white" />
                </div>
                <div>
                    <label class="block text-sm">Term End</label>
                    <input type="date" wire:model="term_end"
                        class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white" />
                </div>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm">Status</label>
                <select wire:model="status" class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white">
                    <option value="">-- Select --</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <!-- Remarks -->
            <div>
                <label class="block text-sm">Remarks</label>
                <input type="text" wire:model="remarks"
                    class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white" />
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" wire:click="$dispatch('switch_tab', {tab:'list'})"
                    class="px-4 py-2 bg-gray-500 text-white rounded">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">Save</button>
            </div>
        </form>
    </div>
</div>