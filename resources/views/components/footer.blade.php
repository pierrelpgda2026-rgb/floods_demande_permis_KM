<footer class="mt-16 bg-[#333] py-12 text-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <!-- Top Section avec Logo Commune -->
        <div class="mb-8 border-b border-[#555] pb-8">
            <div class="mb-6 flex items-center justify-center gap-4">
                <img src="{{ asset('images/commune-keur-massar.webp') }}"
                     alt="Commune de Keur Massar"
                     class="h-16 w-auto">
                <div class="text-center">
                    <h3 class="text-lg font-bold">Plateforme Officielle</h3>
                    <p class="text-sm text-[#aaa]">Commune de Keur Massar</p>
                </div>
            </div>
        </div>

        <!-- Main Footer Content -->
        <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
            <div>
                <h3 class="mb-4 text-lg font-bold">À propos</h3>
                <p class="text-[#aaa]">Plateforme de gestion des inondations et permis de construire pour la Commune de Keur Massar, Sénégal.</p>
            </div>

            <div>
                <h3 class="mb-4 text-lg font-bold">Liens utiles</h3>
                <ul class="space-y-2 text-[#aaa]">
                    <li><a href="/carte" class="transition hover:text-white">Carte interactive</a></li>
                    <li><a href="/inondation-declarer" class="transition hover:text-white">Déclarer une inondation</a></li>
                    @auth
                        <li><a href="/tableau-de-bord" class="transition hover:text-white">Statistiques</a></li>
                    @endauth
                    <li><a href="/docs" class="transition hover:text-white">Documentation</a></li>
                </ul>
            </div>

            <div>
                <h3 class="mb-4 text-lg font-bold">Contact</h3>
                <p class="text-[#aaa]">
                    <strong>Mairie de Keur Massar</strong><br>
                    Email: <a href="mailto:communedekeurmassar@gmail.com" class="transition hover:text-white">communedekeurmassar@gmail.com</a><br>
                    Tel: 33 837 70 06<br>
                    Site: <a href="https://communedekeurmassar.site123.me" class="transition hover:text-white" target="_blank">communedekeurmassar.site123.me</a>
                </p>
            </div>
        </div>

        <!-- Bottom Section -->
        <div class="mt-8 border-t border-[#555] pt-8 text-center text-[#aaa]">
            <p>&copy; 2026 Plateforme Gestion Inondations &amp; Permis — Commune de Keur Massar. Tous droits réservés.</p>
            <p class="mt-2 text-sm">Plateforme développée en partenariat avec les services municipaux.</p>
        </div>
    </div>
</footer>