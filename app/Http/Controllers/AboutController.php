<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function about(){
    $settings=Setting::first();    
    return view('about',compact('settings'));
    }
}
