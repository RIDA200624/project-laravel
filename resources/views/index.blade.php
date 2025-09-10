@extends('layouts.app')
@section('title','Tableau de bord – Gestion des Stagiaires')
@section('content')
 <section class="hero container">
    <div class="hero-text">
        <h1><strong>Bienvenue, suivez vos tâches et avancez dans votre stage</strong></h1>
        <p>Organisez, suivez et évaluez vos missions de stage en un seul endroit.</p>
        <a href="{{route('login')}}"><span class="btn-login">LOGIN</span></a>
        

    </div>

    <div class="hero-image">
        <img src="images/choix-du-theme-du-travailleur_23-2148617959(1).jpg" alt="Logo">
    </div>
  </section>
   <style>
 .hero {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 80px 50px;
    background:rgb(255, 255, 255);
    color: white;
    gap: 50px;
    flex-wrap: wrap;
 }

 .hero-text {
    max-width: 600px;
    animation: fadeInLeft 1s ease forwards;
 }

 .hero-text h1 {
    font-size: 2.5rem;
    margin-bottom: 20px;
    line-height: 1.3;
    color: black
 }

 .hero-text p {
    font-size: 1.2rem;
    margin-bottom: 30px;
    opacity: 0.9;
    color: black
 }

 .btn-login {
    display: inline-block;
    padding: 12px 30px;
    border: 2px solid rgb(9, 198, 236);
    border-radius: 30px;
    color: black;
    font-weight: bold;
    text-decoration: none;
    transition: all 0.3s ease;
    cursor: pointer;
    margin-left: 12px;
    
    
 }

  .btn-login:hover {
    background:black;
    color: #0d6efd;
    transform: translateY(-3px);
 }


 .hero-image img {
    width: 400px;
    height: 400px;
    object-fit: cover;
    border-radius: 20px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.3);
    animation: fadeInRight 1s ease forwards;
 }


  @keyframes fadeInLeft {
    0% { opacity: 0; transform: translateX(-50px);}
    100% { opacity: 1; transform: translateX(0);}
  }

  @keyframes fadeInRight {
    0% { opacity: 0; transform: translateX(50px);}
    100% { opacity: 1; transform: translateX(0);}
  }


 @media (max-width: 900px) {
    .hero {
        flex-direction: column;
        text-align: center;
        padding: 50px 20px;
    }

    .hero-image img {
        width: 300px;
        height: 300px;
        margin-top: 30px;
    }
   }

  </style>
    


@endsection

