<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'category_id',
        'supplier_id',
        'stock',
        'unit',
    ];

    // Relasi ke kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi ke supplier
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    // Relasi ke stok per gudang
    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    // Relasi ke pergerakan stok
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }
}
