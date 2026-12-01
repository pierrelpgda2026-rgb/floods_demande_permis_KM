<header class="sticky top-0 z-50 border-b border-[#e8e8e8] bg-white shadow-sm">
    <nav class="flex min-h-16 w-full items-center justify-between gap-2 px-4 py-2 sm:gap-4 sm:px-6 lg:px-8">
        <!-- Gauche : logo commune + titre -->
        <div class="flex min-w-0 items-center gap-4">
              <img src="{{ asset('images/commune-keur-massar.webp') }}"
                 alt="Commune de Keur Massar"
                  class="h-8 w-auto shrink-0 sm:h-12">
            <div class="hidden h-10 w-px shrink-0 bg-[#e8e8e8] sm:block"></div>
            <a href="/" class="flex min-w-0 items-center gap-2 text-sm font-bold leading-tight text-[#3388ff] sm:text-base lg:text-lg">
                🌊 Gestion des inondations &amp; permis de construire
            </a>
        </div>

        <!-- Centre : menu -->
        @php
            $role = auth()->user()?->role;
            $dashboard = match ($role) {
                'administrateur' => '/dashboard/admin',
                'agent_instructeur' => '/dashboard/agent',
                default => '/dashboard/citoyen',
            };
            $peutTraiter = in_array($role, ['agent_instructeur', 'administrateur']);
        @endphp

        <div class="hidden items-center gap-4 md:flex">
            <a href="/carte" class="text-[#333] transition hover:text-[#3388ff]">Carte</a>
            @if (! $peutTraiter)
                <a href="/inondation-declarer" class="text-[#333] transition hover:text-[#3388ff]">Déclarer</a>
                <a href="{{ route('permis.create') }}" class="text-[#333] transition hover:text-[#3388ff]">Permis</a>
            @endif
            <a href="{{ route('suivi.formulaire') }}" class="text-[#333] transition hover:text-[#3388ff]">Suivi</a>
            @auth
                <a href="{{ $dashboard }}" class="text-[#333] transition hover:text-[#3388ff]">Tableau de bord</a>

                @if ($role === 'administrateur')
                    <a href="{{ route('historique.index') }}" class="text-[#333] transition hover:text-[#3388ff]">Historique</a>
                @endif

                @if ($peutTraiter)
                    <a href="{{ route('declarations.index') }}" class="text-[#333] transition hover:text-[#3388ff]">
                        Déclarations
                        @if ($enAttenteDeclarations > 0)
                            <span class="ml-1 rounded-full bg-[#d73027] px-2 py-0.5 text-xs font-semibold text-white">{{ $enAttenteDeclarations }}</span>
                        @endif
                    </a>
                    <a href="{{ route('demandes.index') }}" class="text-[#333] transition hover:text-[#3388ff]">
                        Demandes
                        @if ($enAttenteDemandes > 0)
                            <span class="ml-1 rounded-full bg-[#d73027] px-2 py-0.5 text-xs font-semibold text-white">{{ $enAttenteDemandes }}</span>
                        @endif
                    </a>
                @endif

                <a href="/tableau-de-bord" class="text-[#333] transition hover:text-[#3388ff]">Statistiques</a>
            @endauth
        </div>

        <!-- Droite : authentification -->
        <div class="flex shrink-0 items-center gap-2">
            @auth
                <form action="/logout" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-sm text-[#d73027] transition hover:text-[#b8220a]">
                        Déconnexion
                    </button>
                </form>
            @else
                <a href="/login" class="rounded-lg border border-[#3388ff] px-3 py-1.5 text-sm text-[#3388ff] transition hover:bg-[#e8f4ff]">
                    Connexion
                </a>
                <a href="/register" class="rounded-lg bg-[#3388ff] px-3 py-1.5 text-sm text-white transition hover:bg-[#1e5aa8]">
                    S'inscrire
                </a>
            @endauth
        </div>
    </nav>
</header>