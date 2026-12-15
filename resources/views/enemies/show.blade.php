{{-- Fiche détaillée d'un ennemi --}}
@extends('planets.base')

@section('title', $enemy->name)

@section('content')
    <p><a href="{{ route('enemies.index') }}">&larr; Back to the bestiary</a></p>

    @include('enemies.status')

    <h1>{{ $enemy->name }}</h1>

    <dl class="info-list">
        <dt>Faction</dt>
        <dd>{{ $enemy->faction->label() }}</dd>

        <dt>Health</dt>
        <dd>{{ $enemy->health ?? 'Unknown' }}</dd>

        <dt>Description</dt>
        <dd>{{ $enemy->description ?? '-' }}</dd>
    </dl>

    <p><a class="button" href="{{ route('enemies.edit', $enemy) }}">Edit or delete</a></p>
@endsection
