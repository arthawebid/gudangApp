<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'description',
    ];

    // Relasi ke stok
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
