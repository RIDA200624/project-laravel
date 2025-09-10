@extends('layouts.app')
@section('title','Détails de la Tâche – Gestion des Stagiaires')
@section('content')
     <div style="max-width: 800px ;margin:30px auto  ;background:white;padding:20px;box-shadow:0 4px 8px rgba(0,0,0,0.1);font-family:Arial ,sans serif;border-radius:20px" >
         <h2 style="margin-bottom:20px ; color:#333" > Sujet : {{ $tache->sujet }}</h2>
         @if ($tache->image)
             <div style="text-align: center;margin-bottom:20px">
                <img src="{{ route('tache.image',$tache->id ) }}" alt="Image de la tache"  style="max-width: 90% ; border-radius:10px;">

             </div>          
         @endif
         <p> <strong> Description: </strong> </p>
         <p style="margin-bottom: 20px ; color:#555">{{ $tache->description }}</p> 
         <p> <strong> Prenom: </strong> {{ $tache->prenom }}</p>
         <p> <strong> Date : </strong> {{ $tache->date }}</p>
            <div style="margin-top:20px; text-align:right;">
               <a href="{{ route('tache.index') }}" 
                 style="padding:8px 15px; background-color:#4facfe; color:white; text-decoration:none; 
                      border-radius:5px; transition:background 0.3s;"
                  onmouseover="this.style.backgroundColor='#00b0ff'"
                  onmouseout="this.style.backgroundColor='#4facfe'">
                  Retour
                </a>
           </div>
        </div>
@endsection

























