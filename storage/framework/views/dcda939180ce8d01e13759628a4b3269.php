

<?php $__env->startSection('page-title'); ?>
    <?php echo e(__('Create Employee')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Home')); ?></a></li>
    <li class="breadcrumb-item"><a href="<?php echo e(url('employee')); ?>"><?php echo e(__('Employee')); ?></a></li>
    <li class="breadcrumb-item"><?php echo e(__('Create Employee')); ?></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php
    // $branches = Collection[id => name]
    // Cari ID Holding
    $holdingId = \App\Models\Branch::where('created_by', \Auth::user()->creatorId())
                    ->where('name','Holding')->value('id');

    // Cabang untuk dropdown utama: hanya Holding
    $holdingOptions = $holdingId ? $branches->only([$holdingId]) : collect();

    // Cabang untuk Relasi (modal & tabel): semua KECUALI Holding
    $relationBranches = $holdingId ? $branches->except([$holdingId]) : $branches;

    // Prefix hanya untuk cabang relasi (tanpa Holding)
    $branchPrefixes = \App\Models\BrandEmployeePrefix::where('created_by', \Auth::user()->creatorId())
        ->whereIn('brand_id', array_keys($relationBranches->toArray()))
        ->get()->pluck('employee_prefix','brand_id');
?>

<style>
    .cursor-pointer{cursor:pointer;}
    .action-icon{width:34px;height:34px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;}
    .action-wrap{display:flex;gap:.5rem;}
    #brandTable th, #brandTable td{vertical-align:middle;}
</style>

<div class="row">
    <div class="">
        <div class="">
            <div class="row"></div>

            <?php echo e(Form::open(['route' => ['employee.store'], 'method' => 'post', 'enctype' => 'multipart/form-data'])); ?>

            <div class="row">
                
                <div class="col-md-6">
                    <div class="card em-card">
                        <div class="card-header"><h5><?php echo e(__('Personal Detail')); ?></h5></div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <?php echo Form::label('name', __('Name'), ['class' => 'form-label']); ?><span class="text-danger pl-1">*</span>
                                    <?php echo Form::text('name', old('name'), ['class' => 'form-control','required' => 'required','placeholder' => 'Enter employee name']); ?>

                                </div>
                                <div class="form-group col-md-6">
                                    <?php echo Form::label('nik', __('NIK'), ['class' => 'form-label']); ?>

                                    <?php echo Form::text('nik', old('nik'), ['class' => 'form-control','placeholder' => 'Enter NIK','maxlength' => '16']); ?>

                                </div>
                                <div class="form-group col-md-6">
                                    <?php echo Form::label('phone', __('Phone Personal'), ['class' => 'form-label']); ?><span class="text-danger pl-1">*</span>
                                    <?php echo Form::text('phone', old('phone'), ['class' => 'form-control','placeholder' => 'Tambah Nomor Telepon Pribadi']); ?>

                                </div>
                                <div class="form-group col-md-6">
                                    <?php echo Form::label('personal_email', __('Email Personal'), ['class' => 'form-label']); ?>

                                    <?php echo Form::email('personal_email', old('personal_email'), ['class' => 'form-control','placeholder' => 'Enter personal email']); ?>

                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <?php echo Form::label('dob', __('Date of Birth'), ['class' => 'form-label']); ?><span class="text-danger pl-1">*</span>
                                        <?php echo e(Form::date('dob', null, ['class' => 'form-control current_date','required' => 'required','autocomplete' => 'off','placeholder' => 'Select Date of Birth'])); ?>

                                    </div>
                                </div>
                                <div class="form-group col-md-6">
                                    <?php echo Form::label('pob', __('Place of Birth'), ['class' => 'form-label']); ?>

                                    <?php echo Form::text('pob', old('pob'), ['class' => 'form-control','placeholder' => 'Enter place of birth']); ?>

                                </div>
                                <div class="form-group col-md-6">
                                    <?php echo e(Form::label('education', __('Education'), ['class' => 'form-label'])); ?>

                                    <?php echo e(Form::select('education', [
                                        '' => 'Select Education','Tidak Sekolah' => 'Tidak Sekolah','SD' => 'SD Sederajat','SMP' => 'SMP Sederajat',
                                        'SMA' => 'SMA Sederajat','D1' => 'D1','D2' => 'D2','D3' => 'D3','S1' => 'S1 / D4','S2' => 'S2','S3' => 'S3',
                                    ], null, ['class' => 'form-control'])); ?>

                                </div>
                                <div class="form-group col-md-6">
                                    <?php echo e(Form::label('religion', __('Religion'), ['class' => 'form-label'])); ?>

                                    <?php echo e(Form::select('religion', [
                                        '' => 'Select Religion','Islam' => 'Islam','Kristen Protestan' => 'Kristen Protestan','Kristen Katolik' => 'Kristen Katolik',
                                        'Hindu' => 'Hindu','Buddha' => 'Buddha','Konghucu' => 'Konghucu',
                                    ], null, ['class' => 'form-control'])); ?>

                                </div>
                                <div class="form-group col-md-6">
                                    <?php echo Form::label('nationality', __('Nationality'), ['class' => 'form-label']); ?>

                                    <?php echo Form::text('nationality', old('nationality', 'Indonesia'), ['class' => 'form-control','placeholder' => 'Enter nationality']); ?>

                                </div>
                                <div class="form-group col-md-6">
                                    <?php echo Form::label('instagram', __('Instagram'), ['class' => 'form-label']); ?>

                                    <?php echo Form::text('instagram', old('instagram'), ['class' => 'form-control','placeholder' => 'Tambah Instagram']); ?>

                                </div>
                                <div class="form-group col-md-6">
                                    <?php echo Form::label('tiktok', __('Tiktok'), ['class' => 'form-label']); ?>

                                    <?php echo Form::text('tiktok', old('tiktok'), ['class' => 'form-control','placeholder' => 'Tambah Tiktok']); ?>

                                </div>
                                <div class="form-group col-md-6">
                                    <?php echo Form::label('facebook', __('Facebook'), ['class' => 'form-label']); ?>

                                    <?php echo Form::text('facebook', old('facebook'), ['class' => 'form-control','placeholder' => 'Tambah Facebook']); ?>

                                </div>
                                <div class="form-group col-md-12">
                                    <?php echo Form::label('domicile_address', __('Domicile Address'), ['class' => 'form-label']); ?>

                                    <?php echo Form::textarea('domicile_address', old('domicile_address'), ['class' => 'form-control','rows' => 2,'placeholder' => 'Enter domicile address']); ?>

                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <?php echo Form::label('gender', __('Gender'), ['class' => 'form-label']); ?><span class="text-danger pl-1">*</span>
                                        <div class="d-flex radio-check">
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" id="g_male" value="Male" name="gender" class="form-check-input">
                                                <label class="form-check-label" for="g_male"><?php echo e(__('Male')); ?></label>
                                            </div>
                                            <div class="custom-control custom-radio ms-1 custom-control-inline">
                                                <input type="radio" id="g_female" value="Female" name="gender" class="form-check-input">
                                                <label class="form-check-label" for="g_female"><?php echo e(__('Female')); ?></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php echo Form::label('address', __('Address'), ['class' => 'form-label']); ?><span class="text-danger pl-1">*</span>
                                <?php echo Form::textarea('address', old('address'), ['class' => 'form-control','rows' => 3,'placeholder' => 'Enter employee address']); ?>

                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="col-md-6">
                    <div class="card em-card">
                        <div class="card-header"><h5><?php echo e(__('Company Detail')); ?></h5></div>
                        <div class="card-body employee-detail-create-body">
                            <div class="row">
                                <?php echo csrf_field(); ?>
                                
                                <input type="hidden" name="employee_id_preview" value="<?php echo e($employeesId); ?>"/>
                                
                                <input type="hidden" name="id_emplloye_frontend" value="<?php echo e(old('id_emplloye_frontend')); ?>"/>

                                <div class="form-group col-md-6">
                                    <?php echo Form::label('email', __('Email Employee'), ['class' => 'form-label']); ?><span class="text-danger pl-1">*</span>
                                    <?php echo Form::email('email', old('email'), ['class' => 'form-control','required' => 'required','placeholder' => 'Enter employee email']); ?>

                                </div>
                                <div class="form-group col-md-6">
                                    <?php echo Form::label('password', __('Password'), ['class' => 'form-label']); ?><span class="text-danger pl-1">*</span>
                                    <?php echo Form::password('password', ['class' => 'form-control','required' => 'required','placeholder' => 'Enter employee password']); ?>

                                </div>
                                <div class="form-group col-md-6">
                                    <?php echo Form::label('office_phone', __('Phone Employee'), ['class' => 'form-label']); ?>

                                    <?php echo Form::text('office_phone', old('office_phone'), ['class' => 'form-control','placeholder' => 'Tambah Nomor Telepon Kantor']); ?>

                                </div>

                                
                                <div class="form-group col-md-6">
                                    <?php echo e(Form::label('branch_id', __('Cabang Utama *'), ['class' => 'form-label'])); ?>

                                    <div class="form-icon-user">
                                        <?php echo e(Form::select('branch_id', $holdingOptions, $holdingId, [
                                            'class' => 'form-control branch_id',
                                            'required' => 'required',
                                            'placeholder' => $holdingOptions->isEmpty() ? 'Holding tidak ditemukan' : 'Pilih Cabang Utama',
                                            'id' => 'branch_id'
                                        ])); ?>

                                    </div>
                                </div>

                                <div class="form-group col-md-6">
                                    <div class="form-icon-user" id="department_id">
                                        <?php echo e(Form::label('department_id', __('Department'), ['class' => 'form-label'])); ?>

                                        <select class="form-control select department_id" name="department_id" id="department_id" placeholder="Select Department" required></select>
                                    </div>
                                </div>

                                <div class="form-group col-md-6">
                                    <?php echo e(Form::label('designation_id', __('Select Designation'), ['class' => 'form-label'])); ?>

                                    <div class="form-icon-user designation_div">
                                        <?php echo e(Form::select('designation_id', $designations, null, ['class' => 'form-control','id' => 'designation_id','placeholder' => 'Select Designation','required' => 'required'])); ?>

                                    </div>
                                </div>
                                <div class="form-group">
                                    <?php echo Form::label('company_doj', __('Company Date Of Joining'), ['class' => 'form-label']); ?>

                                    <?php echo e(Form::date('company_doj', null, ['class' => 'form-control current_date','required' => 'required','autocomplete' => 'off','placeholder' => 'Select company date of joining'])); ?>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="row">
                <div class="col-md-6 ">
                    <div class="card em-card">
                        <div class="card-header"><h5><?php echo e(__('Document')); ?></h5></div>
                        <div class="card-body employee-detail-create-body">
                            <?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="row">
                                    <div class="form-group col-12 d-flex">
                                        <div class="float-left col-4">
                                            <label class="float-left pt-1 form-label">
                                                <?php echo e($document->name); ?> <?php if($document->is_required == 1): ?><span class="text-danger">*</span><?php endif; ?>
                                            </label>
                                        </div>
                                        <div class="float-right col-8">
                                            <input type="hidden" name="emp_doc_id[<?php echo e($document->id); ?>]" value="<?php echo e($document->id); ?>">
                                            <div class="choose-files">
                                                <label for="document[<?php echo e($document->id); ?>]">
                                                    <div class="bg-primary document cursor-pointer"><i class="ti ti-upload"></i> <?php echo e(__('Choose file here')); ?></div>
                                                    <input type="file" class="form-control file <?php $__errorArgs = ['document'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                           <?php if($document->is_required == 1): ?> required <?php endif; ?>
                                                           name="document[<?php echo e($document->id); ?>]"
                                                           id="document[<?php echo e($document->id); ?>]"
                                                           data-filename="<?php echo e($document->id . '_filename'); ?>"
                                                           onchange="document.getElementById('<?php echo e('blah' . $key); ?>').src = window.URL.createObjectURL(this.files[0])">
                                                </label>
                                                <img id="<?php echo e('blah' . $key); ?>" src="" width="50%"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 ">
                    <div class="card em-card">
                        <div class="card-header"><h5><?php echo e(__('Bank Account Detail')); ?></h5></div>
                        <div class="card-body employee-detail-create-body">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <?php echo Form::label('account_holder_name', __('Account Holder Name'), ['class' => 'form-label']); ?>

                                    <?php echo Form::text('account_holder_name', old('account_holder_name'), ['class' => 'form-control','placeholder' => 'Enter account holder name']); ?>

                                </div>
                                <div class="form-group col-md-6">
                                    <?php echo Form::label('account_number', __('Account Number'), ['class' => 'form-label']); ?>

                                    <?php echo Form::number('account_number', old('account_number'), ['class' => 'form-control','placeholder' => 'Enter account number']); ?>

                                </div>
                                <div class="form-group col-md-6">
                                    <?php echo Form::label('bank_name', __('Bank Name'), ['class' => 'form-label']); ?>

                                    <?php echo Form::text('bank_name', old('bank_name'), ['class' => 'form-control','placeholder' => 'Enter bank name']); ?>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="row mt-3">
                <div class="col-12">
                    <div class="card em-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><?php echo e(__('Cabang Tambahan')); ?></h5>
                            <a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#brandModal" id="btnOpenBrandModal">
                                <i class="ti ti-plus"></i> <?php echo e(__('Tambah Cabang')); ?>

                            </a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table align-middle" id="brandTable">
                                    <thead>
                                        <tr>
                                            <th style="width:24%"><?php echo e(__('Cabang')); ?></th>
                                            <th style="width:18%"><?php echo e(__('Departemen')); ?></th>
                                            <th style="width:18%"><?php echo e(__('Jabatan')); ?></th>
                                            <th style="width:15%"><?php echo e(__('Tgl Bergabung')); ?></th>
                                            <th style="width:15%"><?php echo e(__('ID Karyawan')); ?></th>
                                            <th style="width:10%"><?php echo e(__('Aksi')); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                            <p class="text-muted small mb-0">
                                <?php echo e(__('Anda dapat menambahkan lebih dari satu cabang. ')); ?>

                            </p>
                        </div>
                    </div>
                </div>
            </div>
            

            <div class="mt-3 float-end">
                <button type="submit" class="btn btn-primary"><?php echo e(__('Create')); ?></button>
            </div>
            <?php echo Form::close(); ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script-page'); ?>
<script>
    // tampilkan nama file
    $('input[type="file"]').change(function(e){
        var file = e.target.files[0]?.name || '';
        var file_name = $(this).attr('data-filename');
        $('.' + file_name).append(file);
    });

    // Dependent dropdown utama (Cabang Utama -> Dept -> Jabatan)
    $(document).on('change','select[name=branch_id]',function(){
        getDepartment($(this).val());
    });
    function getDepartment(bid){
        $.post('<?php echo e(route('monthly.getdepartment')); ?>',{branch_id:bid,_token:"<?php echo e(csrf_token()); ?>"},function(data){
            $('.department_id').empty();
            var emp_selct = `<select class="form-control department_id" name="department_id" id="choices-multiple" placeholder="Select Department" required></select>`;
            $('.department_div').html(emp_selct);
            $('.department_id').append('<option value=""><?php echo e(__('Select Department')); ?></option>');
            $.each(data,function(k,v){ $('.department_id').append('<option value="'+k+'">'+v+'</option>'); });
            new Choices('#choices-multiple',{removeItemButton:true});
        });
    }
    function getDesignation(did){
        $.post('<?php echo e(route('employee.json')); ?>',{department_id:did,_token:"<?php echo e(csrf_token()); ?>"},function(data){
            $('.designation_id').empty();
            var emp_selct = `<select class="form-control designation_id" name="designation_id" placeholder="Select Designation" required></select>`;
            $('.designation_div').html(emp_selct);
            $('.designation_id').append('<option value=""><?php echo e(__('Select Designation')); ?></option>');
            $.each(data,function(k,v){ $('.designation_id').append('<option value="'+k+'">'+v+'</option>'); });
            new Choices('#choices-multiple',{removeItemButton:true});
        });
    }
    $(document).on('change','select[name=department_id]',function(){ getDesignation($(this).val()); });

    // set default tanggal hari ini
    $(function(){
        var now=new Date(),m=now.getMonth()+1,d=now.getDate(); if(m<10)m="0"+m; if(d<10)d="0"+d;
        $('.current_date').val(now.getFullYear()+'-'+m+'-'+d);
    });
</script>


<div class="modal fade" id="brandModal" tabindex="-1" aria-labelledby="brandModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="brandForm" onsubmit="return false;">
                <div class="modal-header">
                    <h5 class="modal-title" id="brandModalLabel"><?php echo e(__('Tambah Relasi Cabang')); ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?php echo e(__('Close')); ?>"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="brandRowIndex" value="">
                    <div class="mb-3">
                        <?php echo e(Form::label('brand_branch_id', __('Cabang'), ['class' => 'form-label'])); ?>

                        <select class="form-control" id="brand_branch_id" required>
                            <option value=""><?php echo e(__('Pilih Cabang')); ?></option>
                            <?php $__currentLoopData = $relationBranches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bid => $bname): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($bid); ?>" data-code="<?php echo e($branchPrefixes[$bid] ?? ''); ?>"><?php echo e($bname); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <?php echo e(Form::label('brand_department_id', __('Departemen'), ['class' => 'form-label'])); ?>

                        <select class="form-control" id="brand_department_id" required>
                            <option value=""><?php echo e(__('Pilih Departemen')); ?></option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <?php echo e(Form::label('brand_designation_id', __('Jabatan'), ['class' => 'form-label'])); ?>

                        <select class="form-control" id="brand_designation_id" required>
                            <option value=""><?php echo e(__('Pilih Jabatan')); ?></option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <?php echo e(Form::label('brand_join_date', __('Tanggal Bergabung (Cabang)'), ['class' => 'form-label'])); ?>

                        <input type="date" id="brand_join_date" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <?php echo e(Form::label('brand_code', __('Kode Cabang'), ['class' => 'form-label'])); ?>

                        <input type="text" id="brand_code" class="form-control" placeholder="<?php echo e(__('Otomatis dari prefix')); ?>" readonly>
                    </div>

                    <div class="mb-3">
                        <?php echo e(Form::label('brand_order', __('ID Karyawan'), ['class' => 'form-label'])); ?>

                        <input type="number" id="brand_order" class="form-control" value="0" min="0" step="1" readonly required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo e(__('Tutup')); ?></button>
                    <button type="submit" class="btn btn-primary" id="brandSaveBtn"><?php echo e(__('Simpan')); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const BRANCHES = <?php echo json_encode($relationBranches, 15, 512) ?>;           // TANPA Holding
    const BRAND_PREFIXES = <?php echo json_encode($branchPrefixes, 15, 512) ?>;
    const CSRF = "<?php echo e(csrf_token()); ?>";

    // {branch_id, branch_name, department_id, department_name, designation_id, designation_name, code, order, join_date}
    let brandRows = [];

    function pad(n){ n=Number(n||0); return n.toString().padStart(3,'0'); }
    function formatEmpId(code, order){ return (code||'') + pad(order); }

    function fetchDepartments(bid, cb){
        $('#brand_department_id').html(`<option value=""><?php echo e(__('Memuat...')); ?></option>`);
        $.post('<?php echo e(route('monthly.getdepartment')); ?>',{branch_id:bid,_token:CSRF}, function(list){
            let html = `<option value=""><?php echo e(__('Pilih Departemen')); ?></option>`;
            $.each(list, function(k,v){ html += `<option value="${k}">${v}</option>`; });
            $('#brand_department_id').html(html);
            $('#brand_designation_id').html(`<option value=""><?php echo e(__('Pilih Jabatan')); ?></option>`);
            if(typeof cb==='function') cb();
        });
    }
    function fetchDesignations(did, cb){
        $('#brand_designation_id').html(`<option value=""><?php echo e(__('Memuat...')); ?></option>`);
        $.post('<?php echo e(route('employee.json')); ?>',{department_id:did,_token:CSRF}, function(list){
            let html = `<option value=""><?php echo e(__('Pilih Jabatan')); ?></option>`;
            $.each(list, function(k,v){ html += `<option value="${k}">${v}</option>`; });
            $('#brand_designation_id').html(html);
            if(typeof cb==='function') cb();
        });
    }

    // Ambil nomor urut berikutnya dari server untuk cabang terpilih
    function fetchNextOrder(bid){
        if(!bid){ $('#brand_order').val(0); return; }
        $.post('<?php echo e(route('employee.nextBrandSeq')); ?>', {brand_id: bid, _token: CSRF}, function(res){
            $('#brand_order').val(res?.next ?? 1);
        }).fail(function(){
            $('#brand_order').val(1);
        });
    }

    // Open modal Tambah
    document.getElementById('btnOpenBrandModal').addEventListener('click', () => {
        $('#brandModalLabel').text("<?php echo e(__('Tambah Relasi Cabang')); ?>");
        $('#brandRowIndex').val('');
        $('#brand_branch_id').val('');
        $('#brand_department_id').html(`<option value=""><?php echo e(__('Pilih Departemen')); ?></option>`);
        $('#brand_designation_id').html(`<option value=""><?php echo e(__('Pilih Jabatan')); ?></option>`);
        $('#brand_code').val('');
        $('#brand_order').val(0);

        // set default join date = hari ini
        const now=new Date(),m=String(now.getMonth()+1).padStart(2,'0'),d=String(now.getDate()).padStart(2,'0');
        $('#brand_join_date').val(`${now.getFullYear()}-${m}-${d}`);
    });

    // Pilih cabang -> isi kode + dept + nomor urut otomatis
    $('#brand_branch_id').on('change', function(){
        const bid  = $(this).val();
        const code = $(this).find(':selected').data('code') || BRAND_PREFIXES[bid] || '';
        $('#brand_code').val(code || '');

        fetchNextOrder(bid); // otomatis isi nomor urut

        if(bid){ fetchDepartments(bid); }
        else{
            $('#brand_department_id').html(`<option value=""><?php echo e(__('Pilih Departemen')); ?></option>`);
            $('#brand_designation_id').html(`<option value=""><?php echo e(__('Pilih Jabatan')); ?></option>`);
        }
    });

    // Pilih dept -> isi jabatan
    $('#brand_department_id').on('change', function(){
        const did = $(this).val();
        if(did){ fetchDesignations(did); }
        else { $('#brand_designation_id').html(`<option value=""><?php echo e(__('Pilih Jabatan')); ?></option>`); }
    });

    // Render tabel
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
                    <input type="hidden" name="brand_details[${idx}][department_id]" value="${row.department_id||''}">
                </td>
                <td>
                    ${row.designation_name || ''}
                    <input type="hidden" name="brand_details[${idx}][designation_id]" value="${row.designation_id||''}">
                </td>
                <td>
                    ${row.join_date || ''}
                    <input type="hidden" name="brand_details[${idx}][join_date]" value="${row.join_date||''}">
                </td>
                <td>
                    <div class="fw-600">${formatEmpId(row.code, row.order)}</div>
                    <input type="hidden" name="brand_details[${idx}][code]" value="${row.code||''}">
                    <input type="hidden" name="brand_details[${idx}][order]" value="${row.order}">
                </td>
                <td class="Action">
                    <span class="action-wrap">
                        <a href="#" class="action-icon bg-info text-white" data-action="edit" data-index="${idx}" title="<?php echo e(__('Edit')); ?>"><i class="ti ti-pencil"></i></a>
                        <a href="#" class="action-icon bg-danger text-white" data-action="delete" data-index="${idx}" title="<?php echo e(__('Hapus')); ?>"><i class="ti ti-trash"></i></a>
                    </span>
                </td>
            `;
            tbody.appendChild(tr);
        });
    }

    // Simpan dari modal
    $('#brandForm').on('submit', function(){
        const idx = $('#brandRowIndex').val();
        const bid = $('#brand_branch_id').val();
        if(!bid) return;

        const bname = BRANCHES[bid] || $('#brand_branch_id option:selected').text().trim();
        const did = $('#brand_department_id').val();
        const dname = $('#brand_department_id option:selected').text().trim();
        const zid = $('#brand_designation_id').val();
        const zname = $('#brand_designation_id option:selected').text().trim();

        const code = $('#brand_code').val() || '';
        const order = Number($('#brand_order').val() || 0);
        const join_date = $('#brand_join_date').val() || '';

        const row = {
            branch_id: bid, branch_name: bname,
            department_id: did || '', department_name: did ? dname : '',
            designation_id: zid || '', designation_name: zid ? zname : '',
            code: code, order: order,
            join_date: join_date
        };

        // cegah duplikasi cabang
        if(idx === '' && brandRows.some(r => String(r.branch_id) === String(bid))){
            alert('Cabang tersebut sudah ditambahkan.');
            return;
        }

        if(idx === ''){ brandRows.push(row); } else { brandRows[Number(idx)] = row; }
        renderBrandTable();
        bootstrap.Modal.getInstance(document.getElementById('brandModal')).hide();
    });

    // Aksi edit/hapus
    document.querySelector('#brandTable').addEventListener('click', function(e){
        const a = e.target.closest('a[data-action]');
        if(!a) return;
        e.preventDefault();
        const idx = Number(a.dataset.index);
        const action = a.dataset.action;
        const row = brandRows[idx];

        if(action === 'delete'){
            brandRows.splice(idx,1); renderBrandTable(); return;
        }
        if(action === 'edit'){
            $('#brandModalLabel').text("<?php echo e(__('Edit Relasi Cabang')); ?>");
            $('#brandRowIndex').val(idx);
            $('#brand_branch_id').val(row.branch_id).trigger('change');
            $('#brand_code').val(row.code || (BRAND_PREFIXES[row.branch_id] || ''));
            $('#brand_order').val(row.order ?? 0);
            $('#brand_join_date').val(row.join_date || '');

            fetchDepartments(row.branch_id, function(){
                if(row.department_id){
                    $('#brand_department_id').val(row.department_id);
                    fetchDesignations(row.department_id, function(){
                        if(row.designation_id){
                            $('#brand_designation_id').val(row.designation_id);
                        }
                    });
                }
            });

            new bootstrap.Modal(document.getElementById('brandModal')).show();
        }
    });

    // Restore old() (jika validasi gagal)
    <?php if(old('brand_details')): ?>
        brandRows = <?php echo json_encode(array_values(old('brand_details'))); ?>.map(function(x){
            if(!BRANCHES[x.brand_id]) return null; // skip Holding
            return {
                branch_id: x.brand_id,
                branch_name: BRANCHES[x.brand_id] || '',
                department_id: x.department_id || '',
                department_name: '',
                designation_id: x.designation_id || '',
                designation_name: '',
                code: x.code || (BRAND_PREFIXES[x.brand_id] || ''),
                order: Number(x.order || 0),
                join_date: x.join_date || ''
            };
        }).filter(Boolean);
        renderBrandTable();
    <?php endif; ?>
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\hris_dsi_new\resources\views/employee/create.blade.php ENDPATH**/ ?>