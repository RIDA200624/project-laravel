@extends('layouts.app')
@section('title','Tableau de Mes Tâches – Gestion des Stagiaires')
@section('content')
@forelse($taches as $tache)
<div style="display:flex; justify-content:space-between; align-items:center; 
            border:1px solid #ddd; border-radius:8px; padding:15px; margin:10px 0; 
            font-family:Arial; background:white; color:white;">
    
    
    <div style="flex:2; font-weight:bold;color:black">
        {{ $tache->sujet }}
    </div>
    
    
    <div style="flex:1; text-align:center; font-weight:bold;color:black ;margin-right:190px">
        {{ $tache->date }}
    </div>
    
    
    <div style="flex:1; display:flex; justify-content:flex-end; gap:10px;">
        
        <form action="{{ route('tache.show',$tache->id) }}" method="get" style="margin:0;">
            <button type="submit" style="background:#20d247; color:white; border:none; padding:6px 12px; border-radius:5px; cursor:pointer;">
                Voir la tâche
            </button>
        </form>
        
        
        <form action="{{ route('tache.create') }}" method="get" style="margin:0;">
            <button type="submit" style="background:#095adc; color:white; border:none; padding:6px 12px; border-radius:5px; cursor:pointer;">
                Retour
            </button>
        </form>
    </div>

</div>


</div>



    
  @empty
  <div style="margin-top: 15%;">
              <h2 style="text-align: center  ; margin:40px 40% ; color:rgb(236, 59, 59)"> Aucune tâche trouvée !. </h2>
        <form action="{{route('tache.create') }}" method="GET">
            <button style="background:#20d247; color:white;height:45px; border:none; padding:8px 12px; border-radius:20px; cursor:pointer;margin-left: 45%;width:120px;">Retour</button>
        
        </form>
  </div>
@endforelse
@endsection

