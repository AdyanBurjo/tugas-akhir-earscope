<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\ConsultationRequestController;

Route::get('/test', function(){
    return response()->json([
        'message' => 'API is working'
    ]);
});
Route::get('/doctors', [DoctorController::class, 'index']);
Route::post('/consultations', [ConsultationRequestController::class, 'store']);
Route::get('/doctor/consultations', [DoctorController::class, 'index']);
Route::post('/consultations/{id}/schedule', [ConsultationRequestController::class, 'setSchedule']);
Route::post('/consultations/{id}/diagnosis', [ConsultationRequestController::class, 'storeDiagnosis']);
Route::post('/login', function (Request $request) {
    if (!Auth::attempt($request->only('email', 'password'))) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    return response()->json([
        'message' => 'Login berhasil',
        'user' => Auth::user()
    ]);
});