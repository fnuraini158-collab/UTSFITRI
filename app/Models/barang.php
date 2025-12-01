<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class barang extends Model
{
    use HasFactory;
    protected $table ='barangs';


    protected $fillabel = [
        'kode_barang',
        'nama_barang',
        'harga',
    ];
}
