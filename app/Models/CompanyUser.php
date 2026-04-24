<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class CompanyUser extends Pivot
{
    // Gunakan Pivot jika hanya sebagai penghubung, 
    // atau extends Model jika ingin memperlakukannya seperti tabel biasa.
    protected $table = 'company_user';

    protected $fillable = ['user_id', 'company_id', 'role', 'is_active'];
}