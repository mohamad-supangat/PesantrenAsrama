<?php

namespace HantamKoding\PesantrenAsrama\Http\Controllers;

use HantamKoding\Helpers\SpHelper;
use HantamKoding\PesantrenAsrama\Entities\AbsensiKegiatan;
use HantamKoding\PesantrenAsrama\Entities\Asrama;
use HantamKoding\PesantrenAsrama\Entities\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Spatie\QueryBuilder\QueryBuilder;

class KegiatanController extends Controller
{
    protected $model_title = 'Kegiatan';

    public function datatable(Request $request)
    {
        $model = QueryBuilder::for(Kegiatan::query())->allowedFilters([])
            ->allowedIncludes([
                'createdBy',
            ]);

        return SpHelper::generateTable(
            $model,
            [
                'id',
                'nama',
                'keterangan',
            ]
        );
    }

    public function action(Request $request)
    {
        $request->validate(
            [
                'nama'            => 'required',
                'tanggal_mulai'   => 'required',
                'tanggal_selesai' => 'required|after_or_equal:tanggal_mulai',
            ]
        );

        try {
            $data = $request->except('id');
            $item = Kegiatan::updateOrCreate(
                [
                    'id' => $request->id,
                ],
                $data
            );

            $text = ($request->id ? 'Mengupdate Data' : 'Menambah Data') . $this->model_title;

            return SpHelper::response(
                true,
                $text
            );
        } catch (\Exception $e) {
            throw $e;

            return SpHelper::response(false, 'Terjadi kesalahan system', $e);
        }
    }

    public function forceDelete(Kegiatan $kegiatan)
    {
        $text = 'Menghapus data';
        try {
            $kegiatan->delete();

            return SpHelper::response(true, $text);
        } catch (\Exception $e) {
            /* throw $e; */
            return SpHelper::response(false, 'Gagal mengahpus data kemungkinan terdapat data yang berkaitan dengan item tersebut');
        }
    }

    public function dataAbsensi(Request $request)
    {
        $request->merge([
            'date' => Carbon::parse($request->date)->format('Y-m-d'),
        ]);

        $request->validate([
            'kegiatan_id' => 'required',
            'asrama_id'   => 'required',
            'date'        => 'required',
        ]);

        $asrama = Asrama::find($request->asrama_id);

        $dates    = [$request->date];
        $students = $asrama->students()->with([
            'absensiKegiatan' => fn ($query) => $query->where([
                'date'        => $request->date,
                'kegiatan_id' => $request->kegiatan_id,
            ]),
        ])->get()->map(function ($student) use ($dates) {
            return [
                'id'        => $student->id,
                'name'      => $student->name,
                'id_number' => $student->id_number,
                'absensi'   => collect($dates)->map(function ($date) use ($student) {
                    $absensi = $student->absensiKegiatan->where('date', $date)->first();

                    return array_merge([
                        'date' => $date,
                    ], $absensi?->toArray() ?? [
                        'absensi' => null,
                    ]);
                }),
            ];
        });

        return SpHelper::response(true, __('Daftar Absensi Siswa'), compact(
            'students',
            'dates'
        ));
    }

    public function inputAbsensi(Request $request)
    {
        $request->validate([
            'kegiatan_id' => 'required',
            'students'    => 'required|array',
        ]);

        foreach ($request->students as $student) {
            foreach (data_get($student, 'absensi') as $absensi) {
                AbsensiKegiatan::updateOrCreate([
                    'student_id'  => data_get($student, 'id'),
                    'kegiatan_id' => $request->kegiatan_id,
                    'date'        => data_get($absensi, 'date'),
                ], [
                    'absensi'    => data_get($absensi, 'absensi'),
                    'keterangan' => data_get($absensi, 'keterangan'),
                ]);
            }
        }

        return SpHelper::response(true, __('Menyimpan :total absensi santri', [
            'total' => count($request->students),
        ]), );
    }
}
