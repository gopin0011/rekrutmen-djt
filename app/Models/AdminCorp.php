<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminCorp extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected $table = 'admin_corp';

    public function unit()
    {
        return $this->belongsTo(Corp::class,'corp','id');
    }

    public function adminDept()
    {
        return $this->hasMany(AdminDivision::class,'admin_corp_id')->with('divisi');
    }
}
