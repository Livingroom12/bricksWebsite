<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Crypt;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'phone', 'vehicle_no', 'password', 'role'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime'];
    }

    public function getPlainPasswordAttribute(): string
    {
        try {
            return Crypt::decryptString($this->password);
        } catch (\Throwable $e) {
            return ''; // junu bcrypt vadu password hoy to decrypt nahi thay
        }
    }

    public function chalans()
    {
        return $this->hasMany(Chalan::class);
    }
}
