<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Stgiaire;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
   public function login () {
    $settings=Setting::first();
    return view('login',compact('settings'));
   }
   public function authenticate(Request $request) {
     $request ->validate([
        'email' => 'required|email',
        'password'=>'required',
    ]) ;
     $user=User::where('email',$request->email)->first();
     if ($user && Hash::check($request->password,$user->password)) 
       {
         Auth::login($user);
         return redirect()->route('tache.create');
       }
      return back()->withErrors(['email' => 'Email ou mot de passe incorrect']);
     
   }
    
}
