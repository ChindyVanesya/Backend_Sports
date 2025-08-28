<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Model;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class User extends Authenticatable implements JWTSubject{
     use HasApiTokens;
    protected $table = "users";
    protected $primaryKey = "id";
    public $timestamps = true;
    public $fillable = ['name','email','no_telp','password'];
    protected $hidden = [
        'password', 'remember_token',
    ];
     use HasFactory, Notifiable;


       public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
    
}