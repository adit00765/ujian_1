<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penyewaan extends Model
{
    use HasFactory;

    protected $table = 'penyewaans';

    protected $fillable = [
    'user_id', 
    'alat_id', 
    'tanggal_sewa', 
    'tanggal_kembali', 
    'total_biaya', 
    'status'
];

   public function user()
{
    return $this->belongsTo(\App\Models\User::class, 'user_id');
}
    public function alatOutdoor()
    {
        return $this->belongsTo(AlatOutdoor::class, 'alat_id');
    }

    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class, 'penyewaan_id');
    }
}