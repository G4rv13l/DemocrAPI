{{-- Page d'accueil. Les textes sont en anglais ; l'attribut data-fr contient
     la traduction française, utilisée par le bouton EN/FR (script en bas de page).
     Seule cette page est bilingue pour l'instant. --}}
@extends('planets.base')

@section('title', 'Home')
@section('main-class', 'wide')

@section('content')
    <div class="lang-switch" role="group" aria-label="Language">
        <button type="button" data-lang="en" aria-pressed="true">EN</button>
        <button type="button" data-lang="fr" aria-pressed="false">FR</button>
    </div>

    <section class="hero">
        <div class="hero-text">
            <p class="eyebrow" data-fr="Helldivers 2 · API de données ouverte">Helldivers 2 · open data API</p>
            <h1 data-fr="La guerre galactique, servie en JSON.">The galactic war, served as JSON.</h1>
            <p class="lead" data-fr="DemocrAPI rassemble les planètes, l'état de la guerre et un bestiaire de Helldivers 2, et les met à disposition via une API REST simple et ce site.">
                DemocrAPI gathers the planets, the war status and a bestiary of Helldivers 2, and serves them through a simple REST API and this website.
            </p>
            <p class="hero-buttons">
                <a class="button" href="{{ route('planets.index') }}" data-fr="Explorer les planètes">Explore the planets</a>
                <a class="button secondary" href="{{ route('enemies.index') }}" data-fr="Parcourir le bestiaire">Browse the bestiary</a>
            </p>
        </div>

        {{-- Exemple de réponse, seulement si le bestiaire contient au moins un ennemi --}}
        @if ($example)
            <figure class="code-sample">
                <figcaption><span><span class="get">GET</span> /api/enemies/{{ $enemy->id }}</span><span>200 OK</span></figcaption>
                <pre>{{ $example }}</pre>
            </figure>
        @endif
    </section>

    <h2 data-fr="Ce que vous trouverez">What you will find</h2>
    <div class="cards">
        <article class="card">
            <h3 data-fr="Planètes">Planets</h3>
            <p data-fr="Toutes les planètes de la galaxie avec leur secteur, leur biome et leurs conditions, ainsi que le dernier état de la guerre importé du Helldivers Training Manual.">
                Every planet of the galaxy with its sector, biome and conditions, plus the latest war status imported from the Helldivers Training Manual.
            </p>
            <a href="{{ route('planets.index') }}" data-fr="Voir les planètes →">See the planets →</a>
        </article>
        <article class="card">
            <h3 data-fr="Bestiaire">Bestiary</h3>
            <p data-fr="Les ennemis de Super Earth, classés par faction. On peut en ajouter, modifier ou supprimer via un formulaire protégé par une clé d'API.">
                The enemies of Super Earth, sorted by faction. Members can be added, edited or removed through a form protected by an API key.
            </p>
            <a href="{{ route('enemies.index') }}" data-fr="Ouvrir le bestiaire →">Open the bestiary →</a>
        </article>
        <article class="card">
            <h3 data-fr="API ouverte">Open API</h3>
            <p data-fr="Du JSON simple via HTTP, sans compte pour la lecture. L'écriture demande une clé envoyée dans l'en-tête X-API-Key.">
                Plain JSON over HTTP, no account needed to read. Writing requires a key sent in the X-API-Key header.
            </p>
            <a href="#api" data-fr="Lire les routes →">Read the routes →</a>
        </article>
    </div>

    <h2 data-fr="Trois factions ennemies">Three enemy factions</h2>
    {{-- Noms français choisis par l'équipe : Terminides, Automatons, Illuministes --}}
    @php($frenchNames = ['terminids' => 'Terminides', 'automatons' => 'Automatons', 'illuminate' => 'Illuministes'])
    <div class="cards">
        @foreach ($factions as $faction)
            {{-- Chaque carte mène à la section de la faction dans le bestiaire --}}
            <a class="card faction-card faction-{{ $faction->slug() }}" href="{{ route('enemies.index') }}#{{ $faction->slug() }}">
                <strong data-fr="{{ $frenchNames[$faction->slug()] }}">{{ $faction->label() }}</strong>
                @php($count = $counts[$faction->value])
                <span data-fr="{{ $count }} {{ $count === 1 ? 'ennemi' : 'ennemis' }} dans le bestiaire">{{ $count }} {{ $count === 1 ? 'enemy' : 'enemies' }} in the bestiary</span>
            </a>
        @endforeach
    </div>

    <h2 id="api" data-fr="Routes de l'API">API routes</h2>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th data-fr="Méthode">Method</th>
                    <th>Route</th>
                    <th data-fr="Rôle">What it does</th>
                    <th data-fr="Clé">Key</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>GET</td><td>/api/ping</td><td data-fr="Vérifier que l'API répond">Check that the API is up</td><td data-fr="Non">No</td></tr>
                <tr><td>GET</td><td>/api/planets</td><td data-fr="Toutes les planètes">All planets</td><td data-fr="Non">No</td></tr>
                <tr><td>GET</td><td>/api/planets/{index}</td><td data-fr="Une planète">One planet</td><td data-fr="Non">No</td></tr>
                <tr><td>GET</td><td>/api/factions</td><td data-fr="Les factions ennemies">Enemy factions</td><td data-fr="Non">No</td></tr>
                <tr><td>GET</td><td>/api/factions/{faction}/enemies</td><td data-fr="Ennemis d'une faction">Enemies of one faction</td><td data-fr="Non">No</td></tr>
                <tr><td>GET</td><td>/api/enemies</td><td data-fr="Tous les ennemis">All enemies</td><td data-fr="Non">No</td></tr>
                <tr><td>GET</td><td>/api/enemies/{id}</td><td data-fr="Un ennemi">One enemy</td><td data-fr="Non">No</td></tr>
                <tr><td>POST</td><td>/api/enemies</td><td data-fr="Ajouter un ennemi">Add an enemy</td><td class="key" data-fr="Oui">Yes</td></tr>
                <tr><td>PUT · DELETE</td><td>/api/enemies/{id}</td><td data-fr="Modifier ou supprimer un ennemi">Edit or remove an enemy</td><td class="key" data-fr="Oui">Yes</td></tr>
            </tbody>
        </table>
    </div>
    <p>
        <a href="https://github.com/G4rv13l/DemocrAPI" data-fr="Documentation complète sur GitHub →">Full documentation on GitHub →</a>
    </p>

    <script>
        // Bouton EN/FR : remplace le texte de chaque élément qui a un attribut data-fr.
        // Le texte anglais d'origine est gardé dans data-en pour pouvoir revenir en arrière.
        document.querySelectorAll('.lang-switch button').forEach(function (button) {
            button.addEventListener('click', function () {
                var lang = button.dataset.lang;

                document.querySelectorAll('[data-fr]').forEach(function (element) {
                    if (element.dataset.en === undefined) {
                        element.dataset.en = element.textContent.trim();
                    }
                    element.textContent = lang === 'fr' ? element.dataset.fr : element.dataset.en;
                });

                document.documentElement.lang = lang;
                document.querySelectorAll('.lang-switch button').forEach(function (other) {
                    other.setAttribute('aria-pressed', other === button ? 'true' : 'false');
                });
            });
        });
    </script>
@endsection
