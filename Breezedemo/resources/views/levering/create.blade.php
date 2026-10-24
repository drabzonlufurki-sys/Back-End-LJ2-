<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                    {{ __('Levering product') }}
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    Nieuwe levering registreren voor leverancier {{ $leverancier->Naam }}
                </p>
            </div>
            <a href="{{ route('leverancier.producten', $leverancier->Id) }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-md transition shadow-sm">
                &larr; Terug naar Geleverde producten
            </a>
        </div>
    </x-slot>

    @if (isset($inactiveError))
        <!-- Wireframe-04 Scenario 02: 4 seconden automatische redirect bij inactief product -->
        <meta http-equiv="refresh" content="{{ $redirectSeconds ?? 4 }};url={{ $redirectUrl }}">
    @endif

    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Leverancier & Product Informatie Card (Boven formulier) -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-t-4 border-amber-500">
                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    Leverancier &amp; Productgegevens
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gray-500">Naam leverancier</span>
                        <span class="text-base font-bold text-gray-900">{{ $leverancier->Naam }}</span>
                    </div>
                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gray-500">Contactpersoon</span>
                        <span class="text-base font-bold text-gray-900">{{ $leverancier->ContactPersoon }}</span>
                    </div>
                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gray-500">Mobiel</span>
                        <span class="text-base font-bold text-gray-900">{{ $leverancier->Mobiel }}</span>
                    </div>
                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gray-500">Product</span>
                        <span class="text-base font-bold text-amber-700">{{ $product->Naam }}</span>
                    </div>
                </div>
            </div>

            @if (isset($inactiveError))
                <!-- Scenario 02: Melding dat product niet meer geproduceerd wordt + 4 seconden redirect -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 border-l-4 border-red-500">
                    <div class="flex flex-col items-center text-center max-w-2xl mx-auto space-y-4">
                        <div class="w-16 h-16 rounded-full bg-red-100 text-red-600 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>

                        <h3 class="text-xl font-bold text-gray-900">
                            Product niet meer leverbaar
                        </h3>

                        <!-- Exacte melding conform Scenario 02 -->
                        <div class="bg-red-50 border border-red-200 text-red-900 px-6 py-4 rounded-lg w-full text-base font-semibold shadow-sm">
                            {{ $inactiveError }}
                        </div>

                        <div class="text-sm text-gray-500 flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span>Je wordt na <span id="countdown" class="font-bold text-gray-800">4</span> seconden automatisch doorgestuurd naar het overzicht Geleverde producten...</span>
                        </div>

                        <div class="pt-2">
                            <a href="{{ $redirectUrl }}" class="inline-flex items-center px-5 py-2.5 bg-red-600 text-white font-medium text-sm rounded-lg hover:bg-red-700 transition shadow">
                                Direct terug naar Geleverde producten
                            </a>
                        </div>
                    </div>
                </div>

                <script>
                    (function() {
                        let secondsLeft = 4;
                        const countdownEl = document.getElementById('countdown');
                        const interval = setInterval(function() {
                            secondsLeft--;
                            if (countdownEl) {
                                countdownEl.textContent = secondsLeft;
                            }
                            if (secondsLeft <= 0) {
                                clearInterval(interval);
                                window.location.href = "{{ $redirectUrl }}";
                            }
                        }, 1000);
                    })();
                </script>
            @else
                <!-- Wireframe-04: Formulier Levering product -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                    <form method="POST" action="{{ route('levering.store', ['leverancierId' => $leverancier->Id, 'productId' => $product->Id]) }}" class="space-y-6">
                        @csrf

                        <!-- Veld: Aantal producteenheden -->
                        <div>
                            <label for="aantal" class="block text-sm font-semibold text-gray-800 mb-2">
                                Aantal producteenheden <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="number"
                                name="aantal"
                                id="aantal"
                                min="1"
                                required
                                value="{{ old('aantal') }}"
                                placeholder="Vul aantal producteenheden in (bijv. 25)"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm"
                            >
                            @error('aantal')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Veld: Datum eerstvolgende levering -->
                        <div>
                            <label for="datum_eerstvolgende_levering" class="block text-sm font-semibold text-gray-800 mb-2">
                                Datum eerstvolgende levering
                            </label>
                            <input
                                type="date"
                                name="datum_eerstvolgende_levering"
                                id="datum_eerstvolgende_levering"
                                value="{{ old('datum_eerstvolgende_levering') }}"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm"
                            >
                            <p class="text-xs text-gray-500 mt-1">Optioneel: verwachte leverdatum van de eerstvolgende zending.</p>
                            @error('datum_eerstvolgende_levering')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Knoppen: Sla op & Terug -->
                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                            <a href="{{ route('leverancier.producten', $leverancier->Id) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition">
                                Annuleren
                            </a>
                            <button
                                type="submit"
                                class="inline-flex items-center px-6 py-2.5 bg-amber-600 border border-transparent rounded-md font-semibold text-sm text-white hover:bg-amber-700 active:bg-amber-800 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 transition shadow"
                            >
                                Sla op
                            </button>
                        </div>
                    </form>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
