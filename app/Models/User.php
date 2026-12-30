<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name', 'whatsapp', 'email', 'password', 'role',
        'actif', 'bloque', 'activated_at',
        'activation_token_hash', 'activation_expires_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'actif'               => 'boolean',
            'bloque'              => 'boolean',
            'activated_at'        => 'datetime',
            'activation_expires_at' => 'datetime',
        ];
    }

    public function membre()
    {
        return $this->hasOne(Membre::class);
    }

    public function roleLabel(): string
    {
        return \Illuminate\Support\Facades\DB::table('iam_roles')
            ->where('slug', $this->role)
            ->value('nom') ?? ucfirst($this->role ?? '');
    }
}
