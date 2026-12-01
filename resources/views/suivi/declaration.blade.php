@extends('layouts.app')

@section('title', 'Suivre ma déclaration')

@section('content')
<div class="mx-auto max-w-xl px-4 py-12">
    <h1 class="mb-2 text-2xl font-bold text-[#333]">Suivre ma déclaration</h1>
    <p class="mb-8 text-sm text-[#666]">Saisissez le code reçu lors de votre déclaration et le numéro de téléphone utilisé.</p>

    <form method="POST" action="{{ route('suivi.rechercher') }}" class="space-y-4 rounded-lg border border-[#e8e8e8] bg-white p-6">
        @csrf
        <div>
            <label for="code" class="mb-1 block text-sm font-medium">Code de suivi</label>
            <input id="code" name="code" maxlength="8" value="{{ old('code') }}"
                   required autocomplete="off" class="w-full rounded border border-[#ddd] px-3 py-2 uppercase">
        </div>
        <div>
            <label for="telephone" class="mb-1 block text-sm font-medium">Téléphone</label>
            <input id="telephone" name="telephone" type="tel" value="{{ old('telephone') }}"
                   required autocomplete="tel" class="w-full rounded border border-[#ddd] px-3 py-2">
        </div>
        @error('code')
            <p class="text-sm text-[#d73027]">{{ $message }}</p>
        @enderror
        @error('telephone')
            <p class="text-sm text-[#d73027]">{{ $message }}</p>
        @enderror
        <button type="submit" class="w-full rounded-lg bg-[#3388ff] px-4 py-2 text-white hover:bg-[#1e5aa8]">
            Voir l'état de ma déclaration
        </button>
    </form>

    @isset($declaration)
        @php
            $libelles = [
                'en_attente' => 'En cours de vérification',
                'vérifiée' => 'Vérifiée',
                'rejetée' => 'Non retenue',
            ];
        @endphp
        <div class="mt-8 rounded-lg border border-[#e8e8e8] bg-white p-6 text-sm">
            <h2 class="mb-4 text-base font-semibold">Déclaration n° {{ $declaration->id }}</h2>
            <dl class="grid grid-cols-2 gap-3">
                <dt class="text-[#888]">Statut</dt>
                <dd class="font-semibold">{{ $libelles[$declaration->statut] ?? $declaration->statut }}</dd>
                <dt class="text-[#888]">Date</dt>
                <dd>{{ $declaration->date_declaration->format('d/m/Y H:i') }}</dd>
                <dt class="text-[#888]">Quartier</dt>
                <dd>{{ $declaration->quartier?->nom ?? 'Non détecté' }}</dd>
            </dl>
            @if ($declaration->statut === 'rejetée' && $declaration->motif_rejet)
                <div class="mt-4 rounded-lg bg-[#ffe8e8] p-3 text-sm text-[#b8220a]">
                    <strong>Motif :</strong> {{ $declaration->motif_rejet }}
                </div>
            @endif
            <form method="POST" action="{{ route('suivi.rapport') }}" class="mt-4">
                @csrf
                <input type="hidden" name="code" value="{{ $code }}">
                <input type="hidden" name="telephone" value="{{ $telephone }}">
                <button type="submit" class="rounded-lg border border-[#3388ff] px-4 py-2 text-sm text-[#3388ff] hover:bg-[#e8f4ff]">
                    Télécharger le rapport (PDF)
                </button>
            </form>
        </div>
    @endisset
</div>
@endsection
