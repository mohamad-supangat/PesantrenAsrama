<?php

namespace HantamKoding\PesantrenAsrama\Entities;

use App\Traits\ActorTrait;
use HantamKoding\Traits\PrimaryUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AbsensiKegiatan extends Model
{
    use HasFactory;
    use PrimaryUuid;
    use SoftDeletes;
    use ActorTrait;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'pesantren_asrama_absensi_kegiatan';

    protected $fillable = [
        'student_id',
        'date',
        'absensi',
        'keterangan',
        'kegiatan_id',
    ];

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id');
    }

    /**
     * Get the student that owns the AbsensiKegiatan.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}
