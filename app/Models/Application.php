<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Application extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function profile()
    {
        return $this->hasOne(ApplicantProfile::class, 'user_id', 'user_id')->with('user');
    }

    public function document()
    {
        return $this->hasOne(ApplicantDocument::class, 'user_id', 'user_id');
    }

    public function vacancy()
    {
        return $this->belongsTo(Vacancy::class, 'posisi', 'id')->with('vacanciesAdditionalUpload');
    }

    public function reschedule()
    {
        return $this->hasOne(ApplicantReschedule::class, 'applications_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function staff()
    {
        return $this->user()->with('staff');
    }

    public function getHasilprintAttribute()
    {
        switch ($this->attributes["hasil"]) {
            case '0': $hasil = "Tidak Diterima"; break;
            case '1': $hasil = "Diterima"; break;
            case '2': $hasil = "Hold"; break;
            case '3': $hasil = "Dipertimbangkan"; break;
            default: $hasil = $this->attributes["hasil"]; break;
        }
        
        
        $joindate = $this->attributes["jadwalgabung"] ? Carbon::parse($this->attributes["jadwalgabung"])->locale('id')->settings(['formatFunction' => 'translatedFormat'])->format('l, j F Y') : null;
        
        if ($hasil == "Diterima" && ($this->attributes["jadwalgabung"] == NULL || $this->attributes["jadwalgabung"] == "")) {
            $joindate = $this->staff->staff->joindate ?? null;
            
            if ($joindate)
                $joindate = Carbon::parse($joindate)->locale('id')->settings(['formatFunction' => 'translatedFormat'])->format('l, j F Y');
        }
        return ['hasil' => $hasil, 'joindate' => $joindate ?? ''];
    }
}
