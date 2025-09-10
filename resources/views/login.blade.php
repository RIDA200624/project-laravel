@extends('layouts.app')
@section('title','Connexion – Gestion des Stagiaires')
@section('content')
<section style="display:flex; justify-content:center; align-items:center; height:80vh; background:#f0f8ff;">
    <div style="background:#ffffff; padding:40px; border-radius:10px; box-shadow:0px 4px 15px rgba(0,0,0,0.2); width:500px;">
        <h2 style="margin-bottom:20px;margin-left:33%">Connexion</h2>
        @if ($errors->any())
            <div style="color: red">
                {{$errors->first()}}
            </div>
        @endif
        <form action="{{route('login.authenticate')}}" method="post">
            @csrf
            <input type="email" name="email" placeholder="Email" required 
                style="width:100%; padding:12px; margin:10px 0; border-radius:5px; border:1px solid #ccc;">

            <input type="password" name="password" placeholder="Mot de passe" required 
                style="width:100%; padding:12px; margin:10px 0; border-radius:5px; border:1px solid #ccc;">
                <a href="{{ route('forgot') }}" style="padding-left: 30% ;text-decoration:underline;color:rgb(12, 100, 147)">
                     Mot de passe oublié ?
                </a>

            <button type="submit" 
                style="width:100%; padding:12px; margin:10px 0; border:none; border-radius:5px; background:#4facfe; color:white; font-size:16px; cursor:pointer;">
                Login
            </button>

        </form>
        <button onclick="window.location.href='{{route('inscription')}}'" 
            style="width:100%; padding:12px; margin:10px 0; border-radius:5px; background:transparent; color:#4facfe; border:1px solid #4facfe; cursor:pointer;">
            Inscription
        </button>
    </div>
</section>


@endsection 



























