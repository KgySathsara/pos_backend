<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\TenantScoped;

class Product extends Model
{
    use HasFactory, TenantScoped;
    
    protected $fillable = ['name', 'description', 'price', 'stock_quantity', 'barcode', 'image'];
}
