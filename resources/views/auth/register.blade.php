<x-guest-layout>
    <style>
        /* Fond sombre global identique à l'admin */
        .min-h-screen {
            background-color: #121417 !important;
        }

        /* Carte d'inscription */
        .sm\:max-w-md {
            background-color: #1c1f23 !important;
            border: 1px solid #2d3136;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.5) !important;
        }

        /* Labels techniques gris */
        label, .text-gray-600 {
            color: #6c757d !important;
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 1px;
        }

        /* Inputs sombres et focus rose */
        input[type="text"], input[type="email"], input[type="password"] {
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

        /* Bouton S'inscrire Rose Coco */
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

        /* Liens et texte "Déjà inscrit ?" */
        .underline {
            color: #6c757d !important;
            text-decoration: none !important;
        }
        
        .underline:hover {
            color: #ff4d7e !important;
        }

        /* Titre Signature */
        .coco-title {
            color: #ff4d7e;
            font-weight: 800;
            font-size: 1.5rem;
            text-align: center;
            margin-top: 1rem;
        }
    </style>

    <x-authentication-card>
        <x-slot name="logo">
            <div class="coco-title">COCO<span style="color:white">ADMIN</span></div>
        </x-slot>

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div>
                <x-label for="name" value="Nom" />
                <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            </div>

            <div class="mt-4">
                <x-label for="email" value="Email" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            </div>

            <div class="mt-4">
                <x-label for="phone" value="Téléphone" />
                <x-input id="phone" class="block mt-1 w-full" type="text" name="phone" :value="old('phone')" required />
            </div>

            <div class="mt-4">
                <x-label for="address" value="Adresse" />
                <x-input id="address" class="block mt-1 w-full" type="text" name="address" :value="old('address')" required />
            </div>

            <div class="mt-4">
                <x-label for="password" value="Mot de passe" />
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            </div>

            <div class="mt-4">
                <x-label for="password_confirmation" value="Confirmer le mot de passe" />
                <x-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            </div>

            <div class="flex items-center justify-between mt-6">
                <a class="underline text-sm" href="{{ route('login') }}">
                    Déjà inscrit ?
                </a>

                <x-button class="ms-4">
                    S'inscrire
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>