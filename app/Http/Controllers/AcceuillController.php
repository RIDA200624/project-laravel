<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class AcceuillController extends Controller
{
    public function index() {
     $settings=Setting::first();   
     return view('index',compact('settings'));   
    }
  
}





