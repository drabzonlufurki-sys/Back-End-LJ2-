<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Overzicht Magazijn Jamin') }}
            </h2>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                Jamin Distributiecentrum
            </span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Intro / Info Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-red-500">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Magazijn Voorraadoverzicht</h3>
                        <p class="text-sm text-gray-600 mt-1">
                            Onderstaand overzicht toont alle in het magazijn geregistreerde producten, gesorteerd op barcode (oplopend).
                        </p>
                    </div>
                    <div class="text-sm text-gray-500">
                        Totaal aantal producten: <span class="font-bold text-gray-800">{{ count($producten) }}</span>
                    </div>
                </div>
            </div>

            <!-- Tabel Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm text-left">
                        <thead class="bg-gray-50 text-gray-600 uppercase tracking-wider text-xs font-semibold">
                            <tr>
                                <th scope="col" class="px-6 py-4">Barcode</th>
                                <th scope="col" class="px-6 py-4">Naam</th>
                                <th scope="col" class="px-6 py-4 text-center">Verpakkingseenheid (kg)</th>
                                <th scope="col" class="px-6 py-4 text-center">Aantal Aanwezig</th>
                                <th scope="col" class="px-6 py-4 text-center">Allergenen Info</th>
                                <th scope="col" class="px-6 py-4 text-center">Leverantie Info</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse ($producten as $product)
                                <tr class="hover:bg-red-50/40 transition-colors">
                                    <td class="px-6 py-4 font-mono font-medium text-gray-800">
                                        {{ $product->Barcode }}
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-gray-900">
                                        {{ $product->ProductNaam }}
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-700">
                                        {{ str_replace('.', ',', (string) (float) $product->VerpakkingsEenheid) }} kg
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if ($product->AantalAanwezig === null || (int)$product->AantalAanwezig === 0)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                0 (Niet voorradig)
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                                {{ $product->AantalAanwezig }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <a href="{{ route('allergenen.show', $product->ProductId) }}"
                                           title="Allergenen Informatie voor {{ $product->ProductNaam }}"
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-red-50 hover:bg-red-100 text-red-600 hover:text-red-800 transition shadow-sm hover:scale-110 active:scale-95"
                                           aria-label="Allergenen Info">
                                            <!-- Rood kruis icoon -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <a href="{{ route('levering.show', $product->ProductId) }}"
                                           title="Leverantie Info voor {{ $product->ProductNaam }}"
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-50 hover:bg-blue-100 text-blue-600 hover:text-blue-800 transition shadow-sm hover:scale-110 active:scale-95"
                                           aria-label="Leverantie Info">
                                            <!-- Vraagteken icoon -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01" />
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                        Geen producten gevonden in het magazijn.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
