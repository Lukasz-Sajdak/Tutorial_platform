<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $category->name }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-6">
                <a href="{{ route('categories.index') }}"
                   class="text-blue-600 hover:underline">
                    &larr; Wszystkie kategorie
                </a>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6 mb-6">

                <h3 class="text-xl font-semibold text-gray-800">
                    {{ $category->name }}
                </h3>

                <p class="text-gray-600 mt-2">
                    {{ $category->description }}
                </p>

                <p class="text-sm text-gray-500 mt-4">
                    Liczba poradników: {{ $category->tutorials->count() }}
                </p>

            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Poradniki w tej kategorii
                </h3>

                @forelse ($category->tutorials as $tutorial)

                    <div class="border-b last:border-b-0 py-4">

                        <h4 class="font-semibold text-gray-800">
                            {{ $tutorial->title }}
                        </h4>

                        <p class="text-gray-600 text-sm mt-1">
                            {{ $tutorial->description }}
                        </p>

                        <p class="text-gray-500 text-xs mt-2">
                            Autor:
                            {{ $tutorial->user?->login ?? 'Nieznany' }}
                        </p>

                    </div>

                @empty

                    <p class="text-gray-500">
                        Ta kategoria nie zawiera jeszcze żadnych poradników.
                    </p>

                @endforelse

            </div>

        </div>
    </div>

</x-app-layout>