<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\TenantScoped;

class AccountingTransaction extends Model
{
    use HasFactory, TenantScoped;

    protected $fillable = ['type', 'amount', 'category', 'description', 'date'];
}
