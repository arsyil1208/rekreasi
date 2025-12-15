<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScanTicket extends Model
{
    use HasFactory;

    protected $table = 'scan_tickets';
    protected $primaryKey = 'id_scan';
    protected $fillable = ['id_transaksi', 'id_tiket', 'jenis_tiket'];

    // Relasi: scan ticket milik transaksi
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi', 'id_transaksi');
    }
}
