<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Kita load relasi companies agar datanya ikut terbawa
        $user = User::with(['companies' => function($q) {
            $q->where('is_active', true)->limit(1);
        }])->where('email', $request->email)->first();

        if (!$user || !\Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Kredensial salah'], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;
        
        // Ambil data perusahaan aktif (jika ada)
        $activeCompanyData = $user->companies->first();

        return response()->json([
            'token' => $token,
            'user' => [
                'name' => $user->name,
                'is_super_admin' => (bool)$user->is_super_admin,
                'email' => $user->email,
            ],
            'active_company' => $activeCompanyData ? [
                'id' => $activeCompanyData->id,
                'name' => $activeCompanyData->name,
                'user_role' => $activeCompanyData->pivot->role,
            ] : null 
        ]);
    }
}