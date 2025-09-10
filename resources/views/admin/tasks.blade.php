@extends('layout.admin')
@section('title',"Tache de $prenom")

@section('content')
<div style="padding: 20px; font-family: Arial, sans-serif; background-color: #f0f2f5; min-height: 100vh;">
    <h1 style="text-align: center; color: #222; margin-bottom: 30px;">Tâches de {{ $prenom }}</h1>

    @if($tasks->taches->isEmpty())
        <p style="text-align: center; color: #666; font-size: 18px; margin-top: 30px;">
            Cet utilisateur n'a pas encore de tâches.
        </p>
    @else
        <table style="width: 100%; margin: 0 auto; border-collapse: collapse; box-shadow: 0 4px 15px rgba(0,0,0,0.1); background-color: #fff; border-radius: 8px; overflow: hidden;">
            <thead>
                <tr style="background-color: #007BFF; color: #fff; text-align: left;">
                    <th style="padding: 12px 15px;">Sujet</th>
                    <th style="padding: 12px 15px;">Date</th>
                    <th style="padding: 12px 15px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tasks->taches as $task)
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 12px 15px; color: #333;">{{ $task->sujet }}</td>
                        <td style="padding: 12px 15px; color: #333;">{{ $task->date }}</td>
                        <td style="padding: 12px 15px; display: flex; gap: 10px;">
                            
                            <a href="{{ route('show.task',[$user->id,$task->id]) }}" 
                               style="padding: 6px 12px; background-color: #28a745; color: white; text-decoration: none; border-radius: 5px; font-size: 14px;">
                               Voir la tâche
                            </a>

                            
                            <form action="{{ route('admin.task.destroy',['user'=>$tasks->id,'task'=>$task->id]) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                    style="padding: 6px 12px; background-color: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 14px;">
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
