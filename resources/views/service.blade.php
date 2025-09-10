
@extends('layouts.app')
@section('title','Service - Gestion des stagiaires')
@section('content')
<div style="max-width:1100px; margin:0 auto; padding:40px 20px; text-align:center;">
    
    <h1 style="font-size:2.5rem; margin-bottom:40px; color:#333;">
        Nos Services
    </h1>

    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:20px;">
        
        <!-- Service 1 -->
        <div style="background:#fff; border-radius:12px; box-shadow:0 4px 8px rgba(0,0,0,0.1); padding:20px;">
            <div style="font-size:40px; margin-bottom:15px; color:#4facfe;">👨‍🎓</div>
            <h3 style="font-size:1.3rem; margin-bottom:15px; color:#444;">Suivi des stagiaires</h3>
            <p style="font-size:0.95rem; color:#666;">Suivi en temps réel, avancement des projets, rapports clairs.</p>
        </div>

        <!-- Service 2 -->
        <div style="background:#fff; border-radius:12px; box-shadow:0 4px 8px rgba(0,0,0,0.1); padding:20px;">
            <div style="font-size:40px; margin-bottom:15px; color:#4facfe;">📝</div>
            <h3 style="font-size:1.3rem; margin-bottom:15px; color:#444;">Gestion des tâches</h3>
            <p style="font-size:0.95rem; color:#666;">Ajouter, modifier et suivre des tâches avec échéances.</p>
        </div>

        <!-- Service 3 -->
        <div style="background:#fff; border-radius:12px; box-shadow:0 4px 8px rgba(0,0,0,0.1); padding:20px;">
            <div style="font-size:40px; margin-bottom:15px; color:#4facfe;">📊</div>
            <h3 style="font-size:1.3rem; margin-bottom:15px; color:#444;">Évaluation des performances</h3>
            <p style="font-size:0.95rem; color:#666;">Statistiques détaillées, graphiques et suivi individuel.</p>
        </div>

        <!-- Service 4 -->
        <div style="background:#fff; border-radius:12px; box-shadow:0 4px 8px rgba(0,0,0,0.1); padding:20px;">
            <div style="font-size:40px; margin-bottom:15px; color:#4facfe;">🔒</div>
            <h3 style="font-size:1.3rem; margin-bottom:15px; color:#444;">Gestion des utilisateurs</h3>
            <p style="font-size:0.95rem; color:#666;">Ajouter/supprimer des stagiaires et gérer les rôles.</p>
        </div>

    </div>
</div>
@endsection
