<?php

namespace HantamKoding\PesantrenAsrama\Entities;

use HantamKoding\Traits\PrimaryUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asrama extends Model
{
    use HasFactory;
    use PrimaryUuid;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'teacher_id',
    ];

    protected $table = 'asrama';

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    public function students()
    {
        return $this->hasMany(Student::class, 'details->asrama->id');
    }

    public function getTotalStudentsAttribute()
    {
        return $this->students()->count();
    }
}
