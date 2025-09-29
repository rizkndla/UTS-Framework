<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Uts extends Model
{
    use HasFactory;

    // tentukan kolom yang boleh diisi mass-assignment
    protected $fillable = [
        'nama_matkul',
        'jumlah_sks',
        'keterangan',
    ];

    // relasi: satu data Uts dimiliki oleh satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
