<div class="flex flex-col items-center gap-6 print:block print:w-full">

    {{-- Buttons (hidden on print) --}}
    <div class="flex justify-end gap-3 mb-4 no-print">
        <x-secondary-button wire:click="$dispatch('switchTab', { tab: 'list', query: '{{ $this->query }}' })">
            ← Back
        </x-secondary-button>

        <x-common-button wire:click="$dispatch('switchTab', { tab: 'edit', resident_id: {{ $resident->id }} })">
            Edit
        </x-common-button>

        <x-danger-button x-on:click="$dispatch('open-modal','delete-resident')">
            Delete Resident
        </x-danger-button>
    </div>

    <x-id-card 
    firstname="{{ $resident->first_name }}"
    middlename="{{ $resident->middle_name }}"
    lastname="{{ $resident->last_name }}"
    gender="{{ $resident->gender }}"
    birthdate="{{ $resident->birthdate }}"
    civil-status="{{ $resident->civil_status }}"
    relation-to-head="{{ $resident->relation_to_head }}"
    occupation="{{ $resident->occupation }}"
    education="{{ $resident->education_level }}"
    address="{{ $resident->address }}"
    phone="{{ $resident->phone }}"
    email="{{ $resident->email }}"
    photo="{{ $resident->photo }}"
    :is-voter="$resident->is_voter"
    :is-pwd="$resident->is_pwd"
/>


    <!-- Delete Modal -->
    <x-top-progress-bar />
    <x-modal name="delete-resident" :show="$errors->any()" maxWidth="lg">
        <div class="p-6">
            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                {{ __('Are you sure you want to delete this resident information?') }}
            </h2>

            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                {{ __('Once deleted, all of its resources and data will be permanently removed. Please enter your password to confirm.') }}
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />
                <x-text-input wire:model="password" id="password" name="password" type="password"
                    class="mt-1 block w-3/4" placeholder="{{ __('Password') }}" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-danger-button wire:click="deleteResident" class="ms-3">
                    {{ __('Delete Resident') }}
                </x-danger-button>
            </div>
        </div>
    </x-modal>

</div>