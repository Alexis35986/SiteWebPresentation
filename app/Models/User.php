<?php

namespace App\Models;

use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\Passwords\CanResetPassword;

class User extends Authenticatable implements CanResetPasswordContract
{
    use Notifiable, CanResetPassword;

    protected $table = 'users';
    protected $primaryKey = 'id';
    public $timestamps = false; // si tu n'utilises pas les colonnes created_at / updated_at

    protected $fillable = [
        'firstname',
        'name',
        'email',
        'tel',
        'password',
        'role',
         'two_factor_enabled' => 'boolean',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Les avis laissés par cet utilisateur
     */
    public function avis()
    {
        return $this->hasMany(Avis::class);
    }
}
