<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kategorie poradników
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-6">
                <a href="{{ route('dashboard') }}"
                   class="text-blue-600 hover:underline">
                    &larr; Powrót do dashboardu
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                @forelse ($categories as $category)

                    <a href="{{ route('categories.show', $category) }}"
                       class="block bg-white border rounded-lg p-5 shadow-sm hover:shadow-md transition">

                        <h3 class="font-semibold text-lg text-gray-800">
                            {{ $category->name }}
                        </h3>

                        <p class="text-gray-600 text-sm mt-2">
                            {{ $category->description }}
                        </p>

                        <p class="text-sm text-gray-500 mt-4">
                            Liczba poradników: {{ $category->tutorials_count }}
                        </p>

                    </a>

                @empty

                    <p class="text-gray-500">
                        Brak dostępnych kategorii.
                    </p>

                @endforelse

            </div>

        </div>
    </div>

</x-app-layout>