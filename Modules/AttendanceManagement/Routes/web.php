<?php

use Illuminate\Support\Facades\Route;
use Modules\AttendanceManagement\Http\Controllers\AttendanceManagementController;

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

Route::group([], function () {
    Route::resource('attendancemanagement', AttendanceManagementController::class)->names([
        'index' => 'attendancemanagement.index',
        'create' => 'attendancemanagement.create',
        'store' => 'attendancemanagement.store',
        'show' => 'attendancemanagement.show',
        'edit' => 'attendancemanagement.edit',
        'update' => 'attendancemanagement.update',
        'destroy' => 'attendancemanagement.destroy',
    ]);

    // 批次標記相關路由
    Route::get('attendancemanagement/batch-mark', [AttendanceManagementController::class, 'batchMarkForm'])
        ->name('attendancemanagement.batch-mark-form');
    Route::post('attendancemanagement/batch-mark', [AttendanceManagementController::class, 'batchMark'])
        ->name('attendancemanagement.batch-mark');

    // 報表相關路由
    Route::get('attendancemanagement/reports', [AttendanceManagementController::class, 'reports'])
        ->name('attendancemanagement.reports');
    Route::get('attendancemanagement/export-report', [AttendanceManagementController::class, 'exportReport'])
        ->name('attendancemanagement.export-report');
});
