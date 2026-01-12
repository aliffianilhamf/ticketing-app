<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    //
    protected $fillable = [
        'user_id',
        'event_id',
        'total_harga',
        'order_date', // Tambahkan order_date ke fillable
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tikets()
    {
        return $this->belongsToMany(Tiket::class, 'detail_orders')->withPivot('jumlah', 'subtotal_harga');
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function orderDetails()
    {
        return $this->hasMany(DetailOrder::class, 'order_id'); // Explicitly define foreign key if needed, though Laravel convention suggests it should work. Just strictly matching the relationship user is asking for.
    }
}
