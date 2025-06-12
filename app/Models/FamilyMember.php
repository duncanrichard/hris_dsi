<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FamilyMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'relationship_type',
        'name',
        'address',
        'phone_number',
    ];

    /**
     * Mendapatkan data employee yang memiliki anggota keluarga ini.
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}