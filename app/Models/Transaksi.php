<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksis';
    protected $primaryKey = 'id_transaksi';
    protected $fillable = ['id_pengunjung', 'jumlah_bayar'];

    // Relasi: transaksi milik pengunjung
    public function pengunjung()
    {
        return $this->belongsTo(Pengunjung::class, 'id_pengunjung', 'id_pengunjung');
    }

    // Relasi: satu transaksi bisa punya banyak scan ticket
    public function scanTickets()
    {
        return $this->hasMany(ScanTicket::class, 'id_transaksi', 'id_transaksi');
    }
}
