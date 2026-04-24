<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'logo', 'address', 'email'];

    // Relasi: Perusahaan punya banyak User
    public function users()
    {
        return $this->belongsToMany(User::class)
                    ->withPivot('role', 'is_active')
                    ->withTimestamps();
    }
}