@extends('layouts.app')
@section('content')
@section('title','Forgot Password - Gestion Stagiaire')
 
  
    <div style="width: 700px; margin: 100px auto; padding: 40px; background: #f4f4f4; 
            border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); font-family: Arial, sans-serif;">

    <h1 style="text-align:center; margin-bottom: 20px; color: #333;">Réinitialisation du mot de passe</h1>

    <p style="text-align:center; color: #555; line-height: 1.6; margin-bottom: 30px;">
        Entrez l’adresse email associée à votre compte. Nous vous enverrons un lien sécurisé
        pour réinitialiser votre mot de passe et accéder de nouveau à votre espace.
    </p>

    <form style="display: flex; flex-direction: column; align-items: center; gap: 20px;" method="POST" action="{{ route('forgot.send') }}">
        @csrf
        @if (session('message'))
        <div style="background:#d4edda; color:#155724; padding:10px; margin-bottom:20px; border-radius:5px; text-align:center;">
            {{session('message') }}
        </div>
            
        @endif


        @if (session('error'))
        <div style="background:#f8d7da; color:#721c24; padding:10px; margin-bottom:20px; border-radius:5px; text-align:center;">
          {{ session('error') }}
        </div>
            
        @endif
        <input id="email" name="email" type="email" placeholder="Écrivez votre Email" required
               style="width: 80%; padding: 12px 15px; border: 1px solid #ccc; border-radius: 10px; font-size: 16px;">

        <button type="submit" 
                style="width: 50%; padding: 12px; background: #4CAF50; color: white; 
                       font-size: 16px; font-weight: bold; border: none; border-radius: 10px; 
                       cursor: pointer; transition: 0.3s;"
                onmouseover="this.style.background='#45a049';" 
                onmouseout="this.style.background='#4CAF50';">
            Envoyer
        </button>
    </form>

</div>

  
    @endsection






















