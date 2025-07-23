<?php

namespace HantamKoding\PesantrenAsrama\Http\Controllers;

use HantamKoding\Helpers\SpHelper;
use HantamKoding\PesantrenAsrama\Entities\Asrama;
use HantamKoding\PesantrenAsrama\Entities\Student;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class StudentController extends Controller
{
    /**
     * get datatable.
     *
     * @return object sp response datatable
     */
    public function datatable(Request $request)
    {
        return SpHelper::generateTable(
            QueryBuilder::for(Student::query()->onlyHomeroom()->onlyAccomodated())
                ->allowedIncludes(['classes', 'major', 'class', 'school', 'asrama'])
                ->allowedFilters(
                    [
                        'school_id',
                        'graduation',
                        AllowedFilter::scope('asrama_ids'),
                        AllowedFilter::scope('active'),
                        AllowedFilter::scope('graduated'),
                        AllowedFilter::scope('resign'),
                        AllowedFilter::scope('mutation'),
                        AllowedFilter::scope('class_ids'),
                        AllowedFilter::scope('school_years'),
                        AllowedFilter::scope('school_majors'),
                        AllowedFilter::scope('school'),
                        AllowedFilter::trashed(),
                    ],
                ),
            [
                'id',
                'id_number',
                'name',
                'address',
                'class.name',
                'class.school_year',
                'details->phone_number',
                'details->sex',
                'details->email',
            ],
        );
    }

    public function assignAsrama(Request $request)
    {
        $student = Student::findOrFail($request->student_id);
        $asrama  = Asrama::where('id', $request->asrama_id)->first();

        $student->setDetails('asrama', $asrama);
        // $student->update(['asrama_id' => $request->asrama_id]);

        return SpHelper::response(true, __('Mengedit Asrama Siswa'));
    }
}
