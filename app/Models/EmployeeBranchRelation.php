<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeBranchRelation extends Model
{
    protected $table = 'employee_branch_relations';

    protected $fillable = [
        'employee_id',
        'branch_id',
        'department_id',
        'designation_id',
        'code',
        'seq_order',
        'employee_brand_id',
        'join_date',
        'id_employee_frontend_cabang', // <- TAMBAH FIELD INI
        'created_by',
    ];

    protected $casts = [
        'join_date' => 'date:Y-m-d',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }
}
