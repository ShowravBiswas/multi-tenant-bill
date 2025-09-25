<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = ['name', 'email', 'password', 'role', 'owner_id'];

    public function building()
    {
        // for house_owner only
        return $this->hasOne(Building::class, 'owner_id');
    }

    public function isSuperAdmin()
    {
        return $this->role === 'super_admin';
    }
    public function isOwner()
    {
        return $this->role === 'house_owner';
    }
    public function isTenant()
    {
        return $this->role === 'tenant';
    }
}
