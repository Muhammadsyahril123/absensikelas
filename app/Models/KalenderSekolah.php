<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class KalenderSekolah extends Model
{
    protected $table = 'kalender_sekolah';

    protected $fillable = ['tanggal', 'jenis', 'keterangan', 'dibuat_oleh'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    /**
     * Senin-Jumat otomatis hari sekolah, Sabtu-Minggu otomatis libur.
     * Entri kalender yang dibuat Guru Piket menjadi prioritas untuk tanggal tersebut.
     */
    public static function jenisUntukTanggal(string $tanggal): string
    {
        $jenisManual = static::whereDate('tanggal', $tanggal)->value('jenis');

        if ($jenisManual !== null) {
            return $jenisManual;
        }

        return Carbon::parse($tanggal)->isWeekday() ? 'hari_sekolah' : 'libur';
    }
}
