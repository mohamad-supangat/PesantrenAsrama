<?php

namespace HantamKoding\PesantrenAsrama\Entities;

use HantamKoding\Student\Entities\Student as EntitiesStudent;

class Student extends EntitiesStudent
{
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        $this->mergeFillable([
            'asrama_id',
        ]);
    }

    public function asrama()
    {
        return $this->belongsTo(Asrama::class, 'details->asrama->id');
    }

    /* filter asrama_ids */
    public function scopeAsramaIds($query)
    {
        $asrama_ids = array_slice(func_get_args(), 1);

        return $query->where(
            function ($query) use ($asrama_ids) {
                $query->whereIn('details->asrama->id', $asrama_ids);
            },
        );
    }

    public function scopeOnlyAccomodated($query)
    {
        $teacher = Teacher::with('asramas')->find(auth()->id());

        return $query->when(
            hasPermissions(['show student asrama only accommodated']),
            fn ($query) => $query
                ->whereHas(
                    'asrama',
                    fn ($asrama) => $asrama->whereIn('id', $teacher->asramas->pluck('id'))
                )
        );
    }

    public function absensiKegiatan()
    {
        return $this->hasMany(AbsensiKegiatan::class, 'student_id');
    }
}
