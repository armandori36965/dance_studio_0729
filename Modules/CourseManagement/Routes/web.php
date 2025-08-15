<?php

use Illuminate\Support\Facades\Route;
use Modules\CourseManagement\Http\Controllers\CourseController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware(['auth'])->group(function () {
    // 課程管理路由
    Route::prefix('courses')->name('courses.')->group(function () {
        // 基本 CRUD 路由
        Route::get('/', [CourseController::class, 'index'])->name('index');
        Route::get('/create', [CourseController::class, 'create'])->name('create');
        Route::post('/', [CourseController::class, 'store'])->name('store');
        Route::get('/{course}', [CourseController::class, 'show'])->name('show');
        Route::get('/{course}/edit', [CourseController::class, 'edit'])->name('edit');
        Route::put('/{course}', [CourseController::class, 'update'])->name('update');
        Route::delete('/{course}', [CourseController::class, 'destroy'])->name('destroy');
        
        // 排課相關路由
        Route::get('/{course}/schedule', [CourseController::class, 'scheduleForm'])->name('schedule.form');
        Route::post('/{course}/schedule', [CourseController::class, 'schedule'])->name('schedule.store');
        Route::put('/{course}/schedule', [CourseController::class, 'updateSchedule'])->name('schedule.update');
        
        // 報名相關路由
        Route::get('/{course}/enrollments', [CourseController::class, 'enrollments'])->name('enrollments.index');
        Route::post('/{course}/enroll', [CourseController::class, 'enroll'])->name('enroll');
        Route::delete('/{course}/enroll', [CourseController::class, 'cancelEnrollment'])->name('enroll.cancel');
        
        // 課程狀態管理
        Route::patch('/{course}/status', [CourseController::class, 'updateStatus'])->name('status.update');
        
        // 教師課程查詢
        Route::get('/teacher/{teacherId}', [CourseController::class, 'teacherCourses'])->name('teacher.index');
        
        // 校區課程查詢
        Route::get('/campus/{campusId}', [CourseController::class, 'campusCourses'])->name('campus.index');
    });
});
