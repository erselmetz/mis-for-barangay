<div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg w-full">
    <x-top-progress-bar />
    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6 border border-gray-200 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
            Issue New Certificate
        </h3>
        <x-session-message/>
        <form wire:submit.prevent="saveIssuedCertificate">
            {{-- Resident Name --}}
            <div class="mb-4 relative">
                <label class="block text-sm text-gray-600 dark:text-gray-300">Select Resident</label>
                <div class="flex gap-2">
                    <input type="text" wire:model="search_resident" placeholder="Type resident name..."
                        class="w-full rounded border-gray-300 dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                    <button type="button" wire:click="$toggle('show_residents')"
                        class="px-3 py-1 bg-blue-600 text-white rounded">
                        Show
                    </button>
                </div>

                @if($show_residents && !empty($search_resident) && count($residents) > 0)
                    <div class="absolute z-10 w-full bg-white dark:bg-gray-700 border rounded mt-1 max-h-40 overflow-y-auto">
                        @foreach($residents as $resident)
                            <div wire:click="select_resident({{ $resident->id }})"
                                class="px-3 py-2 hover:bg-gray-200 dark:hover:bg-gray-600 cursor-pointer">
                                {{ $resident->first_name }} {{ $resident->last_name }}
                            </div>
                        @endforeach
                    </div>
                @endif

                @error('resident') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>

            {{-- Certificate Type --}}
            <div class="mb-4">
                <label for="certificate_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Certificate Type
                </label>
                <select wire:model="certificate_type" id="certificate_type"
                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                    <option value="">-- Select Certificate Type --</option>
                    <option value="Barangay Clearance">Barangay Clearance</option>
                    <option value="Certificate of Residency">Certificate of Residency</option>
                    <option value="Certificate of Indigency">Certificate of Indigency</option>
                    <option value="Certificate of Good Moral">Certificate of Good Moral</option>
                </select>
                @error('certificate_type') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>

            {{-- Purpose --}}
            <div class="mb-4">
                <label for="purpose" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Purpose
                </label>
                <input type="text" wire:model="purpose" id="purpose"
                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200"
                    placeholder="e.g., Employment, School, ID Application">
                @error('purpose') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>

            {{-- Date Issued --}}
            <div class="mb-4">
                <label for="date_issued" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Date Issued
                </label>
                <input type="date" wire:model="date_issued" id="date_issued"
                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                @error('date_issued') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>

            {{-- Buttons --}}
            <div class="flex justify-end space-x-2">
                <x-submit-button>Save Certificate</x-submit-button>
            </div>
        </form>
    </div>
</div>