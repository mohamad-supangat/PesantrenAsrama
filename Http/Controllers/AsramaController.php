<?php

namespace HantamKoding\PesantrenAsrama\Http\Controllers;

use HantamKoding\Helpers\SpHelper;
use HantamKoding\PesantrenAsrama\Entities\Asrama;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Validation\Rule;
use Spatie\QueryBuilder\QueryBuilder;

class AsramaController extends Controller
{
    public function __construct(
        protected $model_title = 'Asrama Pesantren',
    ) {
    }

    /**
     * get datatable.
     *
     * @return object sp response datatable
     */
    public function datatable(Request $request)
    {
        $model = QueryBuilder::for(Asrama::query())
            ->allowedIncludes('teacher')
            ->allowedFilters(
                [
                    'id',
                ]
            );

        return SpHelper::generateTable(
            $model,
            [
                'id',
                'name',
            ]
        );
    }

    /**
     * Show Asrama data.
     *
     * @return object sp response
     */
    public function show($id)
    {
        $item = Asrama::findOrFail($id);
        $item->load('teacher');

        return response()->json($item);
    }

    /**
     * Add / edit.
     *
     * @return <Object> SpHelper;;response
     */
    public function Action(Request $request)
    {
        $request->validate(
            [
                'name'       => [
                    'required',
                    Rule::unique(Asrama::class, 'name')->ignore($request->id),
                ],
            ]
        );

        try {
            $data               = $request->except('id');
            $data['teacher_id'] = data_get($request, 'teacher.id');

            $item = Asrama::updateOrCreate(
                [
                    'id' => $request->id,
                ],
                $data
            );

            $text = ($request->id ? 'Mengupdate ' : 'Menambah ') . $this->model_title;

            return SpHelper::response(
                true,
                $text
            );
        } catch (\Exception $e) {
            throw $e;

            return SpHelper::response(false, 'Terjadi kesalahan system', $e);
        }
    }

    /**
     * all trigger update event.
     *
     * @return object SpHelper::response
     */
    public function update($id, Request $request)
    {
        $item = Asrama::withTrashed()->find($id);
        $item->update($request->all());

        $text = $request->log ?? 'Mengupdate ' . $this->model_title;

        return SpHelper::response(true, $text);
    }

    /**
     * Force Delete.
     *
     * @param int $id
     *
     * @return object spresponse
     */
    public function forceDelete($id)
    {
        $text = 'Menghapus ' . $this->model_title;
        $item = Asrama::find($id);

        try {
            $item->delete();

            return SpHelper::response(true, $text);
        } catch (\Exception $e) {
            /* throw $e; */
            return SpHelper::response(false, 'Gagal mengahpus ' . $this->model_title . ' kemungkinan terdapat data yang berkaitan dengan item tersebut');
        }
    }
}
