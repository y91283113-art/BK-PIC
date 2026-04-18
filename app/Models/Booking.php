<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'siswa_id',
        'guru_id',
        'tanggal',
        'jam',
        'keluhan',
        'status'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jam' => 'datetime:H:i'
    ];

    // RELASI
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function chats()
    {
        return $this->hasMany(Chat::class);
    }
}