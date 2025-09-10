<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Setting as ModelsSetting;
use App\Models\Tache;
use App\Models\User;
use Auth;
use Hash;
use Illuminate\Http\Request;

use function Laravel\Prompts\select;

class AdminController extends Controller
{
    public function loginform()
    {
        $settings=Setting::first();
        return view('admin.forme',compact('settings'));
    }
    public function dashboard()
    {
        $admin=Auth::user();
        $nombreuser=User::count();
        $nombretask=Tache::count();
        $usersAvecTache=User::has('taches')->count();
        $settings=Setting::first();
        return view('admin.dashboard',compact('nombreuser','nombretask','usersAvecTache','admin','settings'));
    }
    public function store(Request $request) 
    {
        $request->validate([
            'prenom' =>'required|string|max:20',
            'email'  =>'required|email',
            'password'=>'required|string|min:8',
        ]);
           if (Auth::attempt(['email'=> $request->email,
            'password'=>$request->password,
            'role'=>'admin'
            ]))
            {
                $request->session()->regenerate();
                return redirect()->route('admin.dashboard');
            }
         return back()->with(
            'error','Email ou mote de passe incorrect .');
    }


    public function parametres()
    {
        $settings = Setting::first(); 
        return view('admin.parametre', compact('settings'));
    }

    
    public function updateParametres(Request $request)
    {
        $request->validate([
            'site_name' => 'nullable|string|max:50',
            'site_email' => 'nullable|email',
            'admin_password' => 'nullable|string|min:8',
        ]);

        
        $settings = Setting::first();
        if (!$settings) {
            $settings = new Setting();
        }

       
        if ($request->filled('site_name')) {
            $settings->site_name = $request->site_name;
        }
        if ($request->filled('site_email')) {
            $settings->site_email = $request->site_email;
        }

        $settings->save();

       
        if ($request->filled('admin_password')) {
            $admin = Auth::user();
            $admin->password =Hash::make($request->admin_password);
            $admin->save();
        }

        return redirect()->back()->with('success', 'Paramètres mis à jour avec succès.');
    }
    




    public function users()
    {
        $settings=Setting::first();
        $users=Tache:: select('prenom','user_id')->distinct()->get();
        return view('admin.users',compact('users','settings'));
    }
    public function showtasks($id) 
    {
        $user=User::with('taches')->findOrFail($id);
        $tasks=User::with('taches')->findOrFail($id);
        $prenom=$tasks->taches->isNotEmpty() ? $tasks->taches->first()->prenom:'Utilisateur';
        return view('admin.tasks', compact('tasks','prenom','user'));  

    }
    public function destroyUser(User $user)
    {
       $user->taches()->delete();
       $user->delete();
       return redirect()->route('admin.users');

    }
    public function destroyTask(User $user , Tache $task) 
    {
        if($task->user_id !== $user->id)
            {
                return redirect()->back()->with('error',' Tache  non associé a cet utilisateur. ');
            }
        $task->delete();  
        return redirect()->route('admin.users.show',$user->id);  
      
     
      
    }
    public function showonlytask($userId, $taskId)
    {
       $user=User::findOrFail($userId);
       $task=Tache::where('user_id' ,$userId)
       ->where('id',$taskId)
       ->firstOrFail();
       $settings=Setting::first();
       return view('admin.task',compact('task','user','settings'));
    }
    public function showImage($taskId)
    {
        $task = Tache::findOrFail($taskId);
        $path=storage_path('app/private/' .$task->image);
        if(!file_exists($path))
            {
                abort(404);

            }
        return response()->file($path, ['Content-Disposition' => 'inline']); 
    }
    public function lasttasks()
    {
        $settings=Setting::first();
        $tasks = Tache::latest()->take(10)->first();
        return view('admin.lasttasks', compact('tasks','settings'));
    }
    public  function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('admin.login');
    }
    
 }