<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'last_name',
        'email',
        'password',
        'role'
    ];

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

    // Laravel actualizará automáticamente created_at y updated_at
    public $timestamps = true;

    // JWT
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    // get the custom claims
    public function getJWTCustomClaims()
    {
        $role = $this->roles()->first();
        return [
            'role' => $role ? $role->name : 'user',  // Si tiene rol, lo agrega, si no, asigna 'user' por defecto
        ];
    }

    // role relationship
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_user')->withTimestamps();
    }

    // if has a role
    public function hasRole(string $roleName): bool
    {
        return $this->roles()->where('name', $roleName)->exists();
    }

    // to assing a role
    public function assignRole($role): void
    {
        $this->roles()->attach($role);
    }

    // to remove a role
    public function removeRole($role): void
    {
        $this->roles()->detach($role);
    }
}
