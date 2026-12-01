@extends('layouts.app')

@section('content')
<div style="max-width: 700px; margin: 0 auto; padding: 20px;">
    <h1>Modifier l'utilisateur</h1>

    @if ($errors->any())
        <div style="padding: 12px; background: #ffe8e8; color: #d73027;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('dashboard.users-update', $user) }}" style="display: grid; gap: 12px; margin-top: 20px;">
        @csrf
        @method('PUT')

        <label>
            Nom
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required style="display: block; width: 100%; padding: 8px;">
        </label>

        <label>
            Email
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required style="display: block; width: 100%; padding: 8px;">
        </label>

        <label>
            Rôle
            <select name="role" required style="display: block; width: 100%; padding: 8px;">
                @foreach (['administrateur', 'agent_instructeur', 'citoyen'] as $role)
                    <option value="{{ $role }}" @selected(old('role', $user->role) === $role)>{{ $role }}</option>
                @endforeach
            </select>
        </label>

        <div>
            <x-button type="submit" variant="success">Enregistrer</x-button>
            <x-button variant="secondary" href="{{ route('dashboard.users-list') }}">Annuler</x-button>
        </div>
    </form>
</div>
@endsection
