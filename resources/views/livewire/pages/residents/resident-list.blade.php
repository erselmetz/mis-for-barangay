<div>
    {{-- Nothing in the world is as soft and yielding as water. --}}
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border border-gray-200 rounded-lg dark:border-gray-700">
            <thead class="bg-gray-50 text-gray-800 dark:text-gray-100 dark:bg-gray-600 uppercase text-xs font-semibold">
                <tr>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Address</th>
                    <th class="px-4 py-2">Contact</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 ">

                @forelse($residents as $resident)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-4 py-2 text-gray-800 dark:text-gray-100">
                            {{ $resident->first_name }} {{ $resident->middle_name }} {{ $resident->last_name }}
                        </td>
                        <td class="px-4 py-2 text-gray-800 dark:text-gray-100">{{ $resident->address }}</td>
                        <td class="px-4 py-2 text-gray-800 dark:text-gray-100">{{ $resident->phone }}</td>
                        <td class="px-4 py-2 text-gray-800 dark:text-gray-100">
                            <x-primary-button wire:click="viewDetails('{{ $query }}',{{ $resident->id }})">
                                View Details
                            </x-primary-button>
                    </tr>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-4 text-center text-gray-500">
                            No residents found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
