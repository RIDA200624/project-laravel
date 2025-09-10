<?php


use App\Http\Controllers\AcceuillController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TacheController;
use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\Route;
use App\http\Controllers\AboutController;
use App\Http\Controllers\AdminController;
use App\http\Controllers\ServiceController;
use App\http\Controllers\ForgotController;
use App\Http\Controllers\ReseteController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\RedirectMiddleware;

// page d'acceuil

Route::get('/',[AcceuillController::class ,'index'])->name('index')->middleware(RedirectMiddleware::class);
// PAGE D'INSCRIPTION
Route::get('/inscription',[InscriptionController::class,'show'])->name('inscription');
Route::post('/inscription',[InscriptionController::class,'store'])->name('inscription.store');


//PAGE LOGIN
Route::get('/login',[LoginController::class,'login'])->name('login');
Route::post('/login',[LoginController::class,'authenticate'])->name('login.authenticate');


// PAGE DES TACHES 
Route::middleware('auth')->group(function()
{
  Route::get('/taches/create',[TacheController::class,'create'])->name('tache.create');
  Route::post('/taches',[TacheController::class,'store'])->name('tache.store');
  Route::get('/taches',[TacheController::class, 'index'])->name('tache.index');
  Route::get('/taches/{id}',[TacheController::class, 'show'])->name('tache.show');
  Route::get('/tache-image/{id}',[TacheController::class, 'showImage'])->name('tache.image')->middleware('auth');
});

 // PAGE A ABOUT
 Route::get('/about',[AboutController::class,'about'])->name('about');
 // PAGE SERVICE 
 Route::get('/service',[ServiceController::class, 'service'])->name('service');
 //  PAGE FORGOT PASSWORD 
 Route::get('/forgot-password',[ForgotController::class, 'forgot'])->name('forgot');
 Route::post('/forgot-password',[ForgotController::class, 'envoyerlienReset'])->name('forgot.send');
 //PAGE DE RESET LE MOT DE PASSE
 Route::get('/reset-password/{token}',[ReseteController::class,'reset'])->name('password.reset');
 Route::post('/reset-password',[ReseteController::class, 'store'])->name('password.update');
 // LES ROUTES POUR LES PAGES ADMIN
 Route::middleware([AdminMiddleware::class])->group( function(){
   Route::get('/admin/dashboard',[AdminController::class, 'dashboard'])->name('admin.dashboard');
   Route::get('/admin/users',[AdminController::class, 'users'])->name('admin.users');
     // ROUTE QUI SUPPRIMER UN UTILISATEURS EXACTE
   Route::delete('/admin/users/{id}/tasks',[AdminController::class, 'destroyUser'])->name('admin.users.destroy');
    //PAGE QUI affiche les taches  d'un utilisateur 
   Route::get('/admin/users/{id}/tasks',[AdminController::class, 'showtasks'])->name('admin.users.show');
   // Route qui supprimer une tache specifique d'un utilisateur 
   Route::delete('/admin/{user}/tasks/{task}',[AdminController::class, 'destroyTask'])->name('admin.task.destroy');
   // ROUTE POUR AFFICHE LES DETAILLES DE CHAQUE TACHE 
   Route::get('/admin/users/{user}/tasks/{task}',[AdminController::class, 'showonlytask'])->name('show.task');
   // ROUTE POUR AFFICHER L'IMAGE 
   Route::get('/tache/image/{task}',[AdminController::class, 'showImage'])->name('show.image');
   // Route pour afficher la page des parametres 
   Route::get('/admin/paramètres',[AdminController::class, 'parametres'])->name('show.parametre');
   // ROUTE POUR AFFICHER LE FORMULAIRE D'ADMIN
   Route::get('/admin/login',[AdminController::class, 'loginform'])->name('admin.login');
   // ROUTE POUR ASSURE LES DONNEE D'ADMIN DANS LA PAGE LOGIN ADMIN 
   Route::post('/admin/login',[AdminController::class, 'store'])->name('login.send');
   // ROUTE POUR AFFICHER DES DERNIERS TASKS 
   Route::get('/admin/last_tasks',[AdminController::class, 'lasttasks'])->name('admin.last.tasks');
   // Route pour deconnexion de l'admin
   Route::post('/admin/logout',[AdminController::class, 'logout'])->name('admin.logout');
   // AFFICHGE DE LA PAGE PARAMETRES 
   Route::get('/admin/parametres', [AdminController::class, 'parametres'])->name('show.parametre');
    // Mise à jour des paramètres
   Route::post('/admin/parametres', [AdminController::class, 'updateParametres'])->name('update.parametre');

   
});



