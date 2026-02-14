<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Auth extends Model
{
    /** @use HasFactory<\Database\Factories\AuthFactory> */
    use HasFactory;
    protected $fillable = [
        'nom',
        'prenom',
        'ville',
        'age',
        'email',
        'telephone',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
