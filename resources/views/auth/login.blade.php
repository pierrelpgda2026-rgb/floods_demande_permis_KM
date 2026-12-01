@extends('layouts.app')

@section('title', 'Se connecter')

@section('content')
    <div class="mx-auto flex min-h-[calc(100vh-16rem)] max-w-md items-center px-4 py-12">
        <x-card title="Se connecter" class="w-full">
            @if (session('status'))
                <div class="mb-4 rounded-lg bg-[#e8f4ff] p-4 text-sm text-[#1e5aa8]">
                    {{ session('status') }}
                </div>
            @endif

            <form id="loginForm" action="{{ route('login.post') }}" method="POST" class="space-y-5">
                @csrf

                <x-input label="Email" type="email" name="email" required value="{{ old('email') }}" error="{{ $errors->first('email') }}" />
                <x-input label="Mot de passe" type="password" name="password" required error="{{ $errors->first('password') }}" />

                <x-button type="submit" size="lg" class="w-full">Se connecter</x-button>
            </form>

            <p class="mt-5 text-center text-sm text-[#666]">
                Pas de compte ?
                <a href="{{ route('register') }}" class="font-semibold text-[#3388ff] hover:text-[#1e5aa8]">S'inscrire</a>
            </p>
        </x-card>
    </div>
@endsection
