<?php

namespace HantamKoding\PesantrenAsrama\Entities;

use App\Traits\ActorTrait;
use HantamKoding\Traits\PrimaryUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kegiatan extends Model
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
    protected $table = 'pesantren_asrama_kegiatan';

    protected $fillable = [
        'nama',
        'semua_asrama',
        'asrama',
        'tanggal_mulai',
        'tanggal_selesai',
        'keterangan',
    ];

    protected $casts = [
        'asrama'       => 'array',
        'semua_asrama' => 'boolean',
    ];

    public function getAsramaIdsAttribute()
    {
        if ($this->semua_asrama) {
            return Asrama::pluck('id');
        } else {
            return collect($this->asrama)->pluck('id');
        }
    }

    public function getTotalStudentsAttribute()
    {
        return Student::whereIn('details->asrama->id', $this->asramaIds)->count();
    }

    public function getTotalAsramaAttribute()
    {
        return count($this->asramaIds);
    }
}
