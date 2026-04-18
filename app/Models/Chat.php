<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    protected $fillable = ['booking_id', 'pengirim_id', 'isi_pesan'];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function pengirim()
    {
        return $this->belongsTo(User::class, 'pengirim_id');
    }
}
