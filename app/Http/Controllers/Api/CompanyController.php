<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class CompanyController extends Controller
{
    public function userCompanies(Request $request)
    {
        $user = $request->user(); // Ambil user dari token sanctum
        
        // Ambil semua perusahaan beserta data pivot (role)
        $companies = $user->companies->map(function($company) {
            return [
                'id' => $company->id,
                'name' => $company->name,
                'role' => $company->pivot->role,
                // 'logo' => $company->logo, // Jika ada
            ];
        });

        return response()->json($companies);
    }
}