<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'ID';
    protected $fillable = ['NamaBarang', 'Harga'];
    public $timestamps = true;
}
