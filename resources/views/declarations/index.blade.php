@extends('layouts.app')

@section('title', 'Déclarations d\'inondation')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-10">
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#333]">Déclarations d'inondation</h1>
            <p class="text-sm text-[#666]">Déclarations d'inondation en attente de validation.</p>
        </div>
        <a href="{{ route('inondation.declarer', ['saisie' => 'agent']) }}"
           class="rounded-lg bg-[#3388ff] px-4 py-2 text-sm text-white hover:bg-[#1e5aa8]">
            + Nouvelle déclaration
        </a>
    </div>
    @if (session('status'))
        <p class="mb-4 rounded-lg bg-[#e8f8e8] p-3 text-sm text-[#157a3f]">{{ session('status') }}</p>
    @endif

    @forelse ($declarations as $declaration)
        @php
            $joursAttente = max(0, (int) $declaration->date_declaration->startOfDay()->diffInDays(now()->startOfDay(), false));
            $urgent = $joursAttente >= config('triage.declaration_urgent_after_days');
        @endphp
        <div class="mb-3 flex items-center justify-between rounded-lg border-l-4 p-4
            {{ $urgent ? 'border-[#d73027] bg-[#fff5f5]' : 'border-[#fc8d59] bg-[#fff8e8]' }}">
            <div>
                <p class="font-semibold text-[#333]">
                    Déclaration n° {{ $declaration->id }}
                    @if ($urgent)
                        <span class="ml-2 rounded-full bg-[#d73027] px-2 py-0.5 text-xs font-semibold text-white">Urgent</span>
                    @endif
                </p>
                <p class="text-sm text-[#666]">{{ $declaration->type_label }}</p>
                <p class="text-xs {{ $urgent ? 'font-semibold text-[#b8220a]' : 'text-[#888]' }}">
                    En attente depuis {{ $joursAttente }} {{ $joursAttente > 1 ? 'jours' : 'jour' }}
                    · reçue le {{ $declaration->date_declaration->format('d/m/Y H:i') }}
                </p>
                <p class="text-xs text-[#888]">
                    Canal : {{ str_replace('_', ' ', $declaration->canal) }}
                    @if ($declaration->enregistre_par_id)
                        · saisie par {{ $declaration->enregistrePar?->name ?? 'Compte supprimé' }}
                    @endif
                </p>
            </div>
            @if ($declaration->photo_path)
                <img src="{{ asset('storage/' . $declaration->photo_path) }}"
                     alt="Photo de la déclaration {{ $declaration->id }}"
                     class="h-16 w-16 rounded border border-[#e8e8e8] object-cover">
            @endif
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('details.declaration', $declaration) }}"
                   class="rounded-lg bg-[#3388ff] px-4 py-2 text-sm text-white hover:bg-[#1e5aa8]">
                    Traiter
                </a>
                @if (auth()->user()->role === 'administrateur')
                    <a href="{{ route('admin.declarations.edit', $declaration) }}" class="rounded-lg border border-[#3388ff] px-3 py-2 text-sm text-[#3388ff]">
                        Modifier
                    </a>
                    <form method="POST" action="{{ route('admin.declarations.destroy', $declaration) }}"
                          onsubmit="return confirm('Supprimer cette déclaration ? Elle sera retirée des listes.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg border border-[#d73027] px-3 py-2 text-sm text-[#d73027]">
                            Supprimer
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <p class="text-sm text-[#666]">Aucune déclaration en attente.</p>
    @endforelse
</div>
@endsection