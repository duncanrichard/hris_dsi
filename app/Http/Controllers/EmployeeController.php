<?php

namespace App\Http\Controllers;

use App\Exports\EmployeesExport;
use App\Imports\EmployeesImport;
use App\Models\Branch;
use App\Models\Contract;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Document;
use App\Models\Employee;
use App\Models\EmployeeDocument;
use App\Models\ExperienceCertificate;
use App\Models\FamilyMember;
use App\Models\JoiningLetter;
use App\Models\LoginDetail;
use App\Models\NOC;
use App\Models\PaySlip;
use App\Models\Plan;
use App\Models\Termination;
use App\Models\User;
use App\Models\Utility;

// Relasi cabang tambahan
use App\Models\EmployeeBranchRelation;
use App\Models\BrandEmployeePrefix;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class EmployeeController extends Controller
{
    /* =========================================================================
     |  UTIL FRONTEND CODE
     |  - Ambil prefix dari settings.id=27
     |  - Susun kode: PREFIX + pad5(urutan)
     |  - Resequence seluruh karyawan berdasarkan company_doj ASC, id ASC
     * ========================================================================= */

    /** Ambil prefix untuk id_emplloye_frontend dari tabel settings (id = 27). */
    protected function frontendPrefix(): string
    {
        // Jika tidak ada, kembalikan string kosong agar aman.
        return (string) DB::table('settings')->where('id', 27)->value('value');
    }

    /** Susun kode FRONTEND: PREFIX + 5 digit (e.g. DSIH00001). */
    protected function composeFrontendCode(int $seq): string
    {
        $prefix = $this->frontendPrefix();
        $num    = str_pad((string) $seq, 5, '0', STR_PAD_LEFT);
        return $prefix . $num;
    }

    /**
     * Resequence seluruh karyawan milik creator saat ini berdasarkan:
     * 1) company_doj ASC (NULL terakhir),
     * 2) id ASC (penentu stabil),
     * Lalu set kolom id_emplloye_frontend = PREFIX + pad5(counter)
     */
    protected function resequenceFrontendCodes(): void
    {
        $creatorId = \Auth::user()->creatorId();

        // Ambil semua karyawan perusahaan ini dengan urutan yang diinginkan
        $employees = Employee::where('created_by', $creatorId)
            ->orderByRaw('CASE WHEN company_doj IS NULL THEN 1 ELSE 0 END ASC')
            ->orderBy('company_doj', 'asc')
            ->orderBy('id', 'asc')
            ->get(['id', 'created_by', 'company_doj', 'id_emplloye_frontend']);

        $i = 1;
        $updates = [];
        foreach ($employees as $emp) {
            $newCode = $this->composeFrontendCode($i);
            if ($emp->id_emplloye_frontend !== $newCode) {
                $updates[] = ['id' => $emp->id, 'id_emplloye_frontend' => $newCode];
            }
            $i++;
        }

        // Batch update (minimalkan query)
        foreach ($updates as $u) {
            Employee::where('id', $u['id'])->update(['id_emplloye_frontend' => $u['id_emplloye_frontend']]);
        }
    }

    /* =========================================================================
     |  KODE LAMA + PENYESUAIAN MINOR
     * ========================================================================= */

   public function index()
{
    if (!\Auth::user()->can('Manage Employee')) {
        return redirect()->back()->with('error', __('Permission denied.'));
    }

    // kolom yang kita butuhkan saja (lebih ringan)
    $columns = [
        'id','user_id','employee_id','id_emplloye_frontend','name','email',
        'branch_id','department_id','designation_id','company_doj','created_by'
    ];

    if (Auth::user()->type == 'employee') {
        // 1 orang: tidak perlu urut khusus
        $employees = Employee::where('user_id', Auth::user()->id)
            ->with(['branch','department','designation','user','resignation'])
            ->get($columns);
    } else {
        // Urut ASC sesuai urutan #DSIH00001, #DSIH00002, ...
        // NULL/empty ditaruh di bawah.
        $employees = Employee::where('created_by', \Auth::user()->creatorId())
            ->with(['branch','department','designation','user','resignation'])
            ->orderByRaw("CASE WHEN id_emplloye_frontend IS NULL OR id_emplloye_frontend = '' THEN 1 ELSE 0 END ASC")
            ->orderByRaw("CAST(SUBSTRING(id_emplloye_frontend, -5) AS UNSIGNED) ASC")
            ->get($columns);
    }

    return view('employee.index', compact('employees'));
}


    public function create()
    {
        if (!\Auth::user()->can('Create Employee')) {
            return redirect()->back()->with('error', __('Permission denied.'));
        }

        $company_settings = Utility::settings();
        $documents        = Document::where('created_by', \Auth::user()->creatorId())->get();
        $branches         = Branch::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $departments      = Department::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $designations     = Designation::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $employees        = User::where('created_by', \Auth::user()->creatorId())->get();
        $employeesId      = \Auth::user()->employeeIdFormat($this->employeeNumber());

        return view('employee.create', compact(
            'employees',
            'employeesId',
            'departments',
            'designations',
            'documents',
            'branches',
            'company_settings'
        ));
    }

    public function store(Request $request)
    {
        if (!\Auth::user()->can('Create Employee')) {
            return redirect()->back()->with('error', __('Permission denied.'));
        }

        $rules = [
            'name'           => 'required|string|max:191',
            'dob'            => 'required|date',
            'gender'         => 'required|string',
            'phone'          => 'required|string|max:20',
            'address'        => 'required|string',
            'email'          => 'required|email|unique:users,email',
            'password'       => 'required|string|min:6',
            'branch_id'      => 'required|integer',
            'department_id'  => 'required|integer',
            'designation_id' => 'required|integer',
            'document.*'     => 'nullable|file|max:5120',
            'personal_email' => 'nullable|email|unique:employees,personal_email',
            'nik'            => 'nullable|digits:16|unique:employees,nik',
            'pob'            => 'nullable|string',
            'education'      => 'nullable|string',
            'religion'       => 'nullable|string',
            'nationality'    => 'nullable|string',

            // relasi cabang tambahan (opsional)
            'brand_details'                  => 'nullable|array',
            'brand_details.*.brand_id'       => 'nullable|integer',
            'brand_details.*.department_id'  => 'nullable|integer',
            'brand_details.*.designation_id' => 'nullable|integer',
            'brand_details.*.code'           => 'nullable|string',
            'brand_details.*.order'          => 'nullable|integer',
            'brand_details.*.join_date'      => 'nullable|date',
        ];
        $rules['biometric_emp_id'] = [
            'nullable',
            Rule::unique('employees')->where(fn($q) => $q->where('created_by', Auth::user()->creatorId())),
        ];

        $validator = \Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect()->back()->withInput()->with('error', $validator->getMessageBag()->first());
        }

        // cek kuota plan
        $objUser        = User::find(\Auth::user()->creatorId());
        $total_employee = $objUser->countEmployees();
        $plan           = Plan::find($objUser->plan);
        if (!($total_employee < ($plan->max_employees ?? 0) || ($plan->max_employees ?? 0) == -1)) {
            return redirect()->back()->with('error', __('Your employee limit is over, Please upgrade plan.'));
        }

        // pre-check storage
        if ($request->hasFile('document')) {
            foreach ($request->file('document') as $file) {
                if (!$file) continue;
                $size   = $file->getSize();
                $result = Utility::updateStorageLimit(\Auth::user()->creatorId(), $size);
                if ($result != 1) {
                    return redirect()->back()->with('error', $result);
                }
            }
        }

        $default_language = DB::table('settings')
            ->where('name', 'default_language')
            ->where('created_by', \Auth::user()->creatorId())
            ->value('value') ?? 'en';

        DB::beginTransaction();

        try {
            // User
            $user = User::create([
                'name'              => $request->name,
                'email'             => $request->email,
                'password'          => Hash::make($request->password),
                'type'              => 'employee',
                'lang'              => $default_language,
                'created_by'        => \Auth::user()->creatorId(),
                'email_verified_at' => now(),
            ]);
            $user->assignRole('Employee');

            // Employee (tanpa isi id_emplloye_frontend dulu — akan diisi setelah resequence)
            $employee = Employee::create([
                'user_id'            => $user->id,
                'name'               => $request->name,
                'dob'                => $request->dob,
                'gender'             => $request->gender,
                'phone'              => $request->phone,
                'office_phone'       => $request->office_phone,
                'domicile_address'   => $request->domicile_address,
                'address'            => $request->address,
                'email'              => $request->email,
                'password'           => Hash::make($request->password),
                'employee_id'        => $this->employeeNumber(),
                'branch_id'          => $request->branch_id,
                'department_id'      => $request->department_id,
                'designation_id'     => $request->designation_id,
                'company_doj'        => $request->company_doj,
                'documents'          => $request->document ? implode(',', array_keys($request->document)) : null,
                'account_holder_name'=> $request->account_holder_name,
                'account_number'     => $request->account_number,
                'bank_name'          => $request->bank_name,
                'instagram'          => $request->instagram,
                'tiktok'             => $request->tiktok,
                'facebook'           => $request->facebook,
                'personal_email'     => $request->personal_email,
                'nik'                => $request->nik,
                'pob'                => $request->pob,
                'education'          => $request->education,
                'religion'           => $request->religion,
                'nationality'        => $request->nationality,
                'created_by'         => \Auth::user()->creatorId(),
            ]);

            // Upload dokumen
            if ($request->hasFile('document')) {
                foreach ($request->file('document') as $docId => $file) {
                    if (!$file) continue;

                    $docMeta  = Document::find($docId);
                    $baseName = Str::slug($docMeta->name ?? 'dokumen', '-');
                    $ext      = strtolower($file->getClientOriginalExtension());
                    $fileName = "{$baseName}-{$employee->employee_id}.{$ext}";
                    $dir      = 'uploads/document';

                    Storage::disk('public')->delete($dir.'/'.$fileName);
                    Storage::disk('public')->putFileAs($dir, $file, $fileName);

                    EmployeeDocument::create([
                        'employee_id'    => $employee->employee_id,
                        'document_id'    => $docId,
                        'document_value' => $fileName,
                        'created_by'     => \Auth::user()->creatorId(),
                    ]);
                }
            }

            // Simpan cabang tambahan (brand_details) — termasuk join_date
            $this->storeBranchRelationsFromRequest($employee, $request);

            /* ====== Resequence FRONTEND CODE ======
             * Setelah karyawan baru dibuat (dengan company_doj apapun),
             * hitung ulang seluruh kode agar urutannya sesuai tanggal bergabung.
             */
            $this->resequenceFrontendCodes();

            // Notifikasi (opsional)
            $settings = Utility::settings();
            if (!empty($settings['new_employee']) && $settings['new_employee'] == 1) {
                $department  = Department::find($request->department_id);
                $branch      = Branch::find($request->branch_id);
                $designation = Designation::find($request->designation_id);

                $uArr = [
                    'employee_email'    => $user->email,
                    'employee_password' => $request->password,
                    'employee_name'     => $request->name,
                    'employee_branch'   => $branch->name ?? '',
                    'department_id'     => $department->name ?? '',
                    'designation_id'    => $designation->name ?? '',
                ];

                $resp = Utility::sendEmailTemplate('new_employee', [$user->id => $user->email], $uArr);
                DB::commit();

                return redirect()->route('employee.index')->with(
                    'success',
                    __('Employee successfully created.')
                    . ((!empty($resp) && $resp['is_success'] == false && !empty($resp['error']))
                        ? '<br><span class="text-danger">'.$resp['error'].'</span>' : '')
                );
            }

            DB::commit();
            return redirect()->route('employee.index')->with('success', __('Employee successfully created.'));
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    /** Normalisasi tanggal ke Y-m-d (null-safe). */
    protected function normalizeDate($value): ?string
    {
        if (empty($value)) return null;
        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Simpan baris cabang tambahan dari request create.
     * Input: brand_details[][brand_id, department_id, designation_id, code, order, join_date]
     */
    protected function storeBranchRelationsFromRequest(Employee $employee, Request $request): void
    {
        $rows = collect($request->input('brand_details', []))
            ->filter(fn($r) => !empty($r['brand_id']));

        if ($rows->isEmpty()) return;

        $creatorId = \Auth::user()->creatorId();

        foreach ($rows as $row) {
            $branchId      = (int)($row['brand_id'] ?? 0);
            $departmentId  = $row['department_id'] !== '' ? (int)$row['department_id'] : null;
            $designationId = $row['designation_id'] !== '' ? (int)$row['designation_id'] : null;

            // tanggal bergabung per cabang
            $joinDate = $this->normalizeDate($row['join_date'] ?? null);

            $prefix = trim((string)($row['code'] ?? ''));
            if ($prefix === '') {
                $prefix = (string) BrandEmployeePrefix::where('created_by', $creatorId)
                    ->where('brand_id', $branchId)
                    ->value('employee_prefix');
            }
            $prefix = $prefix ?? '';

            $seq = isset($row['order']) && $row['order'] !== '' ? (int)$row['order'] : null;
            if ($seq === null) {
                $seq = $this->nextOrderForBrand($branchId, $creatorId);
            }

            $employeeBrandId = $this->composeEmployeeBrandId($prefix, $seq);

            // cegah duplikasi cabang untuk employee ini
            $exists = EmployeeBranchRelation::where('employee_id', $employee->id)
                ->where('branch_id', $branchId)
                ->exists();
            if ($exists) {
                continue;
            }

            // hindari bentrok ID di cabang tsb
            $collision = EmployeeBranchRelation::where('branch_id', $branchId)
                ->where('employee_brand_id', $employeeBrandId)
                ->exists();
            if ($collision) {
                $seq = $this->nextOrderForBrand($branchId, $creatorId);
                $employeeBrandId = $this->composeEmployeeBrandId($prefix, $seq);
            }

            EmployeeBranchRelation::create([
                'employee_id'       => $employee->id,
                'branch_id'         => $branchId,
                'department_id'     => $departmentId,
                'designation_id'    => $designationId,
                'code'              => $prefix,
                'seq_order'         => $seq,
                'employee_brand_id' => $employeeBrandId,
                'join_date'         => $joinDate,
                'created_by'        => $creatorId,
            ]);
        }
    }

    /**
     * Sinkronisasi cabang tambahan saat EDIT.
     */
    protected function syncBranchRelationsFromRequest(Employee $employee, Request $request): void
    {
        $posted = collect($request->input('brand_details', []))
            ->filter(fn($r) => !empty($r['brand_id']))
            ->mapWithKeys(function ($r) {
                $bid = (int)$r['brand_id'];
                return [$bid => $r];
            });

        $creatorId = \Auth::user()->creatorId();

        // existing by branch_id
        $existing = EmployeeBranchRelation::where('employee_id', $employee->id)
            ->get()
            ->keyBy('branch_id');

        // DELETE yang tidak ada di post
        $branchIdsPosted = $posted->keys()->all();
        EmployeeBranchRelation::where('employee_id', $employee->id)
            ->when(!empty($branchIdsPosted), fn($q) => $q->whereNotIn('branch_id', $branchIdsPosted))
            ->delete();

        // UPSERT
        foreach ($posted as $branchId => $row) {
            $departmentId  = $row['department_id'] !== '' ? (int)$row['department_id'] : null;
            $designationId = $row['designation_id'] !== '' ? (int)$row['designation_id'] : null;
            $joinDate      = $this->normalizeDate($row['join_date'] ?? null);

            $prefix = trim((string)($row['code'] ?? ''));
            if ($prefix === '') {
                $prefix = (string) BrandEmployeePrefix::where('created_by', $creatorId)
                    ->where('brand_id', $branchId)
                    ->value('employee_prefix');
            }
            $prefix = $prefix ?? '';

            $seq = isset($row['order']) && $row['order'] !== '' ? (int)$row['order'] : null;
            if ($seq === null) {
                $seq = $this->nextOrderForBrand($branchId, $creatorId);
            }

            $employeeBrandId = $this->composeEmployeeBrandId($prefix, $seq);

            if ($existing->has($branchId)) {
                // UPDATE
                $rel = $existing[$branchId];

                // Jika employee_brand_id bentrok di cabang tsb, ambil nomor urut berikutnya
                $collision = EmployeeBranchRelation::where('branch_id', $branchId)
                    ->where('employee_brand_id', $employeeBrandId)
                    ->where('id', '!=', $rel->id)
                    ->exists();
                if ($collision) {
                    $seq = $this->nextOrderForBrand($branchId, $creatorId);
                    $employeeBrandId = $this->composeEmployeeBrandId($prefix, $seq);
                }

                $rel->update([
                    'department_id'     => $departmentId,
                    'designation_id'    => $designationId,
                    'code'              => $prefix,
                    'seq_order'         => $seq,
                    'employee_brand_id' => $employeeBrandId,
                    'join_date'         => $joinDate,
                ]);
            } else {
                // INSERT
                $collision = EmployeeBranchRelation::where('branch_id', $branchId)
                    ->where('employee_brand_id', $employeeBrandId)
                    ->exists();
                if ($collision) {
                    $seq = $this->nextOrderForBrand($branchId, $creatorId);
                    $employeeBrandId = $this->composeEmployeeBrandId($prefix, $seq);
                }

                EmployeeBranchRelation::create([
                    'employee_id'       => $employee->id,
                    'branch_id'         => $branchId,
                    'department_id'     => $departmentId,
                    'designation_id'    => $designationId,
                    'code'              => $prefix,
                    'seq_order'         => $seq,
                    'employee_brand_id' => $employeeBrandId,
                    'join_date'         => $joinDate,
                    'created_by'        => $creatorId,
                ]);
            }
        }
    }

    /** Ambil urutan berikutnya per cabang (kolom seq_order) */
    protected function nextOrderForBrand(int $brandId, int $creatorId): int
    {
        $max = EmployeeBranchRelation::where('branch_id', $brandId)
            ->where('created_by', $creatorId)
            ->max('seq_order');

        return (int)$max + 1;
    }

    /** Susun ID karyawan per cabang: CODE + pad3(sequence) */
    protected function composeEmployeeBrandId(string $prefix, int $sequence): string
    {
        $seq = str_pad((string)$sequence, 3, '0', STR_PAD_LEFT);
        return trim($prefix) . $seq;
    }

    public function storeFamilyMember(Request $request)
    {
        $request->validate([
            'employee_id'       => 'required|exists:employees,id',
            'relationship_type' => 'required|string|max:191',
            'name'              => 'required|string|max:191',
            'address'           => 'nullable|string',
            'phone_number'      => 'nullable|string|max:20',
        ]);

        FamilyMember::create([
            'employee_id'       => $request->employee_id,
            'relationship_type' => $request->relationship_type,
            'name'              => $request->name,
            'address'           => $request->address,
            'phone_number'      => $request->phone_number,
        ]);

        return redirect()->back()->with('success', 'Data keluarga berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $id = Crypt::decrypt($id);

        if (!\Auth::user()->can('Edit Employee')) {
            return redirect()->back()->with('error', __('Permission denied.'));
        }

        $documents    = Document::where('created_by', \Auth::user()->creatorId())->get();
        $branches     = Branch::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $departments  = Department::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $designations = Designation::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');

        $employee = Employee::with([
            'branchRelations.department',
            'branchRelations.designation',
            'familyMembers'
        ])->findOrFail($id);

        $employeesId  = \Auth::user()->employeeIdFormat($employee->employee_id);

        return view('employee.edit', compact(
            'employee',
            'employeesId',
            'branches',
            'departments',
            'designations',
            'documents'
        ));
    }

    public function update(Request $request, $id)
    {
        if (!\Auth::user()->can('Edit Employee')) {
            return redirect()->back()->with('error', __('Permission denied.'));
        }

        $employee = Employee::findOrFail($id);

        $rules = [
            'name'    => 'required',
            'dob'     => 'required|date',
            'gender'  => 'required',
            'phone'   => 'required',
            'address' => 'required',

            // relasi (opsional)
            'brand_details'                  => 'nullable|array',
            'brand_details.*.brand_id'       => 'nullable|integer',
            'brand_details.*.department_id'  => 'nullable|integer',
            'brand_details.*.designation_id' => 'nullable|integer',
            'brand_details.*.code'           => 'nullable|string',
            'brand_details.*.order'          => 'nullable|integer',
            'brand_details.*.join_date'      => 'nullable|date',
        ];

        if ($request->has('biometric_emp_id') && $employee->biometric_emp_id != $request->biometric_emp_id) {
            $rules['biometric_emp_id'] = [
                'required',
                Rule::unique('employees')->where(fn($q) => $q->where('created_by', Auth::user()->creatorId())),
            ];
        }

        $validator = \Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect()->back()->with('error', $validator->getMessageBag()->first());
        }

        DB::beginTransaction();

        try {
            $oldJoin = $employee->company_doj; // untuk deteksi perubahan tanggal gabung

            // Upload dokumen (opsional)
            if ($request->hasFile('document')) {
                foreach ($request->file('document') as $docId => $uploadedFile) {
                    if (!$uploadedFile) continue;

                    $image_size = $uploadedFile->getSize();
                    $result = Utility::updateStorageLimit(\Auth::user()->creatorId(), $image_size);
                    if ($result != 1) {
                        DB::rollBack();
                        return redirect()->back()->with('error', $result);
                    }

                    $docMeta   = Document::find($docId);
                    $baseName  = $docMeta ? Str::slug($docMeta->name, '-') : 'dokumen';
                    $extension = strtolower($uploadedFile->getClientOriginalExtension());
                    $fileName  = "{$baseName}-{$employee->employee_id}.{$extension}";
                    $dir       = 'uploads/document/';

                    $employee_document = EmployeeDocument::where('employee_id', $employee->employee_id)
                        ->where('document_id', $docId)
                        ->first();

                    if ($employee_document && $employee_document->document_value) {
                        Storage::disk('public')->delete($dir . $employee_document->document_value);
                    }

                    $path = Utility::upload_coustom_file(
                        $request,
                        'document',
                        $fileName,
                        $dir,
                        $docId,
                        []
                    );

                    if (!(isset($path['flag']) && $path['flag'] == 1)) {
                        DB::rollBack();
                        return redirect()->back()->with('error', __($path['msg'] ?? 'Upload failed'));
                    }

                    if ($employee_document) {
                        $employee_document->document_value = $fileName;
                        $employee_document->save();
                    } else {
                        EmployeeDocument::create([
                            'employee_id'    => $employee->employee_id,
                            'document_id'    => $docId,
                            'document_value' => $fileName,
                            'created_by'     => \Auth::user()->creatorId(),
                        ]);
                    }
                }
            }

            // Update data utama (kecuali dokumen)
            $employee->fill($request->except('document'))->save();

            // Sinkron list dokumen pada kolom employees.documents
            $existingDocIds = EmployeeDocument::where('employee_id', $employee->employee_id)
                ->pluck('document_id')->toArray();
            $employee->documents = !empty($existingDocIds) ? implode(',', $existingDocIds) : null;
            $employee->save();

            // Sinkron cabang tambahan pada halaman Edit — termasuk join_date
            if ($request->has('brand_details')) {
                $this->syncBranchRelationsFromRequest($employee, $request);
            }

            // Jika tanggal bergabung perusahaan berubah, resequence ulang.
            if ($oldJoin != $employee->company_doj) {
                $this->resequenceFrontendCodes();
            }

            DB::commit();

            if ($request->salary) {
                return redirect()->route('setsalary.index')->with('success', 'Employee successfully updated.');
            }

            if (\Auth::user()->type != 'employee') {
                return redirect()->route('employee.index')->with('success', __('Employee successfully updated.'));
            }

            return redirect()
                ->route('employee.show', Crypt::encrypt($employee->id))
                ->with('success', __('Employee successfully updated.'));

        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        if (!Auth::user()->can('Delete Employee')) {
            return redirect()->back()->with('error', __('Permission denied.'));
        }

        $employee         = Employee::findOrFail($id);
        $user             = User::find($employee->user_id);
        $emp_documents    = EmployeeDocument::where('employee_id', $employee->employee_id)->get();
        $contractEmployee = Contract::where('employee_name', $employee->user_id)->get();
        $payslips         = PaySlip::where('employee_id', $id)->get();

        DB::beginTransaction();

        try {
            EmployeeBranchRelation::where('employee_id', $employee->id)->delete();

            $employee->delete();
            if ($user) $user->delete();

            foreach ($contractEmployee as $contractdelete) $contractdelete->delete();
            foreach ($payslips as $payslip) $payslip->delete();

            foreach ($emp_documents as $emp_document) {
                if (!empty($emp_document->document_value)) {
                    $file_path = 'uploads/document/' . $emp_document->document_value;
                    Utility::changeStorageLimit(\Auth::user()->creatorId(), $file_path);
                    Storage::disk('public')->delete($file_path);
                }
                $emp_document->delete();
            }

            // Setelah hapus, resequence agar kode tetap rapih.
            $this->resequenceFrontendCodes();

            DB::commit();
            return redirect()->route('employee.index')->with('success', 'Employee successfully deleted.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function show($id)
    {
        if (!\Auth::user()->can('Show Employee')) {
            return redirect()->back()->with('error', __('Permission denied.'));
        }

        try {
            $empId = Crypt::decrypt($id);
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', __('Employee not avaliable'));
        }

        $documents    = Document::where('created_by', \Auth::user()->creatorId())->get();
        $branches     = Branch::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $departments  = Department::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $designations = Designation::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');

        $employee     = Employee::with(['familyMembers', 'branchRelations'])->find($empId);
        $employeesId  = \Auth::user()->employeeIdFormat($employee->employee_id);

        return view('employee.show', compact('employee', 'employeesId', 'branches', 'departments', 'designations', 'documents'));
    }

    public function employeeNumber()
    {
        $latest = Employee::where('created_by', \Auth::user()->creatorId())->latest('id')->first();
        return $latest ? ($latest->id + 1) : 1;
    }

    public function export()
    {
        $name = 'employee_' . date('Y-m-d i:h:s');
        return Excel::download(new EmployeesExport(), $name . '.xlsx');
    }

    public function importFile()
    {
        return view('employee.import');
    }

    public function import(Request $request)
    {
        $rules = ['file' => 'required|mimes:csv,txt'];
        $validator = \Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect()->back()->with('error', $validator->getMessageBag()->first());
        }

        $employees = (new EmployeesImport())->toArray(request()->file('file'))[0];
        $totalCustomer = count($employees) - 1;
        $errorArray    = [];

        for ($i = 1; $i <= count($employees) - 1; $i++) {
            $employee = $employees[$i];
            $employeeByEmail = Employee::where('email', $employee[5])->first();
            $userByEmail     = User::where('email', $employee[5])->first();

            if (!empty($employeeByEmail) && !empty($userByEmail)) {
                $employeeData = $employeeByEmail;
            } else {
                $user = new User();
                $user->name              = $employee[0];
                $user->email             = $employee[5];
                $user->password          = Hash::make($employee[6]);
                $user->type              = 'employee';
                $user->lang              = 'en';
                $user->created_by        = \Auth::user()->creatorId();
                $user->email_verified_at = date("Y-m-d H:i:s");
                $user->save();
                $user->assignRole('Employee');

                $employeeData = new Employee();
                $employeeData->employee_id = $this->employeeNumber();
                $employeeData->user_id     = $user->id;
            }

            $employeeData->name                 = $employee[0];
            $employeeData->dob                  = $employee[1];
            $employeeData->gender               = $employee[2];
            $employeeData->phone                = $employee[3];
            $employeeData->address              = $employee[4];
            $employeeData->email                = $employee[5];
            $employeeData->password             = Hash::make($employee[6]);
            $employeeData->employee_id          = $this->employeeNumber();
            $employeeData->branch_id            = $employee[8];
            $employeeData->department_id        = $employee[9];
            $employeeData->designation_id       = $employee[10];
            $employeeData->company_doj          = $employee[11];
            $employeeData->account_holder_name  = $employee[12];
            $employeeData->account_number       = $employee[13];
            $employeeData->bank_name            = $employee[14];
            $employeeData->bank_identifier_code = $employee[15];
            $employeeData->branch_location      = $employee[16];
            $employeeData->tax_payer_id         = $employee[17];
            $employeeData->created_by           = \Auth::user()->creatorId();

            if (empty($employeeData)) {
                $errorArray[] = $employeeData;
            } else {
                $employeeData->save();
            }
        }

        // Setelah import, rapikan kode frontend
        $this->resequenceFrontendCodes();

        if (empty($errorArray)) {
            return redirect()->back()->with('success', __('Record successfully imported'));
        }

        $errorRecord = [];
        foreach ($errorArray as $errorData) {
            $errorRecord[] = implode(',', $errorData);
        }
        \Session::put('errorArray', $errorRecord);

        return redirect()->back()->with('error', count($errorArray) . ' ' . __('Record imported fail out of' . ' ' . $totalCustomer . ' ' . 'record'));
    }

    public function profile(Request $request)
    {
        if (!\Auth::user()->can('Manage Employee Profile')) {
            return redirect()->back()->with('error', __('Permission denied.'));
        }

        $employees = Employee::where('created_by', \Auth::user()->creatorId())
            ->with(['designation', 'user']);

        if (!empty($request->branch)) $employees->where('branch_id', $request->branch);
        if (!empty($request->department)) $employees->where('department_id', $request->department);
        if (!empty($request->designation)) $employees->where('designation_id', $request->designation);

        $employees   = $employees->get();
        $brances     = Branch::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $departments = Department::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $designations= Designation::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');

        $brances->prepend('All', '');
        $departments->prepend('All', '');
        $designations->prepend('All', '');

        return view('employee.profile', compact('employees', 'departments', 'designations', 'brances'));
    }

    public function profileShow($id)
    {
        if (!\Auth::user()->can('Show Employee Profile')) {
            return redirect()->back()->with('error', __('Permission denied.'));
        }

        $empId        = Crypt::decrypt($id);
        $documents    = Document::where('created_by', \Auth::user()->creatorId())->get();
        $branches     = Branch::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $departments  = Department::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $designations = Designation::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $employee     = Employee::with(['familyMembers', 'branchRelations'])->find($empId) ?: Employee::where('user_id', $empId)->first();

        $employeesId  = \Auth::user()->employeeIdFormat($employee->employee_id);

        return view('employee.show', compact('employee', 'employeesId', 'branches', 'departments', 'designations', 'documents'));
    }

    public function lastLogin(Request $request)
    {
        $users = User::where('created_by', \Auth::user()->creatorId())->get();

        $time = date_create($request->month);
        $firstDayofMOnth = (date_format($time, 'Y-m-d'));
        $lastDayofMonth  = \Carbon\Carbon::parse($request->month)->endOfMonth()->toDateString();
        $objUser = \Auth::user();

        $usersList = User::where('created_by', $objUser->creatorId())
            ->whereNotIn('type', ['super admin', 'company'])
            ->get()->pluck('name', 'id');
        $usersList->prepend('All', '');

        if ($request->month == null) {
            $userdetails = DB::table('login_details')
                ->join('users', 'login_details.user_id', '=', 'users.id')
                ->select(DB::raw('login_details.*, users.id as user_id , users.name as user_name , users.email as user_email ,users.type as user_type'))
                ->where(['login_details.created_by' => \Auth::user()->creatorId()])
                ->whereMonth('date', date('m'))
                ->whereYear('date', date('Y'));
        } else {
            $userdetails = DB::table('login_details')
                ->join('users', 'login_details.user_id', '=', 'users.id')
                ->select(DB::raw('login_details.*, users.id as user_id , users.name as user_name , users.email as user_email ,users.type as user_type'))
                ->where(['login_details.created_by' => \Auth::user()->creatorId()]);
        }

        if (!empty($request->month)) {
            $userdetails->where('date', '>=', $firstDayofMOnth);
            $userdetails->where('date', '<=', $lastDayofMonth);
        }
        if (!empty($request->employee)) {
            $userdetails->where(['user_id'  => $request->employee]);
        }
        $userdetails = $userdetails->get();

        return view('employee.lastLogin', compact('users', 'usersList', 'userdetails'));
    }

    public function employeeJson(Request $request)
    {
        $employees = Employee::where('branch_id', $request->branch)->get()->pluck('name', 'id')->toArray();
        return response()->json($employees);
    }

    public function joiningletterPdf($id)
    {
        $users = \Auth::user();
        $currantLang = $users->currentLanguage();
        $joiningletter = JoiningLetter::where('lang', $currantLang)->where('created_by', \Auth::user()->creatorId())->first();
        $date = date('Y-m-d');
        $employees = Employee::where('id', $id)->where('created_by', \Auth::user()->creatorId())->first();
        $settings = Utility::settings();
        $secs = strtotime($settings['company_start_time']) - strtotime("00:00");
        $result = date("H:i", strtotime($settings['company_end_time']) - $secs);
        $obj = [
            'date' =>  \Auth::user()->dateFormat($date),
            'app_name' => env('APP_NAME'),
            'employee_name' => $employees->name,
            'address' => !empty($employees->address) ? $employees->address : '',
            'designation' => !empty($employees->designation->name) ? $employees->designation->name : '',
            'start_date' => !empty($employees->company_doj) ? $employees->company_doj : '',
            'branch' => !empty($employees->Branch->name) ? $employees->Branch->name : '',
            'start_time' => !empty($settings['company_start_time']) ? $settings['company_start_time'] : '',
            'end_time' => !empty($settings['company_end_time']) ? $settings['company_end_time'] : '',
            'total_hours' => $result,
        ];

        $joiningletter->content = JoiningLetter::replaceVariable($joiningletter->content, $obj);
        return view('employee.template.joiningletterpdf', compact('joiningletter', 'employees'));
    }

    public function joiningletterDoc($id)
    {
        $users = \Auth::user();
        $currantLang = $users->currentLanguage();
        $joiningletter = JoiningLetter::where('lang', $currantLang)->where('created_by', \Auth::user()->creatorId())->first();
        $date = date('Y-m-d');
        $employees = Employee::where('id', $id)->where('created_by', \Auth::user()->creatorId())->first();
        $settings = Utility::settings();
        $secs = strtotime($settings['company_start_time']) - strtotime("00:00");
        $result = date("H:i", strtotime($settings['company_end_time']) - $secs);

        $obj = [
            'date' =>  \Auth::user()->dateFormat($date),
            'app_name' => env('APP_NAME'),
            'employee_name' => $employees->name,
            'address' => !empty($employees->address) ? $employees->address : '',
            'designation' => !empty($employees->designation->name) ? $employees->designation->name : '',
            'start_date' => !empty($employees->company_doj) ? $employees->company_doj : '',
            'branch' => !empty($employees->Branch->name) ? $employees->Branch->name : '',
            'start_time' => !empty($settings['company_start_time']) ? $settings['company_start_time'] : '',
            'end_time' => !empty($settings['company_end_time']) ? $settings['company_end_time'] : '',
            'total_hours' => $result,
        ];
        $joiningletter->content = JoiningLetter::replaceVariable($joiningletter->content, $obj);
        return view('employee.template.joiningletterdocx', compact('joiningletter', 'employees'));
    }

    public function ExpCertificatePdf($id)
    {
        $currantLang = \Cookie::get('LANGUAGE') ?? 'en';
        $termination = Termination::where('employee_id', $id)->where('created_by', \Auth::user()->creatorId())->first();
        $experience_certificate = ExperienceCertificate::where('lang', $currantLang)->where('created_by', \Auth::user()->creatorId())->first();
        $date = date('Y-m-d');
        $employees = Employee::where('id', $id)->where('created_by', \Auth::user()->creatorId())->first();
        $settings = Utility::settings();
        $secs = strtotime($settings['company_start_time']) - strtotime("00:00");
        $result = date("H:i", strtotime($settings['company_end_time']) - $secs);
        $date1 = date_create($employees->company_doj);
        $date2 = date_create($employees->termination_date);
        $diff  = date_diff($date1, $date2);
        $duration = $diff->format("%a days");

        if (empty($termination->termination_date)) {
            return redirect()->back()->with('error', __('Termination date is required.'));
        }

        $obj = [
            'date' =>  \Auth::user()->dateFormat($date),
            'app_name' => env('APP_NAME'),
            'employee_name' => $employees->name,
            'payroll' => !empty($employees->salaryType->name) ? $employees->salaryType->name : '',
            'duration' => $duration,
            'designation' => !empty($employees->designation->name) ? $employees->designation->name : '',
        ];

        $experience_certificate->content = ExperienceCertificate::replaceVariable($experience_certificate->content, $obj);
        return view('employee.template.ExpCertificatepdf', compact('experience_certificate', 'employees'));
    }

    public function ExpCertificateDoc($id)
    {
        $currantLang = \Cookie::get('LANGUAGE') ?? 'en';
        $termination = Termination::where('employee_id', $id)->where('created_by', \Auth::user()->creatorId())->first();
        $experience_certificate = ExperienceCertificate::where('lang', $currantLang)->where('created_by', \Auth::user()->creatorId())->first();
        $date = date('Y-m-d');
        $employees = Employee::where('id', $id)->where('created_by', \Auth::user()->creatorId())->first();
        $settings = Utility::settings();
        $secs = strtotime($settings['company_start_time']) - strtotime("00:00");
        $result = date("H:i", strtotime($settings['company_end_time']) - $secs);
        $date1 = date_create($employees->company_doj);
        $date2 = date_create($employees->termination_date);
        $diff  = date_diff($date1, $date2);
        $duration = $diff->format("%a days");

        if (empty($termination->termination_date)) {
            return redirect()->back()->with('error', __('Termination date is required.'));
        }

        $obj = [
            'date' =>  \Auth::user()->dateFormat($date),
            'app_name' => env('APP_NAME'),
            'employee_name' => $employees->name,
            'payroll' => !empty($employees->salaryType->name) ? $employees->salaryType->name : '',
            'duration' => $duration,
            'designation' => !empty($employees->designation->name) ? $employees->designation->name : '',
        ];

        $experience_certificate->content = ExperienceCertificate::replaceVariable($experience_certificate->content, $obj);
        return view('employee.template.ExpCertificatedocx', compact('experience_certificate', 'employees'));
    }

    public function NocPdf($id)
    {
        $users = \Auth::user();
        $currantLang = $users->currentLanguage();
        $noc_certificate = NOC::where('lang', $currantLang)->where('created_by', \Auth::user()->creatorId())->first();
        $date = date('Y-m-d');
        $employees = Employee::where('id', $id)->where('created_by', \Auth::user()->creatorId())->first();
        $settings = Utility::settings();
        $secs = strtotime($settings['company_start_time']) - strtotime("00:00");
        $result = date("H:i", strtotime($settings['company_end_time']) - $secs);

        $obj = [
            'date' =>  \Auth::user()->dateFormat($date),
            'employee_name' => $employees->name,
            'designation' => !empty($employees->designation->name) ? $employees->designation->name : '',
            'app_name' => env('APP_NAME'),
        ];

        $noc_certificate->content = NOC::replaceVariable($noc_certificate->content, $obj);
        return view('employee.template.Nocpdf', compact('noc_certificate', 'employees'));
    }

    public function NocDoc($id)
    {
        $users = \Auth::user();
        $currantLang = $users->currentLanguage();
        $noc_certificate = NOC::where('lang', $currantLang)->where('created_by', \Auth::user()->creatorId())->first();
        $date = date('Y-m-d');
        $employees = Employee::where('id', $id)->where('created_by', \Auth::user()->creatorId())->first();
        $settings = Utility::settings();
        $secs = strtotime($settings['company_start_time']) - strtotime("00:00");
        $result = date("H:i", strtotime($settings['company_end_time']) - $secs);

        $obj = [
            'date' =>  \Auth::user()->dateFormat($date),
            'employee_name' => $employees->name,
            'designation' => !empty($employees->designation->name) ? $employees->designation->name : '',
            'app_name' => env('APP_NAME'),
        ];

        $noc_certificate->content = NOC::replaceVariable($noc_certificate->content, $obj);
        return view('employee.template.Nocdocx', compact('noc_certificate', 'employees'));
    }

    public function getdepartment(Request $request)
    {
        if ($request->branch_id == 0) {
            $departments = Department::where('created_by', \Auth::user()->creatorId())
                ->get()->pluck('name', 'id')->toArray();
        } else {
            $departments = Department::where('created_by', \Auth::user()->creatorId())
                ->where('branch_id', $request->branch_id)
                ->get()->pluck('name', 'id')->toArray();
        }
        return response()->json($departments);
    }

    public function json(Request $request)
    {
        if ($request->department_id == 0) {
            $designations = Designation::where('created_by', \Auth::user()->creatorId())
                ->get()->pluck('name', 'id')->toArray();
        }
        $designations = Designation::where('department_id', $request->department_id)
            ->get()->pluck('name', 'id')->toArray();

        return response()->json($designations);
    }

    public function view($id)
    {
        $users = LoginDetail::find($id);
        return view('employee.user_log', compact('users'));
    }

    public function logindestroy($id)
    {
        LoginDetail::where('user_id', $id)->delete();
        return redirect()->back()->with('success', 'Employee successfully deleted.');
    }

    public function nextBrandSeq(Request $request)
    {
        $brandId = (int) $request->input('brand_id');
        $creator = \Auth::user()->creatorId();
        $next = $this->nextOrderForBrand($brandId, $creator);
        return response()->json(['next' => $next]);
    }
}
