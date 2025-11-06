<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-1">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-4">
                <!-- Sidebar -->
                <aside class="w-full lg:w-1/4 bg-white dark:bg-gray-900 rounded-lg shadow-md p-5">
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200 mb-4">Menu</h3>
                    <nav class="space-y-2">
                        <a href="#" class="block px-3 py-2 rounded-md text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 transition">🏠 Dashboard</a>
                        <a href="#" class="block px-3 py-2 rounded-md text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 transition">👤 Profile</a>
                        <a href="#" class="block px-3 py-2 rounded-md text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 transition">⚙️ Settings</a>
                        <a href="#" class="block px-3 py-2 rounded-md text-red-600 hover:bg-red-100 dark:hover:bg-red-700 transition">🚪 Logout</a>
                    </nav>
                </aside>

                <!-- Main Content -->
                <main class="w-full lg:w-3/4 bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">

                </main>
            </div>
        </div>
    </div>
</x-app-layout>
