@extends('layouts.app')

@section('title', 'Modifier la demande n° ' . $demande->id)

@section('content')
<div class="mx-auto max-w-2xl px-4 py-10">
    <h1 class="mb-6 text-2xl font-bold text-[#333]">Modifier la demande n° {{ $demande->id }}</h1>

    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-[#ffe8e8] p-4 text-sm text-[#b8220a]">
            <ul class="list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.demandes.update', $demande) }}" class="space-y-4 rounded-lg border border-[#e8e8e8] bg-white p-6">
        @csrf
        @method('PUT')

        <div>
            <label for="type_construction" class="mb-1 block text-sm font-medium">Type de construction</label>
            <input id="type_construction" name="type_construction" required maxlength="100"
                   value="{{ old('type_construction', $demande->type_construction) }}"
                   class="w-full rounded border border-[#ddd] px-3 py-2">
        </div>
        <div>
            <label for="description_projet" class="mb-1 block text-sm font-medium">Description du projet</label>
            <textarea id="description_projet" name="description_projet" rows="4" maxlength="1000"
                      class="w-full rounded border border-[#ddd] px-3 py-2">{{ old('description_projet', $demande->description_projet) }}</textarea>
        </div>
        <label class="flex items-center gap-2 text-sm font-medium">
            <input type="checkbox" name="titre_foncier_definitif" value="1" @checked(old('titre_foncier_definitif', $demande->titre_foncier_definitif))>
            Titre foncier définitif
        </label>
        <div>
            <label for="statut" class="mb-1 block text-sm font-medium">Statut</label>
            <select id="statut" name="statut" required class="w-full rounded border border-[#ddd] px-3 py-2">
                <option value="en_attente" @selected(old('statut', $demande->statut) === 'en_attente')>En attente</option>
                <option value="accepté" @selected(old('statut', $demande->statut) === 'accepté')>Accepté</option>
                <option value="refusé" @selected(old('statut', $demande->statut) === 'refusé')>Refusé</option>
            </select>
        </div>
        <div>
            <label for="motif_decision" class="mb-1 block text-sm font-medium">Motif de la décision</label>
            <textarea id="motif_decision" name="motif_decision" rows="3" maxlength="1000"
                      class="w-full rounded border border-[#ddd] px-3 py-2">{{ old('motif_decision', $demande->motif_decision) }}</textarea>
        </div>
        <div class="flex flex-wrap gap-3">
            <button type="submit" class="rounded-lg bg-[#3388ff] px-4 py-2 text-white hover:bg-[#1e5aa8]">Enregistrer</button>
            <a href="{{ route('details.permis', $demande) }}" class="rounded-lg border border-[#ddd] px-4 py-2 text-[#333]">Annuler</a>
        </div>
    </form>
</div>
@endsection
