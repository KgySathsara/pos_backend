<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\TenantScoped;

class InventoryMovement extends Model
{
    use HasFactory, TenantScoped;

    protected $fillable = ['product_id', 'type', 'quantity', 'reason'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
