<?php

use Illuminate\Support\Facades\Route;
use Modules\AttendanceManagement\Http\Controllers\AttendanceManagementController;

/*
 *--------------------------------------------------------------------------
 * API Routes
 *--------------------------------------------------------------------------
 *
 * Here is where you can register API routes for your application. These
 * routes are loaded by the RouteServiceProvider within a group which
 * is assigned the "api" middleware group. Enjoy building your API!
 *
*/

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('attendancemanagement', AttendanceManagementController::class)->names([
        'index' => 'api.attendancemanagement.index',
        'store' => 'api.attendancemanagement.store',
        'show' => 'api.attendancemanagement.show',
        'update' => 'api.attendancemanagement.update',
        'destroy' => 'api.attendancemanagement.destroy',
    ]);

    // 獲取課程學生列表
    Route::get('attendancemanagement/course-students', [AttendanceManagementController::class, 'getCourseStudents'])
        ->name('api.attendancemanagement.course-students');
});
