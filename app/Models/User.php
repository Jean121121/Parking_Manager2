<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Coche;

class User extends Authenticatable
{

    public function coches()
    {
        return $this->hasMany(Coche::class);
    }

    use HasFactory, Notifiable;


    protected $fillable = ['name', 'apellido', 'email', 'password'];



    protected $hidden = [
        'password',
        'remember_token',
    ];

    
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
