<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tache extends Model
{
    use HasFactory ;
    protected $fillable = [
        'user_id',
        'prenom',
        'sujet',
        'description', 
        'date',
        'image',
    ];
    public function user(){
        return $this->belongsTo(User::class);
    }


}
 