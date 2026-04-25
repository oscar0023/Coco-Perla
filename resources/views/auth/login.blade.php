<x-guest-layout>
    <style>
        /* On surcharge le fond de Jetstream pour le mode sombre */
        .min-h-screen {
            background-color: #121417 !important;
        }

        /* Styling de la carte de connexion */
        .sm\:max-w-md {
            background-color: #1c1f23 !important;
            border: 1px solid #2d3136;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.5) !important;
        }

        /* Styling des labels */
        label, .text-gray-600 {
            color: #6c757d !important;
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 1px;
        }

        /* Styling des inputs */
        input[type="email"], input[type="password"] {
            background-color: #24282d !important;
            border: 1px solid #2d3136 !important;
            color: #e9ecef !important;
            border-radius: 8px !important;
            padding: 12px !important;
        }

        input:focus {
            border-color: #ff4d7e !important;
            ring-color: #ff4d7e !important;
            outline: none;
        }

        /* Bouton Connexion Rose Coco */
        .bg-gray-800 {
            background-color: #ff4d7e !important;
            transition: 0.3s;
            font-weight: 700 !important;
            text-transform: uppercase;
            border: none !important;
        }

        .bg-gray-800:hover {
            background-color: #e6396a !important;
            box-shadow: 0 5px 15px rgba(255, 77, 126, 0.3);
        }

        /* Liens */
        .underline {
            color: #6c757d !important;
            text-decoration: none !important;
        }
        
        .underline:hover {
            color: #ff4d7e !important;
        }

        /* Titre personnalisé */
        .coco-title {
            color: #ff4d7e;
            font-weight: 800;
            font-size: 1.5rem;
            text-align: center;
            margin-bottom: 1rem;
        }
    </style>

    <x-authentication-card>
        <x-slot name="logo">
            <div class="coco-title">COCO<span style="color:white">ADMIN</span></div>
        </x-slot>

        <x-validation-errors class="mb-4" />

        @session('status')
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ $value }}
            </div>
        @endsession

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div>
                <x-label for="email" value="Adresse Email" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            </div>

            <div class="mt-4">
                <x-label for="password" value="Mot de passe" />
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            </div>

            <div class="flex items-center justify-between mt-4">
                <label for="remember_me" class="flex items-center">
                    <x-checkbox id="remember_me" name="remember" style="background-color:#24282d; border-color:#2d3136;" />
                    <span class="ms-2 text-sm text-gray-600">Se souvenir de moi</span>
                </label>
                
                @if (Route::has('password.request'))
                    <a class="underline text-sm" href="{{ route('password.request') }}">
                        Mot de passe oublié ?
                    </a>
                @endif
            </div>

            <div class="mt-6">
                <x-button class="w-full justify-center py-3">
                    Se connecter
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>