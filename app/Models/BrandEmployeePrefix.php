<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BrandEmployeePrefix extends Model
{
    use HasFactory;

    protected $table = 'brand_employee_prefixes';

    protected $fillable = [
        'brand_id',
        'employee_prefix',
        'created_by',
    ];

    // Relasi ke Branch (brand)
    public function brand()
    {
        return $this->belongsTo(Branch::class, 'brand_id');
    }

    // (Opsional) scope untuk multi-tenant per owner
    public function scopeOwned($query, $ownerId)
    {
        return $query->where('created_by', $ownerId);
    }
}
