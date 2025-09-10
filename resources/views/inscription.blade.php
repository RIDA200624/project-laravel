@extends('layouts.app')
@section('title','Inscription – Gestion des Stagiaires')
@section('content')
<section style="display:flex; justify-content:center; align-items:center; height:80vh; background:#f0f8ff;">
    <div style="background:#ffffff; padding:40px; border-radius:10px; box-shadow:0px 4px 15px rgba(0,0,0,0.2); width:400px; text-align:center;">
        <h2 style="margin-bottom:20px;">Inscription</h2>
        <form action="{{route('inscription.store')}}" method="post">
            @csrf
            <input type="email" name="email" placeholder="Email" required 
                style="width:100%; padding:12px; margin:10px 0; border-radius:5px; border:1px solid #ccc;">
            <input type="password" name="password" placeholder="Mot de passe" required 
                style="width:100%; padding:12px; margin:10px 0; border-radius:5px; border:1px solid #ccc;">
            <input type="password" name="password_confirmation" placeholder="Confirmer le mot de passe" required 
                style="width:100%; padding:12px; margin:10px 0; border-radius:5px; border:1px solid #ccc;">
            <button type="submit" 
                style="width:100%; padding:12px; margin:10px 0; border:none; border-radius:5px; background:#0d9229; color:white; font-size:16px; cursor:pointer">
                M’inscrire
            </button>
        </form>
        <button type="button" onclick="window.location.href='{{ route('login') }}'" 
            style="width:100%; padding:12px; margin:10px 0; border-radius:5px; background:rgb(34, 144, 223); color:#feffff; border:1px solid #4facfe; cursor:pointer">
            Déjà inscrit ? Connexion
        </button>
    </div>
</section>

    
@endsection
