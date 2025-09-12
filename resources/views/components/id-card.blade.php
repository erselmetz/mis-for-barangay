<div class="flex flex-col items-center gap-8 print:block print:w-full">

    <!-- FRONT -->
    <div class="bg-white dark:bg-gray-800 shadow-lg border rounded-lg 
                w-[6.5in] h-[4.25in] p-6 relative 
                print:w-[3.37in] print:h-[2.125in] print:p-3">
        <div class="text-center mb-4">
            <h2 class="text-lg font-bold uppercase text-gray-900 dark:text-white">Barangay ID</h2>
            <p class="text-sm text-gray-600 dark:text-gray-300">Official Resident Identification</p>
        </div>

        <div class="flex items-center gap-4">
            <div class="w-32 h-32 border bg-gray-100 flex items-center justify-center overflow-hidden rounded-sm">
                @if($photo)
                    <img src="{{ asset('storage/'.$photo) }}" alt="Photo" class="w-full h-full object-cover">
                @else
                    <span class="text-sm text-gray-500">1x1 Photo</span>
                @endif
            </div>

            <div class="flex-1">
                <p class="text-xl font-bold text-gray-900 dark:text-white leading-tight">
                    {{ $firstname }} {{ $middlename }} {{ $lastname }}
                </p>
                <p class="text-sm text-gray-600 dark:text-gray-300 capitalize">
                    {{ $gender }}, {{ \Carbon\Carbon::parse($birthdate)->format('M d, Y') }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-2 mt-4 text-sm">
            <div><span class="text-gray-500">Civil:</span> <span class="font-semibold">{{ $civilStatus }}</span></div>
            <div><span class="text-gray-500">Relation:</span> <span class="font-semibold">{{ $relationToHead }}</span></div>
            <div><span class="text-gray-500">Occupation:</span> <span class="font-semibold">{{ $occupation }}</span></div>
            <div><span class="text-gray-500">Education:</span> <span class="font-semibold">{{ $education }}</span></div>
        </div>

        <div class="absolute bottom-4 left-4 flex gap-3">
            @if($isVoter)
                <span class="px-3 py-1 rounded-sm text-xs font-medium bg-green-100 text-green-700">✔ Voter</span>
            @endif
            @if($isPwd)
                <span class="px-3 py-1 rounded-sm text-xs font-medium bg-purple-100 text-purple-700">✔ PWD</span>
            @endif
        </div>
    </div>

    <!-- BACK -->
    <div class="bg-white dark:bg-gray-800 shadow-lg border rounded-lg 
                w-[6.5in] h-[4.25in] p-6 relative 
                print:w-[3.37in] print:h-[2.125in] print:p-3">
        <div class="mb-3">
            <p class="text-sm text-gray-500">Address</p>
            <p class="text-base font-semibold">{{ $address }}</p>
        </div>
        <div class="mb-3">
            <p class="text-sm text-gray-500">Phone</p>
            <p class="text-base font-semibold">{{ $phone ?? '-' }}</p>
        </div>
        <div class="mb-3">
            <p class="text-sm text-gray-500">Email</p>
            <p class="text-base font-semibold">{{ $email ?? '-' }}</p>
        </div>

        <div class="mt-6 text-xs text-gray-600 italic">
            This ID is issued by the Barangay for identification purposes only. 
            Please return if found to the Barangay Hall.
        </div>

        <div class="absolute bottom-4 left-6 right-6 flex justify-between text-center">
            <div class="w-32 border-t border-gray-400 text-xs text-gray-600">Resident</div>
            <div class="w-32 border-t border-gray-400 text-xs text-gray-600">Barangay Captain</div>
        </div>
    </div>
</div>
