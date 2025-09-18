<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',         // Tambahkan user_id
        'presensi_id',     // Tambahkan presensi_id
        'nama',            // Mengubah 'activity' menjadi 'nama'
        'deskripsi',       // Mengubah 'description' menjadi 'deskripsi'
    ];

    /**
     * Get the user that owns the activity.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the log_presensi that owns the activity.
     */
    public function logPresensi()
    {
        return $this->belongsTo(LogPresensi::class, 'presensi_id');
    }
}
