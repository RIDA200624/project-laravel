@extends('layout.admin')

@section('content')
<section style="max-width: 800px; margin: 50px auto; padding: 40px; background: #fff; border-radius: 15px; box-shadow: 0 8px 25px rgba(0,0,0,0.15); font-family: Arial, sans-serif;">

   
    <h2 style="text-align: center; font-size: 28px; font-weight: bold; color: #1a237e; margin-bottom: 30px;">
        Détails de la Tâche
    </h2>

    <div style="display: flex; flex-direction: column; gap: 25px;">

        
        @if($task->image)
            <div style="text-align: center;">
                <img src="{{ route('show.image',$task->id) }}" 
                     alt="{{ $task->image }}"
                     style="max-width: 90%; height: auto; max-height: 400px; border-radius: 12px; box-shadow: 0 6px 20px rgba(0,0,0,0.2); object-fit: contain;">
            </div>
        @endif

        
        <div>
            <h3 style="font-size: 20px; font-weight: 600; color: #0e7abf; margin-bottom: 8px;">Sujet :</h3>
            <p style="font-size: 18px; color: #333; margin: 0;">{{ $task->sujet }}</p>
        </div>

       
        <div>
            <h3 style="font-size: 20px; font-weight: 600; color: #0e7abf; margin-bottom: 8px;">Description :</h3>
            <p style="font-size: 17px; color: #555; line-height: 1.6; margin: 0;">
                {{ $task->description }}
            </p>
        </div>

       
        <div>
            <h3 style="font-size: 20px; font-weight: 600; color: #0e7abf; margin-bottom: 8px;">Date :</h3>
            <p style="font-size: 18px; color: #333; margin: 0;">
                {{ \Carbon\Carbon::parse($task->date)->format('d M Y') }}
            </p>
        </div>
    </div>

  
    <div style="text-align: center; margin-top: 40px;">
        <a href="{{ route('admin.users.show',$user->id) }}" 
           style="display: inline-block; padding: 12px 30px; background: #4CAF50; color: white; font-weight: bold; border-radius: 8px; text-decoration: none; box-shadow: 0 5px 15px rgba(0,0,0,0.2); transition: background 0.3s;"
           onmouseover="this.style.background='#43a047'" 
           onmouseout="this.style.background='#4CAF50'">
            Retour
        </a>
    </div>
</section>
@endsection
