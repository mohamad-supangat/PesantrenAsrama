<?php

namespace HantamKoding\PesantrenAsrama\Entities;

use HantamKoding\Teacher\Entities\Teacher as EntitiesTeacher;

class Teacher extends EntitiesTeacher
{
    public static function asramas()
    {
        return $this->hasMany(Asrama::class, 'teacher_id');
    }
}
