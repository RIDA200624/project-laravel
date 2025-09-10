<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function service(){
        $settings=Setting::first();
        return view('service',compact('settings'));
    } 
}
