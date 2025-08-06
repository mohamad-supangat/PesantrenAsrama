<?php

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

use HantamKoding\PesantrenAsrama\Http\Controllers\AsramaController;
use HantamKoding\PesantrenAsrama\Http\Controllers\KegiatanController;
use HantamKoding\PesantrenAsrama\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::group(
    [
        'prefix' => 'pesantren',
        'as'     => 'pesantren_asrama.',
    ],
    function () {
        Route::group(
            [
                'prefix'     => 'teacher',
                'as'         => 'teacher.',
                'middleware' => 'auth:teacher',
            ],
            function () {
                Route::inertia('asrama/dashboard', 'PesantrenAsrama::teacher.dashboard')->name('dashboard');
                Route::inertia('asrama/list', 'Pesantren::teacher.asrama')
                    ->name('asrama.list')->middleware('can:manage pesantren asrama');
                Route::inertia('student/list', 'Pesantren::teacher.students')
                    ->name('student.list')->middleware('permission:show student asrama|show student asrama only accommodated');
                Route::inertia('kegiatan/list', 'Pesantren::teacher.kegiatan')
                    ->name('kegiatan.list')->middleware('can:melihat kegiatan pesantren');

                Route::inertia('absensi/list', 'Pesantren::teacher.absensi')
                    ->name('absensi.list')->middleware('can:melihat absensi kegiatan pesantren');

                Route::inertia('kegiatan/absensi', 'Pesantren::teacher.kegiatan-absensi')
                    ->name('kegiatan.absensi')->middleware('can:melihat absensi kegiatan pesantren');
                Route::inertia('kegiatan/input-absensi', 'Pesantren::teacher.kegiatan-absensi-input')
                    ->name('kegiatan.input-absensi')->middleware('can:menginput absensi kegiatan pesantren');
            }
        );

        Route::group(
            [
                'prefix' => 'asrama',
                'as'     => 'asrama.',
            ],
            function () {
                Route::get('datatable', [AsramaController::class, 'datatable'])->name('datatable');
                Route::get('show/{id}', [AsramaController::class, 'show'])->name('show');
                Route::post('action', [AsramaController::class, 'action'])->name('action')->middleware('can:manage pesantren asrama');
                Route::post('update/{id}', [AsramaController::class, 'update'])->name('update')->middleware('can:manage pesantren asrama');
                Route::delete('force_delete/{id}', [AsramaController::class, 'forceDelete'])->name('force_delete')->middleware('can:manage pesantren asrama');
            }
        );

        Route::group(
            [
                'prefix' => 'students',
                'as'     => 'students.',
            ],
            function () {
                Route::get('datatable', [StudentController::class, 'datatable'])->name('datatable');
                Route::post('assign/asrama', [StudentController::class, 'assignAsrama'])->name('assign_asrama')->middleware('can:assign student asrama');
            }
        );

        Route::group(
            [
                'prefix' => 'kegiatan',
                'as'     => 'kegiatan.',
            ],
            function () {
                Route::get('datatable', [KegiatanController::class, 'datatable'])->name('datatable');
                Route::get('show/{id}', [KegiatanController::class, 'show'])->name('show');
                Route::post('action', [KegiatanController::class, 'action'])->name('action')->middleware('can:mengelola kegiatan pesantren');
                Route::post('update/{id}', [KegiatanController::class, 'update'])->name('update')->middleware('can:mengelola kegiatan pesantren');
                Route::delete('force_delete/{kegiatan}', [KegiatanController::class, 'forceDelete'])->name('force_delete')->middleware('can:mengelola kegiatan pesantren');

                Route::get('absensi/data', [KegiatanController::class, 'dataAbsensi'])->name('absensi.data');
                Route::post('absensi/input', [KegiatanController::class, 'inputAbsensi'])->name('absensi.input')->middleware('can:menginput absensi kegiatan pesantren');
            }
        );

        Route::group(
            [
                'prefix' => 'absensi',
                'as'     => 'absensi.',
            ],
            function () {
                Route::get('datatable', [KegiatanController::class, 'datatable'])->name('datatable');
                Route::get('show/{id}', [KegiatanController::class, 'show'])->name('show');
                Route::post('action', [KegiatanController::class, 'action'])->name('action')->middleware('can:menginput absensi kegiatan pesantren');
                Route::post('update/{id}', [KegiatanController::class, 'update'])->name('update')->middleware('can:menginput absensi kegiatan pesantren');
                Route::delete('force_delete/{kegiatan}', [KegiatanController::class, 'forceDelete'])->name('force_delete')->middleware('can:manage pesantren asrama');
            }
        );
    }
);
