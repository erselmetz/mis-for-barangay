<div>
    {{-- show top progress bar for button --}}
    <x-top-progress-bar />
    {{-- If your happiness depends on money, you will never be happy with yourself. --}}
    <div class="bg-white dark:bg-gray-800 p-6 shadow-lg rounded-2xl mt-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Barangay Officers</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border border-gray-200 dark:border-gray-700 rounded-lg">
                <thead class="bg-white dark:bg-gray-600 text-gray-900 dark:text-white  uppercase text-xs font-semibold">
                    <tr>
                        <th class="px-4 py-2">Name</th>
                        <th class="px-4 py-2">Position</th>
                        <th class="px-4 py-2">Contact</th>
                        @auth
                            <th class="px-4 py-2">Action</th>
                        @endauth
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700 dark:text-gray-200">
                    @forelse($officers as $officer)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-4 py-2">{{ $officer->resident->first_name }} {{ $officer->resident->last_name }}
                            </td>
                            <td class="px-4 py-2">{{ $officer->position }}</td>
                            <td class="px-4 py-2">{{ $officer->resident->phone }}</td>
                            @auth
                                <td class="px-4 py-2">
                                    <x-primary-button wire:click="edit_officers_details('{{ $officer->id }}')">
                                        {{ __('Edit') }}
                                    </x-primary-button>
                                </td>
                            @endauth
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-gray-900 dark:text-white px-4 py-4 text-center text-gray-500">
                                No officers found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>