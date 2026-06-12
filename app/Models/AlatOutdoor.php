<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlatOutdoor extends Model
{
    use HasFactory;

    protected $table = 'alat_outdoors';
    protected $fillable = ['kategori_id', 'nama_alat', 'stok', 'harga_sewa'];

    public function kategori()
    {
        return $this->belongsTo(KategoriAlat::class, 'kategori_id');
    }
}