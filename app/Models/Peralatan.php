<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peralatan extends Model
{
    protected $table = 'peralatan';

    protected $fillable = [
        'kode_alat',
        'nama_alat',
        'kategori',
        'tanggal_pembelian',
        'kondisi',
        'jadwal_perawatan',
        'biaya_perawatan',
        'keterangan',
    ];
}