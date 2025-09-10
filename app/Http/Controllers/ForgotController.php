<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Password;
use PhpParser\Builder\Function_;
use PhpParser\Node\Stmt\Return_;

class ForgotController extends Controller
{
   public function forgot()
   {
    $settings=Setting::first();
     return view('auth.forgot',compact('settings'));
   }
   public function envoyerlienReset(Request $request)
   {
     $request ->validate([
        'email' => 'required|email'
      ]);
      $statu=Password::sendResetLink($request->only('email'));


      if($statu === Password::RESET_LINK_SENT ) {
        return back()->with('message','Lien envoyé avec succès dans votre email. ');
      }
      
      else {
             return back()->with('error','Email invalide' );
      }
      
      
     
       
    }
}
