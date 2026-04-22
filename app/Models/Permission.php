<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Permission extends Model
{
    use HasFactory;

    protected $table = 'permission';

    // protected $casts = [
    //     'from' => 'datetime:d-m-Y', // Format d-m-Y
    // ];

    public function staff()
    {
        return $this->belongsTo(Staff::class,'id_employee','id');
    }

    public function getFromAttribute()
    {
        return Carbon::parse($this->attributes['from'])->locale('id')->settings(['formatFunction' => 'translatedFormat'])->format('l. d-m-Y');
    }

    public function getToAttribute()
    {
        return Carbon::parse($this->attributes['to'])->locale('id')->settings(['formatFunction' => 'translatedFormat'])->format('l. d-m-Y');
    }

    public function getTimeFromAttribute()
    {
        return Carbon::parse($this->attributes['time_from'])->locale('id')->settings(['formatFunction' => 'translatedFormat'])->format('H:i');
    }

    public function getTimeToAttribute()
    {
        return Carbon::parse($this->attributes['time_to'])->locale('id')->settings(['formatFunction' => 'translatedFormat'])->format('H:i');
    }

    public function getDateEnterAttribute()
    {
        return Carbon::parse($this->attributes['date_enter'])->locale('id')->settings(['formatFunction' => 'translatedFormat'])->format('l. d-m-Y');
    }

    public function bisnis()
    {
        return $this->belongsTo(Corp::class, 'corp', 'id');
    }

    public function div()
    {
        return $this->belongsTo(Dept::class, 'dept', 'id');
    }

    public function permissionType()
    {
        return $this->belongsTo(PermissionType::class, 'id_permission_type', 'id');
    }
}
