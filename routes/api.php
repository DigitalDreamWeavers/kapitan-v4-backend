<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;


//Central Routes
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::get('/verify-token/{token}', [AuthController::class, 'verifyToken']);
Route::post('/reset-password/{token}', [AuthController::class, 'resetPassword']);

// Barangay Organization Routes
Route::prefix('barangay-org')->group(function () {
    Route::get('/', function () {
        return response()->json(['message' => 'Barangay Organization API']);
    });
    include base_path('routes/api/barangay-org/base.php');
});

Route::middleware(['auth:sanctum', 'tenant.activated'])
    ->prefix('{tenant}')
    ->group(function () {
        include base_path('routes/api/barangay-profiles.php');
        include base_path('routes/api/barangay-officials.php');
        include base_path('routes/api/residents.php');
        include base_path('routes/api/users.php');
        include base_path('routes/api/roles.php');
        include base_path('routes/api/permissions.php');
        include base_path('routes/api/folders.php');
        include base_path('routes/api/files.php');
        include base_path('routes/api/streets.php');
        include base_path('routes/api/puroks.php');
        include base_path('routes/api/provinces.php');
        include base_path('routes/api/cities.php');
        include base_path('routes/api/barangays.php');
        include base_path('routes/api/buildings.php');
        include base_path('routes/api/establishments.php');
        include base_path('routes/api/business-types.php');
        include base_path('routes/api/dashboard.php');
        include base_path('routes/api/barangay-cases.php');
        include base_path('routes/api/barangay-vawc-cases.php');
        include base_path('routes/api/barangay-blotters.php');
        include base_path('routes/api/barangay-case-settings.php');
        include base_path('routes/api/barangay-case-members.php');
        include base_path('routes/api/barangay-case-officers.php');
        include base_path('routes/api/documents.php');
        include base_path('routes/api/sms.php');
        include base_path('routes/api/barangay-templates.php');
        include base_path('routes/api/barangay-documents.php');
        include base_path('routes/api/my-barangay.php');
        include base_path('routes/api/my-account.php');
        include base_path('routes/api/barangay-attachments.php');
        include base_path('routes/api/barangay-identification-templates.php');
        include base_path('routes/api/barangay-identifications.php');
        include base_path('routes/api/barangay-document-requests.php');
        include base_path('routes/api/barangay-events.php');
        include base_path('routes/api/barangay-case-templates.php');
        include base_path('routes/api/barangay-case-documents.php');
        include base_path('routes/api/barangay-contents.php');
        include base_path('routes/api/barangay-positions.php');
        include base_path('routes/api/barangay-personnels.php');
        include base_path('routes/api/barangay-voter-files.php');
    });
