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

use HantamKoding\Pesantren\Settings\PesantrenSettings;
use HantamKoding\PesantrenAsrama\Http\Controllers\AsramaController;
use HantamKoding\PesantrenAsrama\Http\Controllers\PesantrenController;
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
                Route::inertia('asrama.list', 'Pesantren::teacher.asrama')
                    ->name('asrama.list');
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
                Route::post('action', [AsramaController::class, 'action'])->name('action');
                Route::post('update/{id}', [AsramaController::class, 'update'])->name('update');
                Route::delete('force_delete/{id}', [AsramaController::class, 'forceDelete'])->name('force_delete');
            }
        );

        Route::group(
            [
                'prefix' => 'schedule',
                'as'     => 'schedule.',
            ],
            function () {
                Route::get('datatable', [PesantrenScheduleController::class, 'datatable'])->name('datatable');
                Route::get('show/{id}', [PesantrenScheduleController::class, 'show'])->name('show');

                Route::post('action', [PesantrenScheduleController::class, 'action'])->name('action');
                Route::post('update/{id}', [PesantrenScheduleController::class, 'update'])->name('update');
                Route::delete('force_delete/{id}', [PesantrenScheduleController::class, 'forceDelete'])->name('force_delete');
            }
        );

        Route::group(
            [
                'prefix' => 'schedule',
                'as'     => 'schedule.',
            ],
            function () {
                Route::get('datatable', [PesantrenScheduleController::class, 'datatable'])->name('datatable');
                Route::get('show/{id}', [PesantrenScheduleController::class, 'show'])->name('show');

                Route::post('action', [PesantrenScheduleController::class, 'action'])->name('action');
                Route::post('update/{id}', [PesantrenScheduleController::class, 'update'])->name('update');
                Route::delete('force_delete/{id}', [PesantrenScheduleController::class, 'forceDelete'])->name('force_delete');
            }
        );

        // -------------------------------------------------------------------
        // Start attendence
        // -------------------------------------------------------------------

        Route::group(
            [
                'prefix' => 'attendence',
                'as'     => 'attendence.',
            ],
            function () {
                Route::get('datatable', [PesantrenAttendenceController::class, 'datatable'])->name('datatable');
                Route::get('get_counts', [PesantrenAttendenceController::class, 'getCounts'])->name('get_counts');
                Route::get('show/{id}', [PesantrenAttendenceController::class, 'show'])->name('show');
                Route::post('action', [PesantrenAttendenceController::class, 'action'])->name('action');
                Route::post('update/{id}', [PesantrenAttendenceController::class, 'update'])->name('update');

                Route::post('batchAction/{type}', [PesantrenAttendenceController::class, 'batchAction'])->name('batch_action');
                Route::delete('force_delete/{id}', [PesantrenAttendenceController::class, 'forceDelete'])->name('force_delete');

                Route::get('excel', [PesantrenAttendenceController::class, 'exportExcel'])->name('excel');
            }
        );

        // start jurnal
        Route::group(
            [
                'prefix' => 'journal',
                'as'     => 'journal.',
            ],
            function () {
                Route::get('datatable', [PesantrenJournalController::class, 'datatable'])->name('datatable');
                Route::get('get_counts', [PesantrenJournalController::class, 'getCounts'])->name('get_counts');
                Route::get('show/{id}', [PesantrenJournalController::class, 'show'])->name('show');
                Route::post('action', [PesantrenJournalController::class, 'action'])->name('action');
                Route::post('update/{id}', [PesantrenJournalController::class, 'update'])->name('update');

                Route::post('batchAction/{type}', [PesantrenJournalController::class, 'batchAction'])->name('batch_action');
                Route::delete('force_delete/{id}', [PesantrenJournalController::class, 'forceDelete'])->name('force_delete');

                Route::get('excel', [PesantrenJournalController::class, 'exportExcel'])->name('excel');
            }
        );

        // -----------------------------------------------
        // stat student
        // -------------------------------------------------
        Route::group(
            [
                'prefix'     => 'student',
                'as'         => 'student.',
                'middleware' => 'auth:student',
            ],
            function () {
                Route::get('dashboard', [PesantrenController::class, 'studentDashboard'])->name('dashboard');

                Route::get(
                    'imsak',
                    function (PesantrenSettings $pesantrenSettings) {
                        return inertia(
                            'Pesantren::student.imsak',
                            [
                                'defaultProvince' => $pesantrenSettings->imsakProvinsi,
                                'defaultCity'     => $pesantrenSettings->imsakKota,
                            ]
                        );
                    }
                )->name('imsak');

                Route::get('select/schedule', [PesantrenController::class, 'studentSelectSchedule'])->name('select.schedule');
                Route::get('select/{schedule_id}/industry/', [PesantrenController::class, 'studentSelectIndustry'])->name('select.industry');

                Route::get('attendence/{pesantren_id}', [PesantrenController::class, 'attendenceListStudent'])->name('attendences');

                Route::get('journal/{pesantren_id}', [PesantrenController::class, 'journalListStudent'])->name('journals');
            }
        );
    }
);
