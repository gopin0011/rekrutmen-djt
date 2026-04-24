<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CompanyController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->get('/user-companies', [CompanyController::class, 'userCompanies']);

// hanya boleh di buka oleh HR
Route::middleware(['auth:sanctum', 'company.role:admin_hr'])->group(function () {
    Route::get('/payroll', [PayrollController::class, 'index']);
});

/* memanggil api yang membutuhkan proteksi HR
fetch('/api/payroll', {
  headers: {
    'Authorization': `Bearer ${token}`,
    'X-Company-ID': activeCompany.id // ID dari response login tadi
  }
})
*/