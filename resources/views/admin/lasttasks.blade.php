@extends('layout.admin')
@section('title', 'Dernière tâche créée')

@section('content')
<div style="max-width:800px; margin:auto; margin-top:40px;">

    <div style="background:white; border-radius:10px; box-shadow:0 4px 15px rgba(0,0,0,0.1); overflow:hidden;">
        <div style="background-color:#3b82f6; color:white; padding:15px 20px; font-size:18px; font-weight:bold;">
            📌 Dernière tâche créée
        </div>

        <div style="padding:20px;">
            @if($tasks)
                <table style="width:100%; border-collapse:collapse;">
                    <tbody>
                        <tr style="border-bottom:1px solid #e5e7eb;">
                            <td style="padding:10px; font-weight:bold;">👤 Utilisateur</td>
                            <td style="padding:10px;">{{ $tasks->user->email }}</td>
                        </tr>
                        <tr style="border-bottom:1px solid #e5e7eb;">
                            <td style="padding:10px; font-weight:bold;">📝 Intitulé</td>
                            <td style="padding:10px;">{{ $tasks->prenom ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td style="padding:10px; font-weight:bold;">📅 Créée le</td>
                            <td style="padding:10px;">
                                <span style="background:#6b7280; color:white; padding:3px 8px; border-radius:5px; font-size:0.9rem;">
                                    {{ $tasks->created_at->format('d/m/Y H:i') }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            @else
                <div style="padding:10px; background:#fbbf24; color:#92400e; border-radius:5px; text-align:center;">
                    🚫 Aucune tâche disponible.
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
