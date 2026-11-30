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
    use HasApiTokens, HasFactory, Notifiable;

    // اسم الجدول
    protected $table = 'users';

    // المفتاح الأساسي
    protected $primaryKey = 'user_id';

    // الحقول المسموح تخزينها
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

    // أنواع البيانات
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // العلاقة مع العميل
    public function client(): HasOne
    {
        return $this->hasOne(Client::class, 'user_id', 'user_id');
    }
}