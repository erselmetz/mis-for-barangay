<div>
    {{-- Success is as dangerous as failure. --}}
    {{-- The Master doesn't talk, he acts. --}}
    {{-- show top progress bar for button --}}
    <x-top-progress-bar/>
    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg w-full">
        <x-session-message />
        <h2 class="text-xl font-semibold mb-4 text-gray-800 dark:text-gray-100">Edit Officer</h2>
        <!-- Searchable Resident Dropdown -->
        <div class="relative">
            <label class="block text-sm text-gray-600 dark:text-gray-300">Officer name</label>
            <div class="flex gap-2">
                <input type="text" value="{{ $officer->resident->first_name }} {{ $officer->resident->last_name }}"
                    class="w-full rounded border-gray-300 dark:bg-gray-700 text-gray-900 dark:text-gray-100" disabled>
            </div>
        </div>
        <form wire:submit.prevent="saveEditedOfficer" class="space-y-4">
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
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">Save</button>
            </div>
        </form>
    </div>
</div>