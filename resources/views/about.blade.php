@extends('layouts.app')
@section('title','À propos – Gestion des Stagiaires')

@section('content')
<section style="max-width:1000px; margin:50px auto; padding:50px; background:#ffffffcc; border-radius:15px; box-shadow:0 10px 25px rgba(0,0,0,0.1); font-family:Arial, sans-serif; color:#333; line-height:1.6;">
    
    <h1 style="text-align:center; font-size:36px; margin-bottom:30px; color:#1a1a2e;">
        À propos de notre site
    </h1>

    <p style="text-align:center; font-size:18px; margin-bottom:40px;">
        Notre plateforme a été conçue pour aider les stagiaires et les encadrants à organiser, suivre et gérer efficacement leurs tâches et projets.
        Chaque utilisateur peut centraliser ses tâches, suivre leur avancement et rester productif.
    </p>

    <div style="display:flex; flex-wrap:wrap; gap:30px; justify-content:center; margin-bottom:40px;">
        <div style="flex:1; min-width:250px; background:#f0f4f8; padding:20px; border-radius:10px; text-align:center;">
            <h3 style="color:#0e7abf; margin-bottom:15px;">Ajouter une tâche</h3>
            <p>Enregistrez facilement vos tâches avec description, date et image. Tout reste organisé dans votre espace personnel.</p>
        </div>
        <div style="flex:1; min-width:250px; background:#f0f4f8; padding:20px; border-radius:10px; text-align:center;">
            <h3 style="color:#0e7abf; margin-bottom:15px;">Consulter vos tâches</h3>
            <p>Visualisez vos tâches passées et en cours, et suivez leur avancement simplement et rapidement.</p>
        </div>
        <div style="flex:1; min-width:250px; background:#f0f4f8; padding:20px; border-radius:10px; text-align:center;">
            <h3 style="color:#0e7abf; margin-bottom:15px;">Suivi des stagiaires</h3>
            <p>Pour les encadrants, suivez l’évolution des tâches de vos stagiaires de manière claire et sécurisée.</p>
        </div>
    </div>

    <p style="text-align:center; font-size:16px; margin-bottom:30px;">
        Notre site offre une interface intuitive et sécurisée pour que chaque utilisateur puisse se concentrer sur ses tâches, sans perdre de temps.
    </p>

    <div style="text-align:center;">
        <a href="{{ route('index') }}" style="padding:12px 30px; background:#0e7abf; color:white; text-decoration:none; border-radius:8px; font-weight:bold; transition:0.3s;"
           onmouseover="this.style.backgroundColor='#095adc'" onmouseout="this.style.backgroundColor='#0e7abf'">
            Retour à l'accueil
        </a>
    </div>

</section>
@endsection
