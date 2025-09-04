<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'nama_pasien',
        'alamat',
        'no_telpon',
        'rumah_sakit_id',
    ];

    /**
     * Get the rumah sakit that owns the patient.
     */
    public function rumahsakit()
    {
        return $this->belongsTo(RumahSakit::class, 'rumah_sakit_id');

    }
}
