<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\TenantScoped;

class ModuleInstallation extends Model
{
    use HasFactory, TenantScoped;

    protected $fillable = ['module_id', 'is_active'];
}
