<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['user_id', 'produk_id', 'jumlah'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'produk_id'); // Mengambil kolom foreign
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
