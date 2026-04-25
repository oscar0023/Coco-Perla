<x-guest-layout>
    <style>
        /* Fond sombre global identique au Dashboard */
        .min-h-screen {
            background-color: #121417 !important;
        }

        /* Carte de réinitialisation */
        .sm\:max-w-md {
            background-color: #1c1f23 !important;
            border: 1px solid #2d3136;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.5) !important;
        }

        /* Labels stylisés (Gris technique) */
        label {
            color: #6c757d !important;
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 1px;
        }

        /* Inputs sombres avec focus rose */
        input[type="email"], input[type="password"] {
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

        /* Bouton Reset Rose Coco */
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

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div class="block">
                <x-label for="email" value="{{ __('Email') }}" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            </div>

            <div class="mt-4">
                <x-label for="password" value="{{ __('Password') }}" />
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            </div>

            <div class="mt-4">
                <x-label for="password_confirmation" value="{{ __('Confirm Password') }}" />
                <x-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            </div>

            <div class="mt-6">
                <x-button class="w-full justify-center py-3">
                    {{ __('Reset Password') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>