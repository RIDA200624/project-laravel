@section('title','Réinitialisation du mot de passe - Gestion Stagiaire')
<form action="{{ route('password.update') }}" method="POST" 
      style="width: 700px; margin: 50px auto; padding: 40px; 
             background: #ffffff; border-radius: 15px; 
             box-shadow: 0 8px 20px rgba(0,0,0,0.15); 
             font-family: Arial, sans-serif; color: #333; text-align: center;">

    @csrf

    <h1 style="margin-bottom: 30px; font-size: 28px; color: #333;">Réinitialisation du mot de passe</h1>

    
    <input type="hidden" name="token" value="{{ $token }}">
    <input type="hidden" name="email" value="{{ $email }}">
   

    <div style="display: flex; flex-direction: column; align-items: flex-start; margin-bottom: 25px; width: 100%;">
        <label for="password" style="margin-bottom: 5px; font-weight: bold;">Nouveau mot de passe :</label>
        <input type="password" name="password" placeholder="Saisir votre mot de passe" required
               style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #000; font-size: 16px;">
    </div>

    <div style="display: flex; flex-direction: column; align-items: flex-start; margin-bottom: 30px; width: 100%;">
        <label for="password-confirmation" style="margin-bottom: 5px; font-weight: bold;">Confirmer le mot de passe :</label>
        <input type="password" name="password_confirmation" placeholder="Confirmer votre mot de passe" required
               style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #000; font-size: 16px;">
    </div>

    <button type="submit" 
            style="width: 50%; padding: 12px; background-color: #4CAF50; 
                   color: white; font-size: 16px; font-weight: bold; 
                   border: none; border-radius: 10px; cursor: pointer; 
                   transition: background 0.3s;"
            onmouseover="this.style.backgroundColor='#45a049';"
            onmouseout="this.style.backgroundColor='#4CAF50';">
        Réinitialiser
    </button>

</form>
