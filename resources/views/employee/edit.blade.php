@extends('layouts.admin')

@section('page-title')
    {{ __('Edit Employee') }}
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Home') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ url('employee') }}">{{ __('Employee') }}</a></li>
    <li class="breadcrumb-item">{{ __('Edit Employee') }}</li>
@endsection

@section('content')
@php
    // $branches : Collection[id => name] dari controller
    $holdingId = \App\Models\Branch::where('created_by', \Auth::user()->creatorId())
                    ->where('name','Holding')->value('id');

    // Cabang utama = Holding saja
    $holdingOptions   = $holdingId ? $branches->only([$holdingId]) : collect();

    // Cabang relasi = semua kecuali Holding
    $relationBranches = $holdingId ? $branches->except([$holdingId]) : $branches;

    // Prefix per cabang relasi
    $branchPrefixes = \App\Models\BrandEmployeePrefix::where('created_by', \Auth::user()->creatorId())
        ->whereIn('brand_id', array_keys($relationBranches->toArray()))
        ->pluck('employee_prefix','brand_id');

    // Data awal cabang relasi karyawan untuk render tabel
    $initialRelations = $employee->branchRelations
        ->map(function($r) use ($relationBranches){
            return [
                'branch_id'        => (string)$r->branch_id,
                'branch_name'      => $relationBranches[$r->branch_id] ?? '',
                'department_id'    => $r->department_id,
                'department_name'  => optional($r->department)->name,
                'designation_id'   => $r->designation_id,
                'designation_name' => optional($r->designation)->name,
                'code'             => $r->code,
                'order'            => (int)$r->seq_order,
                'join_date'        => optional($r->join_date)->format('Y-m-d'),
            ];
        })
        ->values();
@endphp

<style>
    .cursor-pointer{cursor:pointer;}
    .action-icon{width:34px;height:34px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;}
    .action-wrap{display:flex;gap:.5rem;}
    #brandTable th,#brandTable td{vertical-align:middle;}
</style>

<div class="row">
    <div class="">
        <div class="">
            {{ Form::model($employee, ['route' => ['employee.update', $employee->id], 'method' => 'PUT', 'enctype' => 'multipart/form-data']) }}

            <div class="row">
                {{-- =================== PERSONAL =================== --}}
                <div class="col-md-6">
                    <div class="card em-card">
                        <div class="card-header"><h5>{{ __('Personal Detail') }}</h5></div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    {!! Form::label('name', __('Name'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
                                    {!! Form::text('name', null, ['class' => 'form-control','required']) !!}
                                </div>
                                <div class="form-group col-md-6">
                                    {!! Form::label('phone', __('Telepon Pribadi'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
                                    {!! Form::text('phone', null, ['class' => 'form-control','required']) !!}
                                </div>
                                <div class="form-group col-md-6">
                                    {!! Form::label('office_phone', __('Telepon Kantor'), ['class' => 'form-label']) !!}
                                    {!! Form::text('office_phone', null, ['class' => 'form-control']) !!}
                                </div>
                                <div class="form-group col-md-6">
                                    {!! Form::label('instagram', __('Instagram'), ['class' => 'form-label']) !!}
                                    {!! Form::text('instagram', null, ['class' => 'form-control']) !!}
                                </div>
                                <div class="form-group col-md-6">
                                    {!! Form::label('tiktok', __('Tiktok'), ['class' => 'form-label']) !!}
                                    {!! Form::text('tiktok', null, ['class' => 'form-control']) !!}
                                </div>
                                <div class="form-group col-md-6">
                                    {!! Form::label('facebook', __('Facebook'), ['class' => 'form-label']) !!}
                                    {!! Form::text('facebook', null, ['class' => 'form-control']) !!}
                                </div>
                                <div class="form-group col-md-12">
                                    {!! Form::label('domicile_address', __('Alamat Domisili'), ['class' => 'form-label']) !!}
                                    {!! Form::textarea('domicile_address', null, ['class' => 'form-control','rows'=>3]) !!}
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::label('dob', __('Date of Birth'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
                                        {!! Form::date('dob', $employee->dob, ['class' => 'form-control','required']) !!}
                                    </div>
                                </div>
                                <div class="col-md-6 ">
                                    <div class="form-group">
                                        {!! Form::label('gender', __('Gender'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
                                        <div class="d-flex radio-check">
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" id="g_male" value="Male" name="gender" class="form-check-input" {{ $employee->gender=='Male'?'checked':'' }} required>
                                                <label class="form-check-label" for="g_male">{{ __('Male') }}</label>
                                            </div>
                                            <div class="custom-control custom-radio ms-1 custom-control-inline">
                                                <input type="radio" id="g_female" value="Female" name="gender" class="form-check-input" {{ $employee->gender=='Female'?'checked':'' }} required>
                                                <label class="form-check-label" for="g_female">{{ __('Female') }}</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                {!! Form::label('address', __('Address'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
                                {!! Form::textarea('address', null, ['class' => 'form-control','rows'=>3,'required']) !!}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- =================== COMPANY =================== --}}
                <div class="col-md-6">
                    <div class="card em-card">
                        <div class="card-header"><h5>{{ __('Company Detail') }}</h5></div>
                        <div class="card-body">
                            <div class="row">
                                {{-- Employee ID: disembunyikan (jangan ikut name="employee_id" agar tidak ter-fill) --}}
                                <input type="hidden" name="employee_id_preview" value="{{ \Auth::user()->employeeIdFormat($employee->employee_id) }}">

                                <div class="form-group col-md-6">
                                    {{ Form::label('branch_id', __('Cabang Utama *'), ['class' => 'form-label']) }}
                                    {{ Form::select('branch_id', $holdingOptions, $employee->branch_id, [
                                        'class' => 'form-control',
                                        'required' => 'required',
                                        'placeholder' => $holdingOptions->isEmpty() ? 'Holding tidak ditemukan' : 'Pilih Cabang Utama',
                                        'id'=>'branch_id'
                                    ]) }}
                                </div>

                                {{-- Department (container class .department_div, id unik pada select) --}}
                                <div class="form-group col-md-6">
                                    {{ Form::label('department_id', __('Department'), ['class' => 'form-label']) }}
                                    <div class="form-icon-user department_div">
                                        <select class="form-control department_id" name="department_id" id="department_id_select" placeholder="Select Department" required>
                                            <option value="">{{ __('Select Department') }}</option>
                                        </select>
                                    </div>
                                </div>

                                {{-- Designation --}}
                                <div class="form-group col-md-6">
                                    {{ Form::label('designation_id', __('Select Designation'), ['class' => 'form-label']) }}
                                    <div class="form-icon-user designation_div">
                                        <select class="form-control designation_id" name="designation_id" id="designation_id" placeholder="Select Designation" required>
                                            <option value="">{{ __('Select Designation') }}</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group col-md-6">
                                    {!! Form::label('company_doj', __('Company Date Of Joining'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
                                    {!! Form::date('company_doj', $employee->company_doj, ['class'=>'form-control','required']) !!}
                                    <small class="text-muted d-block mt-1">
                                        {{ __('Mengubah tanggal ini akan mengurutkan ulang id_emplloye_frontend sesuai tanggal bergabung.') }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ============================ DATA KELUARGA ============================ --}}
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <h5>{{ __('Data Keluarga') }}</h5>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#familyModal" class="btn btn-sm btn-primary">
                                <i class="ti ti-plus"></i> {{ __('Tambah Data Keluarga') }}
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>{{ __('Jenis Hubungan') }}</th>
                                            <th>{{ __('Nama') }}</th>
                                            <th>{{ __('Alamat') }}</th>
                                            <th>{{ __('Nomor HP') }}</th>
                                            <th width="20%">{{ __('Aksi') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($employee->familyMembers as $member)
                                            <tr>
                                                <td>{{ $member->relationship_type }}</td>
                                                <td>{{ $member->name }}</td>
                                                <td>{{ $member->address }}</td>
                                                <td>{{ $member->phone_number }}</td>
                                                <td class="Action">
                                                    <span class="action-wrap">
                                                        <a href="#" class="action-icon bg-info text-white" 
                                                           data-bs-toggle="modal" data-bs-target="#familyModal"
                                                           data-id="{{ $member->id }}" title="Edit">
                                                           <i class="ti ti-pencil"></i>
                                                        </a>
                                                        <a href="#" class="action-icon bg-danger text-white" title="Delete">
                                                           <i class="ti ti-trash"></i>
                                                        </a>
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center">{{ __('Belum ada data keluarga.') }}</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- =================== CABANG TAMBAHAN =================== --}}
            <div class="row mt-3">
                <div class="col-12">
                    <div class="card em-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">{{ __('Cabang Tambahan') }}</h5>
                            <a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#brandModal" id="btnOpenBrandModal">
                                <i class="ti ti-plus"></i> {{ __('Tambah Cabang') }}
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table align-middle" id="brandTable">
                                    <thead>
                                        <tr>
                                            <th style="width:22%">{{ __('Cabang') }}</th>
                                            <th style="width:18%">{{ __('Departemen') }}</th>
                                            <th style="width:18%">{{ __('Jabatan') }}</th>
                                            <th style="width:18%">{{ __('ID Karyawan') }}</th>
                                            <th style="width:14%">{{ __('Tanggal Bergabung') }}</th>
                                            <th style="width:10%">{{ __('Aksi') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                            <p class="text-muted small mb-0">
                                {{ __('Anda dapat menambahkan lebih dari satu cabang. Kode otomatis dari prefix, nomor urut otomatis & readonly.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-3 float-end">
                <button type="submit" class="btn btn-primary">{{ __('Update') }}</button>
            </div>

            {!! Form::close() !!}
        </div>
    </div>
</div>
@endsection

@push('script-page')
{{-- ====== Script dropdown utama (Holding -> Dept -> Jabatan) ====== --}}
<script>
(function(){
    const CSRF = "{{ csrf_token() }}";
    const holdingId = {!! json_encode($holdingId) !!};
    const currentDept = {!! json_encode($employee->department_id) !!};
    const currentDesg = {!! json_encode($employee->designation_id) !!};

    $(document).on('change','select[name=branch_id]',function(){
        loadDepartments($(this).val(), null, null);
    });

    $(document).on('change','#department_id_select',function(){
        loadDesignations($(this).val(), null);
    });

    function loadDepartments(branchId, presetDeptId, presetDesgId){
        if(!branchId){
            $('.department_div').html(`<select class="form-control department_id" name="department_id" id="department_id_select" required>
                <option value="">{{ __('Select Department') }}</option>
            </select>`);
            $('.designation_div').html(`<select class="form-control designation_id" name="designation_id" id="designation_id" required>
                <option value="">{{ __('Select Designation') }}</option>
            </select>`);
            return;
        }
        $.post('{{ route('monthly.getdepartment') }}',{branch_id:branchId,_token:CSRF},function(data){
            let html = `<select class="form-control department_id" name="department_id" id="department_id_select" required>
                <option value="">{{ __('Select Department') }}</option>`;
            $.each(data,function(k,v){ html+=`<option value="${k}">${v}</option>`; });
            html += `</select>`;
            $('.department_div').html(html);

            const deptToSet = presetDeptId && data.hasOwnProperty(presetDeptId) ? presetDeptId : (Object.keys(data)[0] || '');
            if(deptToSet){
                $('#department_id_select').val(deptToSet);
                loadDesignations(deptToSet, presetDesgId);
            }else{
                $('.designation_div').html(`<select class="form-control designation_id" name="designation_id" id="designation_id" required>
                    <option value="">{{ __('Select Designation') }}</option>
                </select>`);
            }
        });
    }

    function loadDesignations(deptId, presetDesgId){
        if(!deptId){
            $('.designation_div').html(`<select class="form-control designation_id" name="designation_id" id="designation_id" required>
                <option value="">{{ __('Select Designation') }}</option>
            </select>`);
            return;
        }
        $.post('{{ route('employee.json') }}',{department_id:deptId,_token:CSRF},function(data){
            let html = `<select class="form-control designation_id" name="designation_id" id="designation_id" required>
                <option value="">{{ __('Select Designation') }}</option>`;
            $.each(data,function(k,v){ html+=`<option value="${k}">${v}</option>`; });
            html += `</select>`;
            $('.designation_div').html(html);

            if(presetDesgId && data.hasOwnProperty(presetDesgId)){
                $('#designation_id').val(presetDesgId);
            }
        });
    }

    // preload saat halaman dibuka
    $(function(){
        const initialBranch = $('#branch_id').val() || holdingId;
        loadDepartments(initialBranch, currentDept, currentDesg);
    });
})();
</script>

{{-- ===== Modal Tambah/Edit Relasi Cabang ===== --}}
<div class="modal fade" id="brandModal" tabindex="-1" aria-labelledby="brandModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="brandForm" onsubmit="return false;">
        <div class="modal-header">
          <h5 class="modal-title" id="brandModalLabel">{{ __('Tambah Relasi Cabang') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="brandRowIndex" value="">
          <div class="mb-3">
            {{ Form::label('brand_branch_id', __('Cabang'), ['class' => 'form-label']) }}
            <select class="form-control" id="brand_branch_id" required>
              <option value="">{{ __('Pilih Cabang') }}</option>
              @foreach($relationBranches as $bid => $bname)
                <option value="{{ $bid }}" data-code="{{ $branchPrefixes[$bid] ?? '' }}">{{ $bname }}</option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            {{ Form::label('brand_department_id', __('Departemen'), ['class' => 'form-label']) }}
            <select class="form-control" id="brand_department_id" required>
              <option value="">{{ __('Pilih Departemen') }}</option>
            </select>
          </div>

          <div class="mb-3">
            {{ Form::label('brand_designation_id', __('Jabatan'), ['class' => 'form-label']) }}
            <select class="form-control" id="brand_designation_id" required>
              <option value="">{{ __('Pilih Jabatan') }}</option>
            </select>
          </div>

          <div class="mb-3">
            {{ Form::label('brand_code', __('Kode Cabang'), ['class' => 'form-label']) }}
            <input type="text" id="brand_code" class="form-control" placeholder="{{ __('Otomatis dari prefix') }}" readonly>
          </div>

          <div class="mb-3">
            {{ Form::label('brand_order', __('Nomor Urut'), ['class' => 'form-label']) }}
            <input type="number" id="brand_order" class="form-control" value="" readonly inputmode="numeric" aria-readonly="true">
            <small class="text-muted">{{ __('Diisi otomatis per cabang') }}</small>
          </div>

          <div class="mb-3">
            {{ Form::label('brand_join_date', __('Tanggal Bergabung'), ['class' => 'form-label']) }}
            <input type="date" id="brand_join_date" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Tutup') }}</button>
          <button type="submit" class="btn btn-primary" id="brandSaveBtn">{{ __('Simpan') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
const BRANCHES       = @json($relationBranches);
const BRAND_PREFIXES = @json($branchPrefixes);
const CSRF           = "{{ csrf_token() }}";

// data awal dari DB
let brandRows = @json($initialRelations);

function pad(n){ n=Number(n||0); return n.toString().padStart(3,'0'); }
function formatEmpId(code, order){ return (code||'') + pad(order); }

function fetchDepartments(bid, cb){
    $('#brand_department_id').html(`<option value="">{{ __('Memuat...') }}</option>`);
    $.post('{{ route('monthly.getdepartment') }}',{branch_id:bid,_token:CSRF}, function(list){
        let html = `<option value="">{{ __('Pilih Departemen') }}</option>`;
        $.each(list, function(k,v){ html += `<option value="${k}">${v}</option>`; });
        $('#brand_department_id').html(html);
        $('#brand_designation_id').html(`<option value="">{{ __('Pilih Jabatan') }}</option>`);
        if(typeof cb==='function') cb();
    });
}
function fetchDesignations(did, cb){
    $('#brand_designation_id').html(`<option value="">{{ __('Memuat...') }}</option>`);
    $.post('{{ route('employee.json') }}',{department_id:did,_token:CSRF}, function(list){
        let html = `<option value="">{{ __('Pilih Jabatan') }}</option>`;
        $.each(list, function(k,v){ html += `<option value="${k}">${v}</option>`; });
        $('#brand_designation_id').html(html);
        if(typeof cb==='function') cb();
    });
}
// ambil nomor urut berikutnya (readonly)
function fetchNextOrder(bid){
    if(!bid){ $('#brand_order').val(''); return; }
    $.post('{{ route('employee.nextBrandSeq') }}', {brand_id: bid, _token: CSRF}, function(res){
        $('#brand_order').val(res?.next ?? 1);
    }).fail(function(){ $('#brand_order').val(1); });
}

// helper: set default join_date = hari ini
function today(){
    const d=new Date(), m=('0'+(d.getMonth()+1)).slice(-2), day=('0'+d.getDate()).slice(-2);
    return `${d.getFullYear()}-${m}-${day}`;
}

// buka modal (mode tambah)
$('#btnOpenBrandModal').on('click', () => {
    $('#brandModalLabel').text("{{ __('Tambah Relasi Cabang') }}");
    $('#brandRowIndex').val('');
    $('#brand_branch_id').val('');
    $('#brand_department_id').html(`<option value="">{{ __('Pilih Departemen') }}</option>`);
    $('#brand_designation_id').html(`<option value="">{{ __('Pilih Jabatan') }}</option>`);
    $('#brand_code').val('');
    $('#brand_order').val('');
    $('#brand_join_date').val(today()); // default hari ini
});

// pilih cabang -> isi prefix + dept + nomor urut
$('#brand_branch_id').on('change', function(){
    const bid  = $(this).val();
    const code = $(this).find(':selected').data('code') || BRAND_PREFIXES[bid] || '';
    $('#brand_code').val(code || '');
    fetchNextOrder(bid);
    if(bid){ fetchDepartments(bid); }
    else{
        $('#brand_department_id').html(`<option value="">{{ __('Pilih Departemen') }}</option>`);
        $('#brand_designation_id').html(`<option value="">{{ __('Pilih Jabatan') }}</option>`);
        $('#brand_order').val('');
    }
});

// dept -> jabatan
$('#brand_department_id').on('change', function(){
    const did = $(this).val();
    if(did){ fetchDesignations(did); }
    else { $('#brand_designation_id').html(`<option value="">{{ __('Pilih Jabatan') }}</option>`); }
});

// render tabel + hidden input untuk submit
function renderBrandTable(){
    const tbody = document.querySelector('#brandTable tbody');
    tbody.innerHTML = '';
    brandRows.forEach((row, idx)=>{
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <div class="fw-600">${row.branch_name}</div>
                <input type="hidden" name="brand_details[${idx}][brand_id]" value="${row.branch_id}">
            </td>
            <td>
                ${row.department_name || ''}
                <input type="hidden" name="brand_details[${idx}][department_id]" value="${row.department_id || ''}">
            </td>
            <td>
                ${row.designation_name || ''}
                <input type="hidden" name="brand_details[${idx}][designation_id]" value="${row.designation_id || ''}">
            </td>
            <td>
                <div class="fw-600">${formatEmpId(row.code, row.order)}</div>
                <input type="hidden" name="brand_details[${idx}][code]" value="${row.code || ''}">
                <input type="hidden" name="brand_details[${idx}][order]" value="${row.order}">
            </td>
            <td>
                ${row.join_date || ''}
                <input type="hidden" name="brand_details[${idx}][join_date]" value="${row.join_date || ''}">
            </td>
            <td class="Action">
                <span class="action-wrap">
                    <a href="#" class="action-icon bg-info text-white" data-action="edit" data-index="${idx}" title="{{ __('Edit') }}"><i class="ti ti-pencil"></i></a>
                    <a href="#" class="action-icon bg-danger text-white" data-action="delete" data-index="${idx}" title="{{ __('Hapus') }}"><i class="ti ti-trash"></i></a>
                </span>
            </td>
        `;
        tbody.appendChild(tr);
    });
}
renderBrandTable();

// submit modal (tambah/edit baris)
$('#brandForm').on('submit', function(){
    const idx  = $('#brandRowIndex').val();
    const bid  = $('#brand_branch_id').val();
    if(!bid) return;

    const bname = BRANCHES[bid] || $('#brand_branch_id option:selected').text().trim();
    const did   = $('#brand_department_id').val();
    const dname = $('#brand_department_id option:selected').text().trim();
    const zid   = $('#brand_designation_id').val();
    const zname = $('#brand_designation_id option:selected').text().trim();

    const code      = $('#brand_code').val() || '';
    const order     = Number($('#brand_order').val() || 0) || 1;
    const join_date = $('#brand_join_date').val() || today();

    const row = {
        branch_id: bid, branch_name: bname,
        department_id: did || '', department_name: did ? dname : '',
        designation_id: zid || '', designation_name: zid ? zname : '',
        code: code, order: order, join_date: join_date
    };

    // cegah duplikasi cabang ketika tambah
    if(idx === '' && brandRows.some(r => String(r.branch_id) === String(bid))){
        alert('Cabang tersebut sudah ditambahkan.');
        return;
    }

    if(idx === '') brandRows.push(row); else brandRows[Number(idx)] = row;
    renderBrandTable();
    bootstrap.Modal.getInstance(document.getElementById('brandModal')).hide();
});

// aksi edit/hapus di tabel
document.querySelector('#brandTable').addEventListener('click', function(e){
    const a = e.target.closest('a[data-action]');
    if(!a) return; e.preventDefault();
    const idx = Number(a.dataset.index);
    const action = a.dataset.action;
    const row = brandRows[idx];

    if(action === 'delete'){
        brandRows.splice(idx,1);
        renderBrandTable();
        return;
    }

    if(action === 'edit'){
        $('#brandModalLabel').text("{{ __('Edit Relasi Cabang') }}");
        $('#brandRowIndex').val(idx);
        $('#brand_branch_id').val(row.branch_id).trigger('change');
        $('#brand_code').val(row.code || (BRAND_PREFIXES[row.branch_id] || ''));
        $('#brand_order').val(row.order ?? '');
        $('#brand_join_date').val(row.join_date || today());
        fetchDepartments(row.branch_id, function(){
            if(row.department_id){
                $('#brand_department_id').val(row.department_id);
                fetchDesignations(row.department_id, function(){
                    if(row.designation_id){ $('#brand_designation_id').val(row.designation_id); }
                });
            }
        });
        new bootstrap.Modal(document.getElementById('brandModal')).show();
    }
});
</script>

{{-- ===== Modal Data Keluarga (tetap) ===== --}}
<div class="modal fade" id="familyModal" tabindex="-1" role="dialog" aria-labelledby="familyModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form id="familyForm" action="{{ route('family.store') }}" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="familyModalLabel">{{ __('Tambah Data Keluarga') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="employee_id" value="{{ $employee->id }}">
          <input type="hidden" name="_method" id="formMethod" value="POST">

          <div class="form-group">
            {{ Form::label('relationship_type', __('Jenis Hubungan'), ['class' => 'col-form-label']) }}
            {{ Form::select('relationship_type', [
                'Orang Tua' => 'Orang Tua',
                'Pasangan'  => 'Pasangan',
                'Anak'      => 'Anak',
                'Saudara'   => 'Saudara',
                'Kerabat'   => 'Kerabat'
            ], null, ['class' => 'form-control', 'required' => 'required', 'placeholder' => 'Pilih Hubungan']) }}
          </div>
          <div class="form-group">
            {{ Form::label('name', __('Nama'), ['class' => 'col-form-label']) }}
            {{ Form::text('name', null, ['class' => 'form-control', 'required' => 'required', 'placeholder' => 'Masukkan Nama Lengkap']) }}
          </div>
          <div class="form-group">
            {{ Form::label('address', __('Alamat'), ['class' => 'col-form-label']) }}
            {{ Form::textarea('address', null, ['class' => 'form-control', 'rows' => 3, 'placeholder' => 'Masukkan Alamat']) }}
          </div>
          <div class="form-group">
            {{ Form::label('phone_number', __('Nomor HP'), ['class' => 'col-form-label']) }}
            {{ Form::text('phone_number', null, ['class' => 'form-control', 'placeholder' => 'Masukkan Nomor HP']) }}
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Tutup') }}</button>
          <button type="submit" class="btn btn-primary">{{ __('Simpan') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endpush
