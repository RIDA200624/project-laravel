<?php

namespace App\Http\Controllers;
use App\Models\Tache;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Contracts\Cache\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PhpParser\Builder\Function_;

use function PHPUnit\Framework\fileExists;

class TacheController extends Controller
{
    public function create() {
        $settings=Setting::first(); 
        return view('taches.create',compact('settings'));
    }
    public function store(Request $request) 
    {
       $request ->validate([
       'prenom'       => 'required|string|max:35',
       'sujet'        => 'required|string|max:150',
       'description'  => 'required|string',
       'date'         => 'required|date',
       'image'        => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
       ]);
       $NameImage=null;
       if($request->hasFile('image'))
        {
            $NameImage =$request->file('image')->store('private/images_taches','local');
        }
         
    
     $tache = Tache::create([
        'user_id'    =>auth()->id(),
        'prenom'     =>$request->prenom,
        'sujet'      =>$request->sujet,
        'description'=>$request->description,
        'date'       =>$request->date,
        'image'      =>$NameImage,
        
     ]);
        
     return redirect()->route('tache.index')->with('success','Tâche ajoutée avec succès !');
      
    }
    public function index()
    {
        $taches = Tache::where('user_id',auth()->id())->get();
        return view('taches.index',compact('taches'));
    }
    public function show($id) 
    {
        $tache = Tache::where('user_id',auth()->id())->findOrFail($id);
        return view('taches.show',compact('tache'));
    }

    public function showImage($id)
    {
        // On verifier la tache qui appartient a l'utilisateur connectée 
        $tache=Tache::where('user_id',auth()->id())->findOrFail($id);
        //Chemin compltet de l'image 
        $path=storage_path('app/private/'.$tache->image);
        // Verifier est ce la tache a bien une image 
        if (!file_exists($path)) {
            abort(404,'image non trouvée');
        }
        return response()->file($path);


    }
    
}
