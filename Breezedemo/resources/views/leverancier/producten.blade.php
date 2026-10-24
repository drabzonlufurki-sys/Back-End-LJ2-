<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                    {{ __('Geleverde producten') }}
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    Details van geleverde producten door leverancier {{ $leverancier->Naam }}
                </p>
            </div>
            <a href="{{ route('leverancier.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-md transition shadow-sm">
                &larr; Terug naar Overzicht Leveranciers
            </a>
        </div>
    </x-slot>

    @if (count($producten) === 0)
        <!-- Wireframe-03: Automatische redirect na 3 seconden naar Overzicht Leveranciers -->
        <meta http-equiv="refresh" content="3;url={{ route('leverancier.index') }}">
    @endif

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Flash Success / Status Bericht (na toevoegen van een levering) -->
            @if (session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-md shadow-sm">
                    <div class="flex items-center">
                        <svg class="h-5 w-5 text-emerald-500 mr-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <p class="text-sm font-medium text-emerald-800">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <!-- Leveranciergegevens blok boven de tabel (Wireframe-02 / Wireframe-03) -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-t-4 border-amber-500">
                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    Leveranciergegevens
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gray-500">Naam leverancier</span>
                        <span class="text-base font-bold text-gray-900">{{ $leverancier->Naam }}</span>
                    </div>
                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gray-500">Contactpersoon leverancier</span>
                        <span class="text-base font-bold text-gray-900">{{ $leverancier->ContactPersoon }}</span>
                    </div>
                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gray-500">Leveranciernummer</span>
                        <span class="text-base font-bold text-gray-900 font-mono">{{ $leverancier->LeverancierNummer }}</span>
                    </div>
                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gray-500">Mobiel</span>
                        <span class="text-base font-bold text-gray-900">{{ $leverancier->Mobiel }}</span>
                    </div>
                </div>
            </div>

            @if (count($producten) === 0)
                <!-- Wireframe-03: Scenario 02 - Leverancier heeft tot nu toe geen producten geleverd -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 border-l-4 border-amber-500">
                    <div class="flex flex-col items-center text-center max-w-2xl mx-auto space-y-4">
                        <div class="w-16 h-16 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>

                        <h3 class="text-xl font-bold text-gray-900">
                            Geen geleverde producten
                        </h3>

                        <!-- Exacte melding conform Scenario 02 / Wireframe-03 -->
                        <div class="bg-amber-50 border border-amber-200 text-amber-900 px-6 py-4 rounded-lg w-full text-base font-semibold shadow-sm">
                            Dit bedrijf heeft tot nu toe geen producten geleverd aan Jamin
                        </div>

                        <div class="text-sm text-gray-500 flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span>Je wordt na <span id="countdown" class="font-bold text-gray-800">3</span> seconden automatisch teruggestuurd naar het overzicht scherm...</span>
                        </div>

                        <div class="pt-2">
                            <a href="{{ route('leverancier.index') }}" class="inline-flex items-center px-5 py-2.5 bg-amber-600 text-white font-medium text-sm rounded-lg hover:bg-amber-700 transition shadow">
                                Direct terug naar Overzicht leveranciers
                            </a>
                        </div>
                    </div>
                </div>

                <script>
                    (function() {
                        let secondsLeft = 3;
                        const countdownEl = document.getElementById('countdown');
                        const interval = setInterval(function() {
                            secondsLeft--;
                            if (countdownEl) {
                                countdownEl.textContent = secondsLeft;
                            }
                            if (secondsLeft <= 0) {
                                clearInterval(interval);
                                window.location.href = "{{ route('leverancier.index') }}";
                            }
                        }, 1000);
                    })();
                </script>
            @else
                <!-- Wireframe-02: Scenario 01 - Tabel Geleverde producten gesorteerd op Aantal in Magazijn aflopend -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <h4 class="font-bold text-gray-900 text-base">Overzicht Geleverde Producten</h4>
                        <span class="text-xs text-gray-500">Gesorteerd op aantal in magazijn (aflopend)</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm text-left">
                            <thead class="bg-gray-50 text-gray-600 uppercase tracking-wider text-xs font-semibold">
                                <tr>
                                    <th scope="col" class="px-6 py-4">Naam product</th>
                                    <th scope="col" class="px-6 py-4 text-center">Aantal in magazijn</th>
                                    <th scope="col" class="px-6 py-4 text-center">Verpakkingseenheid</th>
                                    <th scope="col" class="px-6 py-4 text-center">Laatste levering</th>
                                    <th scope="col" class="px-6 py-4 text-center">Nieuwe levering</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @foreach ($producten as $product)
                                    <tr class="hover:bg-amber-50/40 transition-colors">
                                        <td class="px-6 py-4 font-semibold text-gray-900">
                                            {{ $product->ProductNaam }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @if ($product->AantalAanwezig === null || (int)$product->AantalAanwezig === 0)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                    0
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                                    {{ $product->AantalAanwezig }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-center text-gray-700">
                                            {{ str_replace('.', ',', (string) (float) $product->VerpakkingsEenheid) }} kg
                                        </td>
                                        <td class="px-6 py-4 text-center font-medium text-gray-800">
                                            {{ $product->LaatsteLevering ? \Carbon\Carbon::parse($product->LaatsteLevering)->format('d-m-Y') : '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <a href="{{ route('levering.toevoegen', ['leverancierId' => $leverancier->Id, 'productId' => $product->ProductId]) }}"
                                               title="Nieuwe levering voor {{ $product->ProductNaam }}"
                                               aria-label="Nieuwe levering voor {{ $product->ProductNaam }}"
                                               class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white transition-all shadow-sm border border-emerald-200">
                                                <!-- Plus-icoon (Wireframe-02) -->
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                </svg>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
