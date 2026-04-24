<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckCompanyRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();
        // Ambil Company ID dari Header (dikirim oleh React)
        $companyId = $request->header('X-Company-ID');

        if (!$companyId) {
            return response()->json(['message' => 'Company context missing'], 403);
        }

        // Cek apakah user punya role yang sesuai di perusahaan tersebut
        $company = $user->companies()
            ->where('company_id', $companyId)
            ->whereIn('role', $roles)
            ->first();

        if (!$company) {
            return response()->json(['message' => 'Unauthorized. You are not an Admin/HR here.'], 403);
        }

        return $next($request);
    }
}