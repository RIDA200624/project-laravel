<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class InscriptionController extends Controller
{
   public function show() {
    $settings=Setting::first();
     return view('inscription',compact('settings'));
   }
   public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:100|unique:users,email',
            'password' =>'required|confirmed|min:8'
        ]);
        User::create([
          'email' =>$request->email,
          'password'=>Hash::make($request->password),
        ]);
        return redirect()->route('login');
   
    }
}
