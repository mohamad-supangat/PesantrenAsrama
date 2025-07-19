<?php

namespace HantamKoding\Pesantren\Traits;

use Fico7489\Laravel\Pivot\Traits\PivotEventTrait;
use HantamKoding\Pesantren\Entities\SchoolClass;
use HantamKoding\Pesantren\Entities\Student;
use HantamKoding\Student\Entities\SchoolMajor;


trait HasStudent
{
    use PivotEventTrait;
    

    public function initializeHasClasses()
    {
        $this->fillable = array_merge(
            $this->fillable,
            [
                'student_id',
                'class_ids',
                'major_id',
            ]
        );
        /* $this->append('class'); */
    }

    public function getStudentAttribute()
    {

        $this->student_id = $this->pesantren->student_id;
        $this->class_id = $this->pesantren->class_id;
        $this->major_id = $this->pesantren->major_id;
        $this->save();

        return $this->pesantren->student;
    }

    public function getClassAttribute()
    {
        return $this->pesantren->class;
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id')->withTrashed();
    }

    public function class()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id')->withTrashed();
    }

    public function major()
    {
        return $this->belongsTo(SchoolMajor::class, 'major_id')->withTrashed();
    }
}
