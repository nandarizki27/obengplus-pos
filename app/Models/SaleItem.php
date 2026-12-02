<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleItem extends Model
{
    protected $fillable = [
        'sale_id',
        'product_id',
        'service_id',
        'item_name',
        'quantity',
        'unit_price',
        'unit_cost',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /** Nama baris pada struk/nota: produk, jasa, atau nama yang tersimpan saat transaksi. */
    public function getDisplayNameAttribute(): string
    {
        return $this->item_name ?? $this->product?->name ?? $this->service?->name ?? '-';
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
