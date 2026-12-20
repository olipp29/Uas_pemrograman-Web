<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'table_id',
        'no_nota',
        'total_harga',
        'status_bayar',
    ];

    public function table()
    {
        return $this->belongsTo(CafeTable::class, 'table_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}