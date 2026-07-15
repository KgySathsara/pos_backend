<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\TenantScoped;

class Customer extends Model
{
    use HasFactory, TenantScoped;

    protected $fillable = ['name', 'phone', 'email', 'loyalty_points', 'balance'];
}
