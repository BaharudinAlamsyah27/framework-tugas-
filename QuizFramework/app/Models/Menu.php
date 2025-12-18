<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    // Pastikan nama tabel benar (opsional jika nama class Menu, otomatis tabelnya menus)
    protected $table = 'menus';

    // IZINKAN KOLOM INI DIISI (Sangat Penting)
    protected $fillable = [
        'gambar', 
        'nama_menu', 
        'kategori', 
        'harga', 
        'deskripsi'
    ];
}