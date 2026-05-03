<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'user';
    protected $primaryKey = 'id_user';
    public $incrementing = true;
    protected $keyType = 'int';
    
    protected $fillable = [
        'nama_user',
        'email',
        'no_telepon',
        'password',
        'role',
        'foto',
    ];
    
    protected $hidden = [
        'password',
        'remember_token',
    ];
    
    public function getAuthIdentifierName()
    {
        return 'id_user';
    }
    
    public function getAuthIdentifier()
    {
        return $this->id_user;
    }
}