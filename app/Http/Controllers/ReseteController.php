<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use DB;
use Hash;
use Illuminate\Http\Request;
use PhpParser\Builder\Function_;

class ReseteController extends Controller
{
     
    public function reset($token, Request $request)
    {
        return view('auth.resete',[
            'token'=>$token,
            'email'=>$request->email ,
        ]);
    }


    public function store(Request $request)
    {
        $request ->validate([
            'email' =>'required|exists:users,email',
            'password' => 'required|confirmed|string|min:8',
            'token'=>'required|string',
        ]);
        $user=User::where('email',$request->email)->first();
        $reset = DB::table('password_reset_tokens')->where([
            ['email',$request->email],
        ])->first();

           if(!$reset||!Hash::check($request->token,$reset->token))
             {
              return back()->withErrors(['email'=>'Lien invalide ou expiré']);
             }

        $user->password = Hash::make($request->password);
        $user->save();
        DB::table('password_reset_tokens')->where('email',$request->email)->delete();
        return redirect()->route('login');
    }
}
