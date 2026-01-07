<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'warehouse_id',
        'type',
        'quantity',
        'note',
        'user_id',
    ];

    // Relasi ke produk
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Relasi ke gudang
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    // Relasi ke user (operator/admin)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper: cek barang masuk
    public function isIn()
    {
        return $this->type === 'in';
    }

    // Helper: cek barang keluar
    public function isOut()
    {
        return $this->type === 'out';
    }
}
