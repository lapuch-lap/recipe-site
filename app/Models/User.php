<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Массово заполняемые поля
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'is_admin',
        'is_blocked',
    ];

    /**
     * Скрытые поля (не отдаются в JSON)
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Приведение типов
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_blocked' => 'boolean',
        ];
    }

    /**
     * Рецепты пользователя
     */
    public function recipes()
    {
        return $this->hasMany(Recipe::class);
    }
}