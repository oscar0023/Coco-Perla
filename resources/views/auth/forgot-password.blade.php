<x-guest-layout>
    <style>
        /* Fond sombre global */
        .min-h-screen {
            background-color: #121417 !important;
        }

        /* Carte de récupération */
        .sm\:max-w-md {
            background-color: #1c1f23 !important;
            border: 1px solid #2d3136;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.5) !important;
            padding: 1rem;
        }

        /* Texte d'explication */
        .text-gray-600 {
            color: #a0aec0 !important;
            line-height: 1.6;
        }

        /* Labels stylisés */
        label {
            color: #6c757d !important;
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        /* Input sombre */
        input[type="email"] {
            background-color: #24282d !important;
            border: 1px solid #2d3136 !important;
            color: #e9ecef !important;
            border-radius: 8px !important;
            padding: 12px !important;
        }

        input:focus {
            border-color: #ff4d7e !important;
            box-shadow: 0 0 0 2px rgba(255, 77, 126, 0.2) !important;
            outline: none;
        }

        /* Bouton d'envoi Rose Coco */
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

        /* Titre Signature */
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

        <div class="mb-4 text-sm text-gray-600">
            {{ __('Mot de passe oublié ? Pas de problème. Indiquez-nous simplement votre adresse e-mail et nous vous enverrons un lien de réinitialisation qui vous permettra d\'en choisir un nouveau.') }}
        </div>

        @session('status')
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ $value }}
            </div>
        @endsession

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="block">
                <x-label for="email" value="{{ __('Adresse E-mail') }}" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            </div>

            <div class="mt-6">
                <x-button class="w-full justify-center py-3">
                    {{ __('Envoyer le lien de réinitialisation') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>