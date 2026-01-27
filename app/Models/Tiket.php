<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tiket extends Model
{
    protected $fillable = [
        'event_id',
        'tipe_id',
        'harga',
        'stok',
    ];
    public function event()
    {
        return $this->belongsTo(Event::class);
    }
    public function detailOrders()
    {
        return $this->hasMany(DetailOrder::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'detail_orders')->withPivot('jumlah', 'subtotal_harga');
    }
    
    public function tipe(){
        return $this->belongsTo(Tipe::class);
    }
}
