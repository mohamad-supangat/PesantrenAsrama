<?php

namespace HantamKoding\PesantrenAsrama\Http\Controllers;

use HantamKoding\Helpers\SpHelper;
use HantamKoding\PesantrenAsrama\Entities\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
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
                'tanggal_selesai' => 'required|after:tanggal_mulai',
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

    public function forceDelete(KegiatanController $pesantrenasrama)
    {
        $text = 'Menghapus data';
        try {
            $pesantrenasrama->forceDelete();

            return SpHelper::response(true, $text);
        } catch (\Exception $e) {
            /* throw $e; */
            return SpHelper::response(false, 'Gagal mengahpus data kemungkinan terdapat data yang berkaitan dengan item tersebut');
        }
    }
}
