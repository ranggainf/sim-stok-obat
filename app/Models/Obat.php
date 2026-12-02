<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Obat extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_obat',
        'nama_obat',
        'kategori',
        'satuan',
        'stok',
        'stok_minimum',
        'tanggal_kedaluwarsa',
    ];

    protected $casts = [
        'stok' => 'integer',
        'stok_minimum' => 'integer',
        'tanggal_kedaluwarsa' => 'date',
    ];

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'obat_id');
    }
}
