<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\VisitController;
use App\Http\Controllers\Api\PrimaryMedicalInfoController;
use App\Http\Controllers\Api\ClinicalNoteController;
use App\Http\Controllers\Api\TestResultController;



/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Here is where you can register API routes for your application.
|--------------------------------------------------------------------------
*/

Route::post('/ping', function () {
    return response()->json(['pong' => true]);
});

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // Patients API
    Route::get('/patients', [PatientController::class, 'index']);
    Route::post('/patients', [PatientController::class, 'store']);
    Route::get('/patients/{id}', [PatientController::class, 'show']);
    Route::put('/patients/{id}', [PatientController::class, 'update']);
    Route::delete('/patients/{id}', [PatientController::class, 'destroy']);
    Route::get('/patients/{id}/visits', [VisitController::class, 'index']);
    Route::post('/visits', [VisitController::class, 'store']);
    // Primary Medical Info (Vitals)
    Route::get('/visits/{visitId}/primary-medical-info', [PrimaryMedicalInfoController::class, 'showByVisit']);
    Route::post('/visits/{visitId}/primary-medical-info', [PrimaryMedicalInfoController::class, 'store']);
    // Clinical Notes (Doctor SOAP)
    Route::get('/visits/{visitId}/clinical-notes', [ClinicalNoteController::class, 'indexByVisit']);
    Route::post('/visits/{visitId}/clinical-notes', [ClinicalNoteController::class, 'store']);
    // Test Results
    Route::get('/visits/{visitId}/tests', [TestResultController::class, 'indexByVisit']);
    Route::post('/visits/{visitId}/tests', [TestResultController::class, 'store']);

});
