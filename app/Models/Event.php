<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    //
    protected $fillable = [
        "user_id",
        "kategori_id",
        "judul", // Ubah 'nama' menjadi 'judul' sesuai migration
        "deskripsi",
        "tanggal_waktu", // Ubah 'tanggal' menjadi 'tanggal_waktu' sesuai migration
        "lokasi",
        "gambar",
    ];

    protected $casts = [
        'tanggal_waktu' => 'datetime', // Ubah 'tanggal' menjadi 'tanggal_waktu'
    ];

    public function tikets()
    {
        return $this->hasMany(Tiket::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // Accessor untuk mendapatkan harga tiket termurah
    public function getTiketsMinHargaAttribute()
    {
        return $this->tikets()->min('harga');
    }
}
