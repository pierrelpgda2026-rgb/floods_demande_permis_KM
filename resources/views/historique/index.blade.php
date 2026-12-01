@extends('layouts.app')

@section('title', 'Historique des actions')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-10">
    <h1 class="mb-2 text-2xl font-bold text-[#333]">Historique des actions</h1>
    <p class="mb-6 text-sm text-[#666]">Toutes les actions enregistrées sur la plateforme.</p>

    <form method="GET" action="{{ route('historique.index') }}"
          class="mb-6 grid grid-cols-1 gap-3 rounded-lg border border-[#e8e8e8] bg-white p-4 md:grid-cols-5">
        <select name="action" class="rounded border border-[#ddd] px-3 py-2 text-sm">
            <option value="">Toutes les actions</option>
            @foreach ($actions as $actionOption)
                <option value="{{ $actionOption }}" @selected(request('action') === $actionOption)>{{ $actionOption }}</option>
            @endforeach
        </select>

        <select name="entite_type" class="rounded border border-[#ddd] px-3 py-2 text-sm">
            <option value="">Tous les types</option>
            @foreach ($typesEntite as $type)
                <option value="{{ $type }}" @selected(request('entite_type') === $type)>{{ $type }}</option>
            @endforeach
        </select>

        <select name="user_id" class="rounded border border-[#ddd] px-3 py-2 text-sm">
            <option value="">Tous les utilisateurs</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}" @selected(request('user_id') === (string) $user->id)>{{ $user->name }}</option>
            @endforeach
        </select>

        <button type="submit" class="rounded-lg bg-[#3388ff] px-4 py-2 text-sm text-white hover:bg-[#1e5aa8]">
            Filtrer
        </button>

        <a href="{{ route('historique.index') }}" class="px-4 py-2 text-center text-sm text-[#3388ff] hover:underline">
            Réinitialiser
        </a>
    </form>

    <div class="overflow-x-auto rounded-lg border border-[#e8e8e8] bg-white">
        <table class="w-full text-sm">
            <thead class="bg-[#f9f9f9] text-left text-[#666]">
                <tr>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Utilisateur</th>
                    <th class="px-4 py-3">Action</th>
                    <th class="px-4 py-3">Élément</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($historique as $entry)
                    <tr class="border-t border-[#f0f0f0]">
                        <td class="whitespace-nowrap px-4 py-2 text-[#666]">
                            {{ $entry->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-4 py-2">{{ $entry->user?->name ?? 'Visiteur' }}</td>
                        <td class="px-4 py-2">{{ $entry->action }}</td>
                        <td class="px-4 py-2 text-[#666]">{{ $entry->entite_type }} #{{ $entry->entite_id }}</td>
                        <td class="px-4 py-2 text-right">
                            @php
                                $urlDetail = match ($entry->entite_type) {
                                    'inondation_declaree' => route('details.declaration', $entry->entite_id),
                                    'demande_permis', 'permis' => route('details.permis', $entry->entite_id),
                                    default => null,
                                };
                            @endphp
                            @if ($urlDetail)
                                <a href="{{ $urlDetail }}" class="text-xs text-[#3388ff] hover:underline">Détails</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-[#666]">Aucune action enregistrée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $historique->links() }}
    </div>
</div>
@endsection
