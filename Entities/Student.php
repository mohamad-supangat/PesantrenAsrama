<?php

namespace HantamKoding\Pesantren\Entities;

use HantamKoding\Student\Entities\Student as EntitiesStudent;

class Student extends EntitiesStudent
{
    public function pesantrens()
    {
        return $this->hasMany(Pesantren::class, 'student_id', 'id');
    }

    public function getCurrentPesantrenAttribute()
    {
        $pesantren = $this->pesantrens()->whereNotIn('state', [
            'done',
        ])
            ->orderBy('created_at', 'DESC')
            ->with(['class', 'student', 'schedule', 'major'])
            ->first();

        if ($pesantren != null) {
            $pesantren = $pesantren->setAppends(['last_journal_confirmed', 'schedule_text']);
        }

        return $pesantren;
    }
}
