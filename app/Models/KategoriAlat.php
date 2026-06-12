<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriAlat extends Model
{
    use HasFactory;

    protected $table = 'kategori_alats'; // Mengunci nama tabel MySQL
    protected $fillable = ['nama_kategori'];

    public function alatOutdoor()
    {
        return $this->hasMany(AlatOutdoor::class, 'kategori_id');
    }
}