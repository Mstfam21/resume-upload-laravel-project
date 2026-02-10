<?php

use App\Http\Controllers\CompileTranslationRecord\CompileTranslationRecordController;
use App\Http\Controllers\EducationRecord\EducationRecordController;
use App\Http\Controllers\Resume\ResumeController;
use App\Http\Controllers\StudyRecord\StudyRecordController;
use App\Http\Controllers\TeachingRecord\TeachingRecordController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::apiResource('resumes', ResumeController::class);
Route::apiResource('education-records', EducationRecordController::class);
Route::apiResource('teaching-records', TeachingRecordController::class);
Route::apiResource('study-records', StudyRecordController::class);
Route::apiResource('compile-translation-records', CompileTranslationRecordController::class);