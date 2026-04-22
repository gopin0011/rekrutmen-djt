<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class OvertimeWhatsapp extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected $table = 'overtimes_whatsapp';

}
