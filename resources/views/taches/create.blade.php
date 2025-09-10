@extends('layouts.app')
@section('title','Créer une Tâche – Mon Espace Stagiaire')
@section('content')
<section style="max-width:850px; margin:40px auto; display:flex; border-radius:15px; overflow:hidden; box-shadow:0 8px 20px rgba(0,0,0,0.15); font-family:'Poppins', sans-serif;">

   
    <div style="flex:1 1 55%; background:#ffffff; padding:30px 25px;">
        <h3 style="font-size:24px; color:#1a1a2e; text-align:center; margin-bottom:25px;">Ajouter une Nouvelle Tâche</h3>

        @if(session('success'))
            <p style="text-align:center; color:#4CAF50; font-weight:600; margin-bottom:20px;">{{ session('success') }}</p>
        @endif

        <form action="{{ route('tache.store') }}" method="POST" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:18px;">
            @csrf

            @php $fields = ['prenom'=>'Prénom','sujet'=>'Sujet','description'=>'Description','date'=>'Date']; @endphp
            @foreach($fields as $name => $label)
                <div>
                    <label style="font-weight:600; color:#333;">{{ $label }} :</label><br>
                    <input type="{{ $name === 'date' ? 'date' : 'text' }}" 
                           name="{{ $name }}" 
                           value="{{ old($name) }}" 
                           style="width:100%; padding:12px; font-size:15px; border:1px solid #ccc; border-radius:8px; transition:0.3s;" 
                           onfocus="this.style.borderColor='#ff7f50'" 
                           onblur="this.style.borderColor='#ccc'">
                    @error($name)
                        <span style="color:red; font-size:13px;">{{ $message }}</span>
                    @enderror
                </div>
            @endforeach

            <div>
                <label style="font-weight:600; color:#333;">Image :</label><br>
                <input type="file" name="image" style="width:100%; padding:10px; font-size:15px; border:1px solid #ccc; border-radius:8px;">
                @error('image')
                    <span style="color:red; font-size:13px;">{{ $message }}</span>
                @enderror
            </div>

            <div style="display:flex; justify-content:center; gap:15px; margin-top:15px;">
                <button type="submit" style="padding:12px 35px; background:#ff7f50; font-size:15px; font-weight:600; color:white; border:none; border-radius:10px; cursor:pointer; box-shadow:0 4px 12px rgba(0,0,0,0.15); transition:0.3s;"
                        onmouseover="this.style.background='#ff6333'" 
                        onmouseout="this.style.background='#ff7f50'">
                    Valider
                </button>

                <a href="{{ route('tache.index') }}" style="padding:12px 35px; background:#1e90ff; font-size:15px; font-weight:600; color:white; border-radius:10px; text-decoration:none; box-shadow:0 4px 12px rgba(0,0,0,0.15); transition:0.3s;" 
                   onmouseover="this.style.background='#1c86ee'" 
                   onmouseout="this.style.background='#1e90ff'">
                    Voir
                </a>
            </div>
        </form>
    </div>

   
    <div style="flex:1 1 45%; background: linear-gradient(135deg, #f6d365, #fda085); padding:30px; display:flex; flex-direction:column; justify-content:center; color:white;">
        <h2 style="font-size:26px; margin-bottom:15px;">Votre Gestionnaire de Tâches</h2>
        <p style="font-size:16px; line-height:1.6;">
            Suivez vos projets et tâches importantes dans un seul endroit.  
            Ajoutez de nouvelles tâches, visualisez-les et restez organisé chaque jour.
        </p>
    </div>

</section>

<style>
    body {
        background: #f0f0f0;
        margin:0;
        padding:0;
    }

    @media (max-width:768px) {
        section {
            flex-direction:column;
        }
        section > div {
            flex:1 1 100%;
        }
    }
</style>


@endsection