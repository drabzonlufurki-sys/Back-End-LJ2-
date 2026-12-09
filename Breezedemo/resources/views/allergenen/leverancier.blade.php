<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                    {{ __('Overzicht Leverancier gegevens') }}
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    Leverancier en contactinformatie voor product {{ $product->Naam }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('allergenen.overzicht') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-md transition shadow-sm">
                    terug
                </a>
                <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-md transition shadow-sm">
                    home
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Product Banner -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                <h3 class="text-lg font-bold text-gray-900">
                    Overzicht Leverancier gegevens
                </h3>
                <p class="text-sm text-gray-600 mt-1">
                    Product: <span class="font-semibold text-gray-900">{{ $product->Naam }}</span>
                    (Barcode: <span class="font-mono text-gray-700">{{ $product->Barcode }}</span>)
                </p>
            </div>

            <!-- Tabel Card (Wireframe-03 & Wireframe-04) -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm text-left">
                        <thead class="bg-gray-50 text-gray-600 uppercase tracking-wider text-xs font-semibold">
                            <tr>
                                <th scope="col" class="px-6 py-4">Naam Leverancier</th>
                                <th scope="col" class="px-6 py-4">Contactpersoon</th>
                                <th scope="col" class="px-6 py-4">Mobiel</th>
                                <th scope="col" class="px-6 py-4">Stad</th>
                                <th scope="col" class="px-6 py-4">Straat</th>
                                <th scope="col" class="px-6 py-4">Huisnummer</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            <tr class="hover:bg-blue-50/40 transition-colors">
                                <td class="px-6 py-4 font-semibold text-gray-900">
                                    {{ $leverancier->LeverancierNaam }}
                                </td>
                                <td class="px-6 py-4 text-gray-700">
                                    {{ $leverancier->ContactPersoon }}
                                </td>
                                <td class="px-6 py-4 font-mono text-gray-800">
                                    {{ $leverancier->Mobiel }}
                                </td>
                                @if ($leverancier->ContactId !== null && $leverancier->Stad !== null)
                                    <!-- Scenario 02 / Wireframe-03: Adresgegevens aanwezig -->
                                    <td class="px-6 py-4 text-gray-700">
                                        {{ $leverancier->Stad }}
                                    </td>
                                    <td class="px-6 py-4 text-gray-700">
                                        {{ $leverancier->Straat }}
                                    </td>
                                    <td class="px-6 py-4 text-gray-700">
                                        {{ $leverancier->Huisnummer }}
                                    </td>
                                @else
                                    <!-- Scenario 03 / Wireframe-04: Geen adresgegevens bekend -->
                                    <td colspan="3" class="px-6 py-4 text-center font-semibold text-amber-800 bg-amber-50 border-l border-amber-200">
                                        Er zijn geen adresgegevens bekent
                                    </td>
                                @endif
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Knoppen onderaan -->
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex items-center justify-end gap-3">
                    <a href="{{ route('allergenen.overzicht') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition">
                        terug
                    </a>
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition">
                        home
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
