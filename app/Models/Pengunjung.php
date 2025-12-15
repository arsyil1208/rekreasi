<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengunjung extends Model
{
    use HasFactory;

    protected $table = 'pengunjungs';
    protected $primaryKey = 'id_pengunjung';
    protected $fillable = ['nama', 'nomor_plat', 'jenis_kendaraan'];

    // Relasi: pengunjung punya banyak transaksi
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'id_pengunjung', 'id_pengunjung');
    }
}
