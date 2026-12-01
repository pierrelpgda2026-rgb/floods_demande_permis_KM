@extends('layouts.app')

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <h1>Gestion des utilisateurs</h1>

    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr style="background: #f5f5f5;">
                <th style="padding: 10px; text-align: left;">Nom</th>
                <th style="padding: 10px; text-align: left;">Email</th>
                <th style="padding: 10px; text-align: left;">Rôle</th>
                <th style="padding: 10px; text-align: left;">Créé</th>
                <th style="padding: 10px; text-align: left;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 10px;">{{ $user->name }}</td>
                    <td style="padding: 10px;">{{ $user->email }}</td>
                    <td style="padding: 10px;">
                        <span style="background: #e8f4f8; padding: 4px 8px; border-radius: 4px; font-size: 12px;">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td style="padding: 10px;">{{ $user->created_at->format('d/m/Y') }}</td>
                    <td style="padding: 10px;">
                        <a href="/dashboard/users/{{ $user->id }}/edit" style="color: #3388ff; text-decoration: none;">Éditer</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection