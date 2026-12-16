{{-- Page « bestiaire » : les ennemis regroupés par faction --}}
@extends('planets.base')

@section('title', 'Bestiary')

@section('content')
    <h1>Bestiary</h1>

    @include('enemies.status')

    <p><a class="button" href="{{ route('enemies.create') }}">+ Add an enemy</a></p>

    {{-- Une section par faction ennemie, même si elle n'a encore aucun membre --}}
    @foreach ($factions as $faction)
        {{-- L'id permet d'arriver directement sur la faction : /enemies#terminids --}}
        <h2 id="{{ $faction->slug() }}">{{ $faction->label() }}</h2>
        <p>{{ $faction->description() }}</p>

        {{-- $enemies est groupé par numéro de faction : get() renvoie null si la faction est vide --}}
        @php($members = $enemies->get($faction->value))

        @if ($members === null)
            <p class="message">No {{ $faction->label() }} in the bestiary yet.</p>
        @else
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Health</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($members as $enemy)
                            <tr>
                                <td><a href="{{ route('enemies.show', $enemy) }}">{{ $enemy->name }}</a></td>
                                <td>{{ $enemy->health ?? '-' }}</td>
                                <td><a href="{{ route('enemies.edit', $enemy) }}">edit</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    @endforeach
@endsection
