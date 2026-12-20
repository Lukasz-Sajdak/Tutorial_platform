<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Poradniki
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

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <h3 class="text-lg font-semibold text-gray-800 mb-6">
                    Wszystkie poradniki
                </h3>

                @forelse ($tutorials as $tutorial)

                    <article class="border-b last:border-b-0 py-5">

                        <h4 class="text-lg font-semibold text-gray-800">
                            {{ $tutorial->title }}
                        </h4>

                        <p class="text-gray-600 mt-2">
                            {{ $tutorial->description }}
                        </p>

                        <div class="flex flex-wrap gap-4 mt-4 text-sm text-gray-500">

                            <span>
                                Autor:
                                {{ $tutorial->user?->login ?? 'Nieznany' }}
                            </span>

                            <span>
                                Kategoria:
                                {{ $tutorial->category?->name ?? 'Brak kategorii' }}
                            </span>

                        </div>

                    </article>

                @empty

                    <p class="text-gray-500">
                        Brak dostępnych poradników.
                    </p>

                @endforelse

                <div class="mt-6">
                    {{ $tutorials->links() }}
                </div>

            </div>

        </div>
    </div>

</x-app-layout>