<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminDivision extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected $table = 'admin_division';

    public function divisi()
    {
        return $this->belongsTo(Dept::class,'dept','id');
    }
}
