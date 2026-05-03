<?php
namespace App\Models;
use CodeIgniter\Model;

class PengeluaranModel extends Model
{
    protected $table = 'pengeluaran';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_barang', 'harga']; 
    // Kolom tanggal_beli tidak perlu dimasukkan karena otomatis diisi oleh MySQL
}