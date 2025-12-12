<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'description',
        'quantity',
        'unit_price',
        'total',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::saving(function ($item) {
            $item->total = $item->quantity * $item->unit_price;
        });
        
        static::saved(function ($item) {
            $item->invoice->calculateTotals();
            $item->invoice->save();
        });
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
