<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                    {{ __('Wijzig Leveranciergegevens') }}
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    Leveranciergegevens aanpassen voor {{ $leverancier->Naam }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('leverancier.details', $leverancier->Id) }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-md transition shadow-sm">
                    terug
                </a>
                <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-md transition shadow-sm">
                    home
                </a>
            </div>
        </div>
    </x-slot>

    @if (isset($redirectUrl))
        <!-- Automatische redirect na 3 seconden (conform Scenario 01 & Scenario 02) -->
        <meta http-equiv="refresh" content="{{ $redirectSeconds ?? 3 }};url={{ $redirectUrl }}">
    @endif

    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Scenario 01: Melding 'De wijzigingen zijn doorgevoerd' -->
            @if (isset($successMessage))
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 border-l-4 border-emerald-500">
                    <div class="flex flex-col items-center text-center max-w-2xl mx-auto space-y-4">
                        <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">
                            <svg class="h-8 w-8 text-emerald-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>

                        <h3 class="text-xl font-bold text-gray-900">
                            Wijziging Succesvol
                        </h3>

                        <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 px-6 py-4 rounded-lg w-full text-base font-semibold shadow-sm">
                            {{ $successMessage }}
                        </div>

                        <div class="text-sm text-gray-500 flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span>Je wordt na <span id="countdown" class="font-bold text-gray-800">3</span> seconden automatisch doorgestuurd naar de details pagina...</span>
                        </div>

                        <div class="pt-2">
                            <a href="{{ $redirectUrl }}" class="inline-flex items-center px-5 py-2.5 bg-emerald-600 text-white font-medium text-sm rounded-lg hover:bg-emerald-700 transition shadow">
                                Direct terug naar Leverancier Details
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
                                window.location.href = "{{ $redirectUrl }}";
                            }
                        }, 1000);
                    })();
                </script>
            @elseif (isset($errorMessage))
                <!-- Scenario 02: Melding 'Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens' -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 border-l-4 border-red-500">
                    <div class="flex flex-col items-center text-center max-w-2xl mx-auto space-y-4">
                        <div class="w-16 h-16 rounded-full bg-red-100 text-red-600 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>

                        <h3 class="text-xl font-bold text-gray-900">
                            Technische Storing
                        </h3>

                        <div class="bg-red-50 border border-red-200 text-red-900 px-6 py-4 rounded-lg w-full text-base font-semibold shadow-sm">
                            {{ $errorMessage }}
                        </div>

                        <div class="text-sm text-gray-500 flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span>Je wordt na <span id="countdown" class="font-bold text-gray-800">3</span> seconden automatisch doorgestuurd naar de details pagina...</span>
                        </div>

                        <div class="pt-2">
                            <a href="{{ $redirectUrl }}" class="inline-flex items-center px-5 py-2.5 bg-red-600 text-white font-medium text-sm rounded-lg hover:bg-red-700 transition shadow">
                                Direct terug naar Leverancier Details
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
                                window.location.href = "{{ $redirectUrl }}";
                            }
                        }, 1000);
                    })();
                </script>
            @else
                <!-- Formulier Card (Wireframe-04) -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-amber-500 p-8">
                    <form method="POST" action="{{ route('leverancier.update', $leverancier->Id) }}" class="space-y-6">
                        @csrf

                        <!-- Naam -->
                        <div>
                            <label for="naam" class="block text-sm font-semibold text-gray-800 mb-1">
                                Naam: <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                name="naam"
                                id="naam"
                                required
                                value="{{ old('naam', $leverancier->Naam) }}"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm"
                            >
                            @error('naam')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Contactpersoon -->
                        <div>
                            <label for="contactpersoon" class="block text-sm font-semibold text-gray-800 mb-1">
                                Contactpersoon: <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                name="contactpersoon"
                                id="contactpersoon"
                                required
                                value="{{ old('contactpersoon', $leverancier->ContactPersoon) }}"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm"
                            >
                            @error('contactpersoon')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Leveranciernummer -->
                        <div>
                            <label for="leveranciernummer" class="block text-sm font-semibold text-gray-800 mb-1">
                                Leveranciernummer: <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                name="leveranciernummer"
                                id="leveranciernummer"
                                required
                                value="{{ old('leveranciernummer', $leverancier->LeverancierNummer) }}"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm font-mono"
                            >
                            @error('leveranciernummer')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Mobiel -->
                        <div>
                            <label for="mobiel" class="block text-sm font-semibold text-gray-800 mb-1">
                                Mobiel: <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                name="mobiel"
                                id="mobiel"
                                required
                                value="{{ old('mobiel', $leverancier->Mobiel) }}"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm"
                            >
                            @error('mobiel')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Straatnaam -->
                        <div>
                            <label for="straat" class="block text-sm font-semibold text-gray-800 mb-1">
                                Straatnaam: <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                name="straat"
                                id="straat"
                                required
                                value="{{ old('straat', $leverancier->Straat) }}"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm"
                            >
                            @error('straat')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Huisnummer -->
                        <div>
                            <label for="huisnummer" class="block text-sm font-semibold text-gray-800 mb-1">
                                Huisnummer: <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                name="huisnummer"
                                id="huisnummer"
                                required
                                value="{{ old('huisnummer', $leverancier->Huisnummer) }}"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm"
                            >
                            @error('huisnummer')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Postcode -->
                        <div>
                            <label for="postcode" class="block text-sm font-semibold text-gray-800 mb-1">
                                Postcode: <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                name="postcode"
                                id="postcode"
                                required
                                value="{{ old('postcode', $leverancier->Postcode) }}"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm"
                            >
                            @error('postcode')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Stad -->
                        <div>
                            <label for="stad" class="block text-sm font-semibold text-gray-800 mb-1">
                                Stad: <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                name="stad"
                                id="stad"
                                required
                                value="{{ old('stad', $leverancier->Stad) }}"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm"
                            >
                            @error('stad')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Knoppen onderaan (Wireframe-04: [Sla Op] links, [terug] [home] rechts) -->
                        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                            <div>
                                <button
                                    type="submit"
                                    class="inline-flex items-center px-6 py-2.5 bg-amber-600 border border-transparent rounded-md font-semibold text-sm text-white hover:bg-amber-700 active:bg-amber-800 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 transition shadow"
                                >
                                    Sla Op
                                </button>
                            </div>
                            <div class="flex items-center gap-3">
                                <a href="{{ route('leverancier.details', $leverancier->Id) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition">
                                    terug
                                </a>
                                <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition">
                                    home
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
