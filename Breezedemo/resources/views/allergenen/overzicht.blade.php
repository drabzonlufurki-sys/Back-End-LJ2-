<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                    {{ __('Overzicht Allergenen') }}
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    Jamin Magazijnbeheer &bull; Producten met allergenen gesorteerd (A-Z) op productnaam
                </p>
            </div>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-md transition shadow-sm">
                home
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Filter Card (Wireframe-02: Allergeen dropdown + Maak Selectie knop) -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-emerald-500">
                <form method="GET" action="{{ route('allergenen.overzicht') }}" class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-3 flex-1">
                        <label for="allergeen_id" class="text-sm font-semibold text-gray-800 whitespace-nowrap">
                            Allergeen:
                        </label>
                        <select
                            name="allergeen_id"
                            id="allergeen_id"
                            class="w-full sm:w-72 rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm"
                        >
                            <option value="">-- Alle allergenen --</option>
                            @foreach ($allergenen as $allergeen)
                                <option value="{{ $allergeen->Id }}" {{ (int)$selectedAllergeenId === (int)$allergeen->Id ? 'selected' : '' }}>
                                    {{ $allergeen->Naam }}
                                </option>
                            @endforeach
                        </select>

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-md transition shadow-sm"
                        >
                            Maak selectie
                        </button>

                        @if ($selectedAllergeenId)
                            <a href="{{ route('allergenen.overzicht') }}" class="inline-flex items-center justify-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-md transition">
                                Reset
                            </a>
                        @endif
                    </div>

                    <div class="text-sm text-gray-500">
                        Totaal resultaten: <span class="font-bold text-gray-800">{{ $producten->total() }}</span>
                        @if ($producten->lastPage() > 0)
                            (Pagina {{ $producten->currentPage() }} van {{ $producten->lastPage() }})
                        @endif
                    </div>
                </form>

                @error('allergeen_id')
                    <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tabel Card (Wireframe-02) -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm text-left">
                        <thead class="bg-gray-50 text-gray-600 uppercase tracking-wider text-xs font-semibold">
                            <tr>
                                <th scope="col" class="px-6 py-4">Naam Product</th>
                                <th scope="col" class="px-6 py-4">Naam Allergeen</th>
                                <th scope="col" class="px-6 py-4">Omschrijving</th>
                                <th scope="col" class="px-6 py-4 text-center">Aantal Aanwezig</th>
                                <th scope="col" class="px-6 py-4 text-center">info</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse ($producten as $item)
                                <tr class="hover:bg-emerald-50/40 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-gray-900">
                                        {{ $item->ProductNaam }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                            {{ $item->AllergeenNaam }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-700">
                                        {{ $item->Omschrijving }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if ((int)$item->AantalAanwezig === 0)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                0
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                                {{ $item->AantalAanwezig }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <a href="{{ route('allergenen.leverancier', $item->ProductId) }}"
                                           title="Bekijk leveranciergegevens van {{ $item->ProductNaam }}"
                                           aria-label="Bekijk leveranciergegevens van {{ $item->ProductNaam }}"
                                           class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white transition-all shadow-sm border border-blue-200 font-bold text-base">
                                            ?
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                        Geen producten met het geselecteerde allergeen gevonden.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Server-Side Pagination (Max 4 records) & Home knop -->
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="w-full sm:w-auto">
                        {{ $producten->links() }}
                    </div>
                    <div>
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition">
                            home
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
