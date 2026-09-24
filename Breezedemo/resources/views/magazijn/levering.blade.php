<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Levering Informatie') }}
            </h2>
            <a href="{{ route('magazijn.index') }}" class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-red-600 transition">
                &larr; Terug naar Overzicht Magazijn Jamin
            </a>
        </div>
    </x-slot>

    @if (!$hasStock)
        {{-- Automatische doorverwijzing na 4 seconden conform Scenario 02 --}}
        <meta http-equiv="refresh" content="4;url={{ route('magazijn.index') }}">
    @endif

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Leveranciergegevens blok boven de tabel -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-t-4 border-blue-500">
                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    Leveranciergegevens
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gray-500">Naam leverancier</span>
                        <span class="text-base font-bold text-gray-900">{{ $leverancier->Naam ?? 'Onbekend' }}</span>
                    </div>
                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gray-500">Contactpersoon leverancier</span>
                        <span class="text-base font-bold text-gray-900">{{ $leverancier->ContactPersoon ?? 'Onbekend' }}</span>
                    </div>
                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gray-500">Leveranciernummer</span>
                        <span class="text-base font-bold text-gray-900 font-mono">{{ $leverancier->LeverancierNummer ?? 'Onbekend' }}</span>
                    </div>
                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gray-500">Mobiel</span>
                        <span class="text-base font-bold text-gray-900">{{ $leverancier->Mobiel ?? 'Onbekend' }}</span>
                    </div>
                </div>
            </div>

            @if ($hasStock)
                <!-- Scenario 01: Succesvol leveringsoverzicht voorradig product (gesorteerd op Datum laatste levering oplopend) -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900">Leveringshistorie: {{ $product->Naam }}</h3>
                        <p class="text-sm text-gray-600 mt-1">
                            Onderstaand overzicht toont alle leveringen en verwachte eerstvolgende leveringsdata, gesorteerd op datum laatste levering (oplopend).
                        </p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm text-left">
                            <thead class="bg-gray-50 text-gray-600 uppercase tracking-wider text-xs font-semibold">
                                <tr>
                                    <th scope="col" class="px-6 py-4">Naam product</th>
                                    <th scope="col" class="px-6 py-4">Datum laatste levering</th>
                                    <th scope="col" class="px-6 py-4 text-center">Aantal</th>
                                    <th scope="col" class="px-6 py-4">Eerstvolgende levering</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @forelse ($leveringen as $levering)
                                    <tr class="hover:bg-blue-50/30 transition-colors">
                                        <td class="px-6 py-4 font-semibold text-gray-900">
                                            {{ $levering->ProductNaam }}
                                        </td>
                                        <td class="px-6 py-4 text-gray-800">
                                            {{ date('d-m-Y', strtotime($levering->DatumLevering)) }}
                                        </td>
                                        <td class="px-6 py-4 text-center font-bold text-gray-800">
                                            {{ $levering->Aantal }}
                                        </td>
                                        <td class="px-6 py-4 text-gray-800">
                                            @if ($levering->DatumEerstVolgendeLevering)
                                                {{ date('d-m-Y', strtotime($levering->DatumEerstVolgendeLevering)) }}
                                            @else
                                                <span class="text-gray-400 italic">Geen datum bekend</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                            Geen leveringsgegevens geregistreerd voor dit product.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('magazijn.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 transition ease-in-out duration-150">
                        Terug naar Overzicht
                    </a>
                </div>

            @else
                <!-- Scenario 02: Niet voorradig, melding + 4 seconden redirect -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 border-l-4 border-amber-500">
                    <div class="flex flex-col items-center text-center max-w-2xl mx-auto space-y-4">
                        <div class="w-16 h-16 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>

                        <h3 class="text-xl font-bold text-gray-900">
                            Geen voorraad aanwezig voor {{ $product->Naam }}
                        </h3>

                        {{-- Exacte tekst conform scenario 02 --}}
                        <div class="bg-amber-50 border border-amber-200 text-amber-900 px-6 py-4 rounded-lg w-full text-base font-medium shadow-sm">
                            Er is van dit product op dit moment geen voorraad aanwezig, de verwachte eerstvolgende levering is: <span class="font-bold underline">{{ $eerstvolgendeLevering ?? '30-04-2023' }}</span>
                        </div>

                        <div class="text-sm text-gray-500 flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span>Je wordt na <span id="countdown" class="font-bold text-gray-800">4</span> seconden automatisch doorverwezen naar de pagina Overzicht Magazijn Jamin...</span>
                        </div>

                        <div class="pt-2">
                            <a href="{{ route('magazijn.index') }}" class="inline-flex items-center px-5 py-2.5 bg-red-600 text-white font-medium text-sm rounded-lg hover:bg-red-700 transition shadow">
                                Direct terug naar Overzicht Magazijn Jamin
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
                                window.location.href = "{{ route('magazijn.index') }}";
                            }
                        }, 1000);
                    })();
                </script>
            @endif

        </div>
    </div>
</x-app-layout>
