<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable , HasApiTokens;

    
    protected $table = 'users';
    protected $primaryKey = 'user_id';


    
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
    ];

    
    // الحقول المخفية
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
    


    public function client(): HasOne
    {
        return $this->hasOne(Client::class, 'user_id', 'user_id');
    }
}