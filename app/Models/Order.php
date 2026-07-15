<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\TenantScoped;

class Order extends Model
{
    use HasFactory, TenantScoped;
    
    protected $fillable = ['total_amount', 'status', 'payment_method'];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
