<?php

use Illuminate\Support\Facades\Route;
use Modules\CourseManagement\Http\Controllers\CourseController;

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

Route::middleware(['auth:api'])->prefix('v1')->group(function () {
    // 課程管理 API 路由
    Route::prefix('courses')->name('api.courses.')->group(function () {
        // 基本 CRUD API
        Route::get('/', [CourseController::class, 'apiIndex'])->name('index');
        Route::post('/', [CourseController::class, 'apiStore'])->name('store');
        Route::get('/{course}', [CourseController::class, 'apiShow'])->name('show');
        Route::put('/{course}', [CourseController::class, 'apiUpdate'])->name('update');
        Route::delete('/{course}', [CourseController::class, 'apiDestroy'])->name('destroy');
        
        // 排課 API
        Route::post('/{course}/schedule', [CourseController::class, 'apiSchedule'])->name('schedule');
        Route::put('/{course}/schedule', [CourseController::class, 'apiUpdateSchedule'])->name('schedule.update');
        
        // 報名 API
        Route::get('/{course}/enrollments', [CourseController::class, 'apiEnrollments'])->name('enrollments');
        Route::post('/{course}/enroll', [CourseController::class, 'apiEnroll'])->name('enroll');
        Route::delete('/{course}/enroll', [CourseController::class, 'apiCancelEnrollment'])->name('enroll.cancel');
        
        // 查詢 API
        Route::get('/teacher/{teacherId}', [CourseController::class, 'apiTeacherCourses'])->name('teacher.courses');
        Route::get('/campus/{campusId}', [CourseController::class, 'apiCampusCourses'])->name('campus.courses');
        Route::get('/level/{level}', [CourseController::class, 'apiCoursesByLevel'])->name('level.courses');
        Route::get('/status/{status}', [CourseController::class, 'apiCoursesByStatus'])->name('status.courses');
        
        // 課程狀態管理 API
        Route::patch('/{course}/status', [CourseController::class, 'apiUpdateStatus'])->name('status.update');
        
        // 課程統計 API
        Route::get('/{course}/statistics', [CourseController::class, 'apiStatistics'])->name('statistics');
    });
});
