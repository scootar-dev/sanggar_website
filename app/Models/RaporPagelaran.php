<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RaporPagelaran extends Model
{
    use HasFactory;

    protected $table = 'rapor_pagelaran';

    protected $attributes = [
        'nilai_teknik' => 0,
        'nilai_hafalan' => 0,
        'nilai_ekspresi' => 0,
        'nilai_penampilan' => 0,
        'nilai_kehadiran' => 0,
    ];

    protected $fillable = [
        'event_id',
        'user_id',
        'tarian_id',
        'pelatih_id',
        'nilai_wiraga',
        'nilai_wirama',
        'nilai_wirasa',
        'nilai_teknik',
        'nilai_hafalan',
        'nilai_ekspresi',
        'nilai_penampilan',
        'nilai_kehadiran',
        'nilai_akhir',
        'predikat',
        'lulus',
        'catatan',
        'notif_terkirim'
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tarian()
    {
        return $this->belongsTo(Tarian::class);
    }

    public function pelatih()
    {
        return $this->belongsTo(User::class, 'pelatih_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($rapor) {
            if ($rapor->nilai_wiraga === null || $rapor->nilai_wirama === null || $rapor->nilai_wirasa === null) {
                return;
            }
            $rapor->nilai_akhir = round(
                ($rapor->nilai_wiraga + $rapor->nilai_wirama + $rapor->nilai_wirasa) / 3,
                2
            );

            if ($rapor->nilai_akhir >= 90) {
                $rapor->predikat = 'Istimewa';
            } elseif ($rapor->nilai_akhir >= 80) {
                $rapor->predikat = 'Sangat Baik';
            } elseif ($rapor->nilai_akhir >= 70) {
                $rapor->predikat = 'Baik';
            } elseif ($rapor->nilai_akhir >= 60) {
                $rapor->predikat = 'Cukup';
            } else {
                $rapor->predikat = 'Perlu Peningkatan';
            }
            
            $rapor->lulus = $rapor->nilai_akhir >= 60;
        });
    }
}
