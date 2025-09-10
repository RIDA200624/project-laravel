@extends('layout.admin')
@section('title','Tableau de bord')

@section('content')
    <h1 style="font-size:32px; margin-bottom:20px;">Bienvenue {{ $admin->prenom ?? 'Admin'}}</h1>
    <p style="margin-bottom:30px;">Voici un aperçu des informations importantes pour la gestion du site.</p>

    <div style="display:flex; gap:20px; flex-wrap:wrap;">
        <div style="background-color:white; padding:20px; flex:1 1 200px; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
            <h2 style="font-size:20px; margin-bottom:10px;">Utilisateurs</h2>
            <p style="font-size:36px; font-weight:bold;">{{ $nombreuser }}</p>
            <p>Nombre total d'utilisateurs</p>
        </div>

        <div style="background-color:white; padding:20px; flex:1 1 200px; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
            <h2 style="font-size:20px; margin-bottom:10px;">Tâches</h2>
            <p style="font-size:36px; font-weight:bold;">{{ $nombretask }}</p>
            <p>Tâches en cours</p>
        </div>

        
        <div style="background-color:white; padding:20px; flex:1 1 200px; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
            <h2 style="font-size:20px; margin-bottom:10px;">Actifs</h2>
            <p style="font-size:36px; font-weight:bold;">{{ $usersAvecTache }}</p>
            <p>Utilisateurs ayant au moins une tâche</p>
        </div>
    </div>
@endsection
