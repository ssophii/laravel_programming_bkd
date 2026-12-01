<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal',
        'status',
        'user_id',
        'timestamp'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
