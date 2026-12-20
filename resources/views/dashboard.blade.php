<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tutorial Platform
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Informacja o użytkowniku --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-800">
                    Witaj, {{ auth()->user()->login }}!
                </h3>

                <p class="text-gray-600 mt-1">
                    Przeglądaj poradniki lub wybierz interesującą Cię kategorię.
                </p>
                <div class="mt-4">
                    <a href="{{ route('tutorials.index') }}"
                    class="inline-block bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                        Wszystkie poradniki
                    </a>
                </div>
            </div>

            {{-- Kategorie --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Kategorie poradników
                </h3>
                <a href="{{ route('categories.index') }}"
                    class="text-sm text-blue-600 hover:underline">
                        Zobacz wszystkie kategorie &rarr;
                </a>

                @if ($categories->isEmpty())

                    <p class="text-gray-500">
                        Brak dostępnych kategorii.
                    </p>

                @else

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                        @foreach ($categories as $category)

                            <a href="{{ route('categories.show', $category) }}"
                            class="block border rounded-lg p-4 hover:bg-gray-50 transition">

                                <h4 class="font-semibold text-gray-800">
                                    {{ $category->name }}
                                </h4>

                                <p class="text-sm text-gray-600 mt-2">
                                    {{ $category->description }}
                                </p>

                            </a>

                        @endforeach

                    </div>

                @endif

            </div>

        </div>
    </div>

</x-app-layout>