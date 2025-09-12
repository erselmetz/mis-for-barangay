<div class="dark:bg-gray-900">
    {{-- Be like water. --}}
    
    <!-- Population Report -->
    <div class="bg-white dark:bg-gray-800 p-6 shadow-sm rounded-xl mb-6 border border-gray-200 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Population Report</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <!-- Total -->
            <div class="flex items-center p-4 rounded-lg bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600">
                <div class="p-3 bg-blue-100 rounded-full text-blue-600 dark:bg-blue-900 dark:text-blue-300">
                    <i data-lucide="users" class="w-6 h-6"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total</p>
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $totalPopulation }}</h2>
                </div>
            </div>
            <!-- Male -->
            <div class="flex items-center p-4 rounded-lg bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600">
                <div class="p-3 bg-blue-100 rounded-full text-blue-600 dark:bg-blue-900 dark:text-blue-300">
                    <i data-lucide="user-round" class="w-6 h-6"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Male</p>
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $maleCount }}</h2>
                </div>
            </div>
            <!-- Female -->
            <div class="flex items-center p-4 rounded-lg bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600">
                <div class="p-3 bg-blue-100 rounded-full text-blue-600 dark:bg-blue-900 dark:text-blue-300">
                    <i data-lucide="circle-user-round" class="w-6 h-6"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Female</p>
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $femaleCount }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Household Report -->
    {{-- <div class="bg-white dark:bg-gray-800 p-6 shadow-sm rounded-xl mb-6 border border-gray-200 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Household Report</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <!-- Households -->
            <div class="flex items-center p-4 rounded-lg bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600">
                <div class="p-3 bg-green-100 rounded-full text-green-600 dark:bg-green-900 dark:text-green-300">
                    <i data-lucide="home" class="w-6 h-6"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Households</p>
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $householdCount }}</h2>
                </div>
            </div>
            <!-- Families -->
            <div class="flex items-center p-4 rounded-lg bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600">
                <div class="p-3 bg-green-100 rounded-full text-green-600 dark:bg-green-900 dark:text-green-300">
                    <i data-lucide="users" class="w-6 h-6"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Families</p>
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $familyCount }}</h2>
                </div>
            </div>
            <!-- Avg Size -->
            <div class="flex items-center p-4 rounded-lg bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600">
                <div class="p-3 bg-gray-200 rounded-full text-gray-600 dark:bg-gray-900 dark:text-gray-300">
                    <i data-lucide="grid-2x2" class="w-6 h-6"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Avg. Size</p>
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $avgHouseholdSize }}</h2>
                </div>
            </div>
        </div>
    </div> --}}

    <!-- Senior Citizen / PWD -->
    <div class="bg-white dark:bg-gray-800 p-6 shadow-sm rounded-xl mb-6 border border-gray-200 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Senior Citizen / PWD</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-4">
            <!-- Seniors -->
            <div class="flex items-center p-4 rounded-lg bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600">
                <div class="p-3 bg-purple-100 rounded-full text-purple-600 dark:bg-purple-900 dark:text-purple-300">
                    <i data-lucide="user-round" class="w-6 h-6"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Seniors</p>
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $seniorCount }}</h2>
                </div>
            </div>
            <!-- PWDs -->
            <div class="flex items-center p-4 rounded-lg bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600">
                <div class="p-3 bg-cyan-100 rounded-full text-cyan-600 dark:bg-cyan-900 dark:text-cyan-300">
                    <i data-lucide="wheelchair" class="w-6 h-6"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">PWDs</p>
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $pwdCount }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Voter's Card Report -->
    <div class="bg-white dark:bg-gray-800 p-6 shadow-sm rounded-xl mb-6 border border-gray-200 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Voter's Report</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Registered Voters -->
            <div class="flex items-center p-4 rounded-lg bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600">
                <div class="p-3 bg-indigo-100 rounded-full text-indigo-600 dark:bg-indigo-900 dark:text-indigo-300">
                    <i data-lucide="id-card" class="w-6 h-6"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Registered Voters</p>
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $voter_registered_count }}</h2>
                </div>
            </div>
            <!-- Unregistered Voters -->
            <div class="flex items-center p-4 rounded-lg bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600">
                <div class="p-3 bg-red-100 rounded-full text-red-600 dark:bg-red-900 dark:text-red-300">
                    <i data-lucide="x-circle" class="w-6 h-6"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Unregistered Voters</p>
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $voter_unregistered_count }}</h2>
                </div>
            </div>
        </div>
    </div>
</div>
