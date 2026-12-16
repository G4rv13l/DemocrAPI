{{-- Formulaire d'ajout ET de modification d'un ennemi.
     $enemy->exists vaut false pour un nouvel ennemi, true pour un ennemi déjà en base. --}}
@extends('planets.base')

@section('title', $enemy->exists ? "Edit {$enemy->name}" : 'Add an enemy')

@section('content')
    <p><a href="{{ route('enemies.index') }}">&larr; Back to the bestiary</a></p>

    <h1>{{ $enemy->exists ? "Edit {$enemy->name}" : 'Add an enemy' }}</h1>

    {{-- Liste des erreurs (clé d'API invalide, champ manquant...) --}}
    @if ($errors->any())
        <ul class="message error">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form class="enemy-form" method="POST"
          action="{{ $enemy->exists ? route('enemies.update', $enemy) : route('enemies.store') }}">
        {{-- Jeton de sécurité obligatoire pour tout formulaire POST dans Laravel --}}
        @csrf
        {{-- Un formulaire HTML ne sait pas envoyer PUT : Laravel lit ce champ caché --}}
        @if ($enemy->exists)
            @method('PUT')
        @endif

        <label for="name">Name</label>
        {{-- old() remet la valeur saisie si le formulaire revient avec une erreur --}}
        <input id="name" name="name" type="text" maxlength="100" required
               value="{{ old('name', $enemy->name) }}">

        <label for="faction">Faction</label>
        <select id="faction" name="faction" required>
            <option value="">Choose a faction</option>
            @foreach ($factions as $faction)
                <option value="{{ $faction->slug() }}"
                    @selected(old('faction', $enemy->faction?->slug()) === $faction->slug())>
                    {{ $faction->label() }}
                </option>
            @endforeach
        </select>

        <label for="health">Health (optional)</label>
        <input id="health" name="health" type="number" min="1"
               value="{{ old('health', $enemy->health) }}">

        <label for="description">Description (optional)</label>
        <textarea id="description" name="description" rows="4">{{ old('description', $enemy->description) }}</textarea>

        <label for="api_key">API key</label>
        <input id="api_key" name="api_key" type="password" required autocomplete="off">

        <button type="submit">{{ $enemy->exists ? 'Save changes' : 'Add enemy' }}</button>
    </form>

    {{-- Suppression : formulaire séparé, envoyé en DELETE, lui aussi protégé par la clé --}}
    @if ($enemy->exists)
        <h2>Delete this enemy</h2>
        <form class="enemy-form" method="POST" action="{{ route('enemies.destroy', $enemy) }}"
              onsubmit="return confirm('Delete {{ $enemy->name }}?');">
            @csrf
            @method('DELETE')

            <label for="delete_api_key">API key</label>
            <input id="delete_api_key" name="api_key" type="password" required autocomplete="off">

            <button type="submit" class="danger">Delete</button>
        </form>
    @endif
@endsection
