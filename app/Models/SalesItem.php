<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesItem extends Model
{
    use HasFactory;
    protected $fillable = [
        'order_id',
        'product_id',
        'unit_price',
        'qty',
        'total_price',
        'warranty',
        'serial_numbers',
    ];

    protected $casts = [
        'serial_numbers' => 'array',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function sale()
    {
        return $this->belongsTo(Sale::class, 'order_id');
    }

    public function serials()
    {
        return $this->hasMany(SalesItemSerial::class);
    }
}
