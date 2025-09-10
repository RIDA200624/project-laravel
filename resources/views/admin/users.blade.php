@extends('layout.admin')

@section('content')
<h1 style="margin-bottom:20px;">Liste des utilisateurs</h1>

<table style="width:100%; border-collapse:collapse;">
    <thead>
        <tr style="background-color:#1f2937; color:white;">
            <th style="padding:10px; text-align:left;">Prénom</th>
            <th style="padding:10px; text-align:left;">Actions</th>
        </tr>
    </thead>
    
    <tbody>
        @foreach($users as $user)
        <tr style="border-bottom:1px solid #ccc;">
            <td style="padding:10px;">{{ $user->prenom }}</td>
            <td style="padding:10px; display:flex; gap:10px;">
               
                <a href="{{ route('admin.users.show',$user->user_id ) }}" 
                   style="padding:5px 10px; background-color:#1f2937; color:white; text-decoration:none; border-radius:5px;">
                   Voir
                </a>
        
                <form action="{{ route('admin.users.destroy', $user->user_id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        style="padding:7px 10px; background-color:#ff0000; color:white; border:none; border-radius:5px; cursor:pointer;">
                        Supprimer
                    </button>
                </form>

            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
