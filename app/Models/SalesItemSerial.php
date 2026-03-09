<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesItemSerial extends Model
{
    use HasFactory;

    protected $fillable = [
        'sales_item_id',
        'inventory_item_id',
        'serial_number',
    ];

    public function salesItem()
    {
        return $this->belongsTo(SalesItem::class);
    }

    public function inventoryItem()
    {
        return $this->belongsTo(InventoryItem::class);
    }
}
