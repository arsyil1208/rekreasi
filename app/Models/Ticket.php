<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use SoftDeletes;

    use HasFactory;

    protected $fillable = [
        'nama_pembeli',
        'tipe_tiket',
        'jumlah',
        'total_harga',
        'user_id',
    ];

    protected $casts = [
        'total_harga' => 'float',
        'jumlah' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
}
