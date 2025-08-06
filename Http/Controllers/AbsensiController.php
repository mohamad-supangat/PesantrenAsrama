<?php

namespace HantamKoding\PesantrenAsrama\Http\Controllers;

use HantamKoding\Helpers\SpHelper;
use HantamKoding\PesantrenAsrama\Entities\AbsensiKegiatan as Absensi;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Spatie\QueryBuilder\QueryBuilder;

class AbsensiController extends Controller
{
    protected $model_title = 'Absensi';

    public function datatable(Request $request)
    {
        $model = QueryBuilder::for(Absensi::query())->allowedFilters([])
            ->allowedIncludes([
                'createdBy',
                'student',
                'kegiatan',
            ]);

        return SpHelper::generateTable(
            $model,
            [
                'id',
                'student.id',
                'keterangan',
            ]
        );
    }

    public function action(Request $request)
    {
        $request->validate(
            [
                'absensi'            => 'required',
                'student.id'         => 'required',
                'kegiatan.id'        => 'required',
                'date'               => 'required',
            ]
        );

        try {
            $data = $request->except('id');
            $item = Absensi::updateOrCreate(
                [
                    'id' => $request->id,
                ],
                [
                    'student_id'  => data_get($request, 'student.id'),
                    'kegiatan_id' => data_get($request, 'kegiatan.id'),
                    'date'        => $request->date,
                    'absensi'     => $request->absensi,
                    'keterangan'  => $request->keterangan,
                ]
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

    public function forceDelete(Absensi $kegiatan)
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
}
