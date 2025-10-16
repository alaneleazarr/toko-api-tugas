<?php

namespace App\Models;

use CodeIgniter\Model;

class MProduk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id';
    protected $allowedFields = ['kode_buku','nama_buku','penulis','penerbit','tahun_terbit','deskripsi'];
}
