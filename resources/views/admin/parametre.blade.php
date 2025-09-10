@section('title','Paramètres')
@extends('layout.admin')

@section('content')
<div style="max-width:700px; margin:50px auto;">
    <div style="border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.2); overflow:hidden;">
        <div style="background-color:#1e40af; color:white; padding:15px; font-size:20px; font-weight:bold; text-align:center;">
            ⚙️ Paramètres du site
        </div>
        <div style="background-color:white; padding:20px;">
            
            @if(session('success'))
                <div style="background-color:#d1fae5; color:#065f46; padding:10px; border-radius:5px; margin-bottom:15px; text-align:center;">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('update.parametre') }}" method="POST">
                @csrf
                <div style="margin-bottom:15px;">
                    <label for="site_name" style="display:block; font-weight:bold; margin-bottom:5px;">Nom du site</label>
                    <input type="text" name="site_name" id="site_name" value="{{ $settings->site_name ?? '' }}" 
                           style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;">
                </div>

                <div style="margin-bottom:15px;">
                    <label for="site_email" style="display:block; font-weight:bold; margin-bottom:5px;">Email de l'admin</label>
                    <input type="email" name="site_email" id="site_email" value="{{ $settings->site_email ?? '' }}" 
                           style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;">
                </div>

                <div style="margin-bottom:20px;">
                    <label for="admin_password" style="display:block; font-weight:bold; margin-bottom:5px;">Mot de passe</label>
                    <input type="password" name="admin_password" id="admin_password" placeholder="Laisser vide pour ne pas changer" 
                           style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;">
                </div>

                <button type="submit" 
                        style="width:100%; padding:12px; background-color:#1e40af; color:white; font-weight:bold; border:none; border-radius:5px; cursor:pointer;">
                    Enregistrer
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
