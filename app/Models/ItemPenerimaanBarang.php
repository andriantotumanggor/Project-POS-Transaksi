<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemPenerimaanBarang extends Model
{
    protected $fillable = ['nomor_penerimaan', 'nama_product', 'qty', 'harga_total', 'sub_total'];
}
