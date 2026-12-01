@extends('layouts.app')

@section('title', 'Créer un compte')

@section('content')
    <div class="mx-auto flex min-h-[calc(100vh-16rem)] max-w-md items-center px-4 py-12">
        <x-card title="Créer un compte" class="w-full">
            <form id="registerForm" action="{{ route('register.post') }}" method="POST" class="space-y-5">
                @csrf

                <x-input label="Nom complet" name="name" required value="{{ old('name') }}" error="{{ $errors->first('name') }}" />
                <x-input label="Email" type="email" name="email" required value="{{ old('email') }}" error="{{ $errors->first('email') }}" />
                <x-input label="Mot de passe" type="password" name="password" required minlength="8" error="{{ $errors->first('password') }}" />
                <x-input label="Confirmer le mot de passe" type="password" name="password_confirmation" required minlength="8" />

                <x-button type="submit" variant="success" size="lg" class="w-full">Créer un compte</x-button>
            </form>

            <p class="mt-5 text-center text-sm text-[#666]">
                Vous avez déjà un compte ?
                <a href="{{ route('login') }}" class="font-semibold text-[#3388ff] hover:text-[#1e5aa8]">Se connecter</a>
            </p>
        </x-card>
    </div>
@endsection
