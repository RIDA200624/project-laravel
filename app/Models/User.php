<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Les champs remplissables.
     */
    protected $table='users';
    protected $fillable = [
        'email',
        'password',
    ];
    public function taches() {
        return $this->hasMany(Tache::class);
    }

    /**
     * Les champs cachés.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Les casts pour les champs spéciaux.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}
