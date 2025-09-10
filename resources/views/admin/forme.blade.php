@extends('layoutss.admin-login')
@section('title','Connexion Admin')

@section('content')
<section style="max-width:400px; margin:100px auto; padding:30px; background:#fff; border-radius:10px; box-shadow:0 4px 15px rgba(0,0,0,0.2);">
    <h2 style="text-align:center; margin-bottom:20px;">Login Admin</h2>

 

    <form method="POST" action="{{ route('login.send') }}">
        @csrf
        @if (session('error'))
            <p style="color: red; margin-bottom:10px">          
               {{ session('error') }}
            </p>
            
        @endif
        <div style="margin-bottom:15px;">
            <label>Prénom</label>
            <input type="text" name="prenom" required style="width:100%; padding:8px; border-radius:5px; border:1px solid #ccc;">
        </div>

        <div style="margin-bottom:15px;">
            <label>Email</label>
            <input type="email" name="email" required style="width:100%; padding:8px; border-radius:5px; border:1px solid #ccc;">
        </div>

        <div style="margin-bottom:15px;">
            <label>Mot de passe</label>
            <input type="password" name="password" required style="width:100%; padding:8px; border-radius:5px; border:1px solid #ccc;">
        </div>

        <button type="submit" style="width:100%; padding:10px; background:#1f2937; color:white; border:none; border-radius:5px; font-weight:bold;">
            Se connecter
        </button>
    </form>
</section>
@endsection
