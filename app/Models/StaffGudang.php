<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffGudang extends Model
{
    use HasFactory;
    
    protected $guarded = [];

    protected $table = 'employees_gudang';
}
