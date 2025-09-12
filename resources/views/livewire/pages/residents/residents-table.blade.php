<div>
    <x-top-progress-bar></x-top-progress-bar>

    {{-- Tab Navigation --}}
    <div class="flex space-x-4 border-b mb-4">
        <button wire:click="$set('activeTab', 'list')"
            class="px-4 py-2 font-medium rounded-t-lg 
                {{ $activeTab === 'list' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-200' }}">
            Residents List
        </button>
        <button wire:click="$set('activeTab', 'form')"
            class="px-4 py-2 font-medium rounded-t-lg 
                {{ $activeTab === 'form' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-200' }}">
            + Add Resident
        </button>
    </div>

    {{-- Residents List - Tabs Content --}}
    @if ($activeTab === 'list')
        <div class="bg-white dark:bg-gray-800 p-6 shadow-lg rounded-2xl">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Residents</h3>
            {{-- Search Bar --}}
            <livewire:pages.residents.resident-search :query="$query"/>
            <livewire:pages.residents.resident-list :query="$query"/>
        </div>
    @endif

    {{-- Resident Details - Tabs Content --}}
    @if ($activeTab === 'details')
        <livewire:pages.residents.resident-detail :query="$query" :resident_id="$selectedResident_id" />
    @endif

    {{-- Edit Resident - Tabs Content --}}
    @if ($activeTab === 'edit')
        <livewire:pages.residents.resident-edit :resident_id="$selectedResident_id" :query="$query" />
    @endif

    {{-- Add Resident - Tabs Content --}}
    @if ($activeTab === 'form')
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg">
            <h2 class="text-xl font-semibold mb-4 text-gray-800 dark:text-gray-100">Add Resident</h2>

            <form wire:submit.prevent="save" class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm">First Name</label>
                        <input type="text" wire:model="first_name"
                            class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white" />
                    </div>
                    <div>
                        <label class="block text-sm">Middle Name</label>
                        <input type="text" wire:model="middle_name"
                            class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white" />
                    </div>
                    <div>
                        <label class="block text-sm">Last Name</label>
                        <input type="text" wire:model="last_name"
                            class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white" />
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm">Gender</label>
                        <select wire:model="gender" class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white">
                            <option value="">-- Select --</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm">Birthdate</label>
                        <input type="date" wire:model="birthdate"
                            class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white" />
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm">Civil Status</label>
                        <select wire:model="civil_status"
                            class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white">
                            <option value="">-- Select --</option>
                            <option value="single">Single</option>
                            <option value="married">Married</option>
                            <option value="widowed">Widowed</option>
                            <option value="separated">Separated</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm">Relation to Head</label>
                        <input type="text" wire:model="relation_to_head"
                            class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white" />
                    </div>
                </div>

                <div>
                    <label class="block text-sm">Occupation</label>
                    <input type="text" wire:model="occupation"
                        class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white" />
                </div>

                <div>
                    <label class="block text-sm">Education Level</label>
                    <input type="text" wire:model="education_level"
                        class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white" />
                </div>

                <div>
                    <label class="block text-sm">Address</label>
                    <input type="text" wire:model="address"
                        class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white" />
                </div>

                <div>
                    <label class="block text-sm">Email</label>
                    <input type="email" wire:model="email"
                        class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white" />
                </div>

                <div>
                    <label class="block text-sm">Phone</label>
                    <input type="text" wire:model="phone"
                        class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white" />
                </div>

                <!-- Boolean fields -->
                <div class="flex items-center gap-4">
                    <label class="flex items-center gap-2 text-gray-700 dark:text-gray-300">
                        <input type="checkbox" wire:model="is_voter" /> Voter
                    </label>
                    <label class="flex items-center gap-2 text-gray-700 dark:text-gray-300">
                        <input type="checkbox" wire:model="is_pwd" /> PWD
                    </label>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" wire:click="$set('activeTab', 'list')"
                        class="px-4 py-2 text-gray-800 dark:text-gray-100 rounded">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Save</button>
                </div>
            </form>
        </div>
    @endif
</div>