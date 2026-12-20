<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'table_id',
        'nama_tamu',
        'telepon',
        'waktu_reservasi',
        'status',
    ];

    public function table()
    {
        return $this->belongsTo(CafeTable::class, 'table_id');
    }
}