<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\TenantScoped;

class Employee extends Model
{
    use HasFactory, TenantScoped;

    protected $fillable = ['user_id', 'first_name', 'last_name', 'email', 'phone', 'role', 'salary', 'hire_date'];
}
