<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Admin Panel')</title>
</head>
<body style="margin:0; font-family:Arial, sans-serif; background-color:#f3f4f6;">


    <div style="width:100%; height:60px; background-color:#1f2937; display:flex; align-items:center; justify-content:space-between; padding:0 20px; color:white; box-shadow:0 2px 5px rgba(0,0,0,0.2);">
        
        <div style="display:flex; align-items:center; gap:10px;">
            <img src="{{ asset('images/image.png') }}" alt="Logo" style="height:40px;">
            <span style="font-size:20px; font-weight:bold;"> {{ $settings->site_name ?? config('app.name') }}</span>
        </div>

       
        <form action="{{ route('admin.logout') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit" style="background:none; border:none; color:white; font-weight:bold; cursor:pointer; margin-right:26px;">Déconnexion</button>
        </form>
    </div>

    
    <div style="display:flex; min-height:80vh;">

       
        <div style="width:250px; background-color:#111827; color:white; display:flex; flex-direction:column; padding-top:20px;">
            <a href="{{ route('admin.dashboard') }}" style="padding:15px 20px; color:white; text-decoration:none; font-weight:bold;">Dashboard</a>
            <a href="{{ route('admin.users') }}" style="padding:15px 20px; color:white; text-decoration:none;">Gérer utilisateurs</a>
            <a href="{{ route('admin.last.tasks') }}" style="padding:15px 20px; color:white; text-decoration:none;">Dernière tâche </a>
            <a href="{{ route('show.parametre') }}" style="padding:15px 20px; color:white; text-decoration:none;">Paramètres</a>
        </div>

        <div style="flex:1; padding:20px;">
            @yield('content')
        </div>

    </div>

   
    <div style="width:100%; height:60px; background-color:#1f2937; display:flex; align-items:center; justify-content:center; color:white; box-shadow:0 -2px 5px rgba(0,0,0,0.2);">
        &copy; 2025  {{ $settings->site_name ?? config('app.name') }} - Tous droits réservés
    </div>

</body>
</html>
