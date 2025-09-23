<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'employees';

    protected $fillable = [
        'user_id',
        'name',
        'dob',
        'gender',
        'phone',
        'address',
        'email',
        'password',
        'employee_id',
        'biometric_emp_id',
        'branch_id',
        'department_id',
        'designation_id',
        'company_doj',
        'documents',                 // daftar id dokumen (CSV) – tetap ada
        'account_holder_name',
        'account_number',
        'bank_name',
        'bank_identifier_code',
        'branch_location',
        'tax_payer_id',
        'salary_type',
        'account_type',
        'salary',
        'created_by',
        'office_phone',
        'domicile_address',
        'instagram',
        'facebook',
        'tiktok',
        'personal_email',
        'nik',
        'pob',
        'education',
        'religion',
        'nationality',

        // BARU: urutan frontend berdasarkan tanggal bergabung perusahaan
        'id_emplloye_frontend',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'dob'                  => 'date:Y-m-d',
        'company_doj'          => 'date:Y-m-d',
        'salary'               => 'decimal:2',
        'created_by'           => 'integer',
        'branch_id'            => 'integer',
        'department_id'        => 'integer',
        'designation_id'       => 'integer',
        'id_emplloye_frontend' => 'string',
    ];

    /* =========================
     * Relasi Dokumen
     * ========================= */

    /**
     * Relasi ke tabel employee_documents menggunakan nomor karyawan (employees.employee_id),
     * bukan PK employees.id. Pertahankan nama lama untuk kompatibilitas.
     */
    public function documents()
    {
        return $this->hasMany(EmployeeDocument::class, 'employee_id', 'employee_id');
    }

    /**
     * Alias yang lebih eksplisit untuk menghindari benturan nama dengan kolom `documents`.
     */
    public function employeeDocuments()
    {
        return $this->hasMany(EmployeeDocument::class, 'employee_id', 'employee_id');
    }

    /* =========================
     * Relasi Organisasi
     * ========================= */

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function designation()
    {
        return $this->belongsTo(Designation::class, 'designation_id');
    }

    /* =========================
     * Relasi Penggajian
     * ========================= */

    public function salaryType()
    {
        return $this->belongsTo(PayslipType::class, 'salary_type');
    }

    // Dipertahankan untuk kompatibilitas lama (mengembalikan string nama tipe gaji)
    public function salary_type()
    {
        return $this->belongsTo(PayslipType::class, 'salary_type')->pluck('name')->first();
    }

    public function account_type()
    {
        return $this->belongsTo(AccountList::class, 'account_type')->pluck('account_name')->first();
    }

    public function paySlip()
    {
        // Di banyak tempat, PaySlip.employee_id merefer ke employees.id (PK)
        return $this->hasMany(PaySlip::class, 'employee_id', 'id');
    }

    /* =========================
     * Relasi Lain
     * ========================= */

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function familyMembers()
    {
        return $this->hasMany(FamilyMember::class, 'employee_id', 'id');
    }

    // Relasi cabang tambahan (employee_branch_relations) – FK ke employees.id
    public function branchRelations()
    {
        return $this->hasMany(EmployeeBranchRelation::class, 'employee_id', 'id')
            ->orderBy('branch_id'); // atau ->orderBy('seq_order') jika ingin urut nomor ID per cabang
    }

    /* =========================
     * Helper / Aggregator
     * ========================= */

    public function get_net_salary()
    {
        $allowances      = Allowance::where('employee_id', $this->id)->get();
        $total_allowance = 0;
        foreach ($allowances as $allowance) {
            if ($allowance->type == 'percentage') {
                $employee         = Employee::find($allowance->employee_id);
                $total_allowance += ($allowance->amount * ($employee->salary ?? 0)) / 100;
            } else {
                $total_allowance += $allowance->amount;
            }
        }

        $commissions      = Commission::where('employee_id', $this->id)->get();
        $total_commission = 0;
        foreach ($commissions as $commission) {
            if ($commission->type == 'percentage') {
                $employee          = Employee::find($commission->employee_id);
                $total_commission += ($commission->amount * ($employee->salary ?? 0)) / 100;
            } else {
                $total_commission += $commission->amount;
            }
        }

        $loans      = Loan::where('employee_id', $this->id)->get();
        $total_loan = 0;
        foreach ($loans as $loan) {
            if ($loan->type == 'percentage') {
                $employee    = Employee::find($loan->employee_id);
                $total_loan += ($loan->amount * ($employee->salary ?? 0)) / 100;
            } else {
                $total_loan += $loan->amount;
            }
        }

        $saturation_deductions      = SaturationDeduction::where('employee_id', $this->id)->get();
        $total_saturation_deduction = 0;
        foreach ($saturation_deductions as $sd) {
            if ($sd->type == 'percentage') {
                $employee                    = Employee::find($sd->employee_id);
                $total_saturation_deduction += ($sd->amount * ($employee->salary ?? 0)) / 100;
            } else {
                $total_saturation_deduction += $sd->amount;
            }
        }

        $other_payments      = OtherPayment::where('employee_id', $this->id)->get();
        $total_other_payment = 0;
        foreach ($other_payments as $op) {
            if ($op->type == 'percentage') {
                $employee              = Employee::find($op->employee_id);
                $total_other_payment  += ($op->amount * ($employee->salary ?? 0)) / 100;
            } else {
                $total_other_payment  += $op->amount;
            }
        }

        $over_times      = Overtime::where('employee_id', $this->id)->get();
        $total_over_time = 0;
        foreach ($over_times as $ot) {
            $total_work      = $ot->number_of_days * $ot->hours;
            $amount          = $total_work * $ot->rate;
            $total_over_time += $amount;
        }

        $advance_salary = $total_allowance + $total_commission - $total_loan - $total_saturation_deduction + $total_other_payment + $total_over_time;
        $base           = $this->salary ?? 0;

        return $base + $advance_salary;
    }

    public static function allowance($id)
    {
        $allowances = Allowance::where('employee_id', $id)->get();
        return json_encode($allowances);
    }

    public static function commission($id)
    {
        $commissions = Commission::where('employee_id', $id)->get();
        return json_encode($commissions);
    }

    public static function loan($id)
    {
        $loans = Loan::where('employee_id', $id)->get();
        return json_encode($loans);
    }

    public static function saturation_deduction($id)
    {
        $items = SaturationDeduction::where('employee_id', $id)->get();
        return json_encode($items);
    }

    public static function other_payment($id)
    {
        $items = OtherPayment::where('employee_id', $id)->get();
        return json_encode($items);
    }

    public static function overtime($id)
    {
        $items = Overtime::where('employee_id', $id)->get();
        return json_encode($items);
    }

    public static function employee_id()
    {
        $employee = static::latest()->first();
        return !empty($employee) ? $employee->id + 1 : 1;
    }

    public function present_status($employee_id, $date)
    {
        return AttendanceEmployee::where('employee_id', $employee_id)->where('date', $date)->first();
    }

    public static function employee_name($id)
    {
        $employee = static::find($id);
        return $employee?->name;
    }

    public static function login_user($id)
    {
        $user = User::find($id);
        return $user?->name;
    }

    public static function employee_salary($salary)
    {
        $employee = static::where('salary', $salary)->first();
        if (!$employee || $employee->salary == 0 || $employee->salary == 0.0) {
            return "-";
        }
        return $employee->salary;
    }

    public function resignation()
    {
        return $this->hasOne(Resignation::class, 'employee_id', 'id')->latestOfMany();
    }

    /* =========================
     * Scope/helper tambahan
     * ========================= */

    /**
     * Urutkan berdasarkan urutan frontend (jika kolom sudah terisi)
     */
    public function scopeOrderByFrontend($query)
    {
        return $query->orderBy('id_emplloye_frontend')->orderBy('id');
    }

    
}
