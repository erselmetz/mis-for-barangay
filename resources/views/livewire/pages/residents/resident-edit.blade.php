<div>
    {{-- Stop trying to control. --}}
    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg">
        <h2 class="text-xl font-semibold mb-4 text-gray-800 dark:text-gray-100">Edit Resident Information</h2>
        
        {{-- show session message if has --}}
        <x-session-message></x-session-message>

        <form wire:submit.prevent="update" class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm">First Name</label>
                    <input type="text" wire:model="first_name"
                        class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white" />
                </div>
                <div>
                    <label class="block text-sm">Middle Name</label>
                    <input type="text" wire:model="middle_name"
                        class=" w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white" />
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
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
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
                        <option value="Single">Single</option>
                        <option value="Married">Married</option>
                        <option value="Widowed">Widowed</option>
                        <option value="Separated">Separated</option>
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
                    <input type="checkbox" wire:model="is_voter" value="1" {{ $is_voter == 1 ? 'checked' : '' }} /> Voter
                </label>
                <label class="flex items-center gap-2 text-gray-700 dark:text-gray-300">
                    <input type="checkbox" wire:model="is_pwd" value="1" {{ $is_pwd == 1 ? 'checked' : '' }} /> PWD
                </label>
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" wire:click="$dispatch('switchTab', { tab: 'list'})"
                    class="px-4 py-2 text-gray-800 dark:text-gray-100 rounded">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">Update</button>
            </div>
        </form>
    </div>

</div>