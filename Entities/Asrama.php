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
}
