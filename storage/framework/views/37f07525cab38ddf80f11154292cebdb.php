

<?php $__env->startSection('page-title'); ?>
    <?php echo e(__('Employee')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Home')); ?></a></li>
    <li class="breadcrumb-item"><a href="<?php echo e(url('employee')); ?>"><?php echo e(__('Employee')); ?></a></li>
    <li class="breadcrumb-item"><?php echo e(__('Manage Employee')); ?></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('action-button'); ?>
    <div class="float-end">
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit employee')): ?>
            <a href="<?php echo e(route('employee.edit', \Illuminate\Support\Facades\Crypt::encrypt($employee->id))); ?>"
                data-bs-toggle="tooltip" title="<?php echo e(__('Edit')); ?>"class="btn btn-sm btn-primary">
                <i class="ti ti-pencil"></i>
            </a>
        <?php endif; ?>
    </div>
    <div class="text-end mb-3">
        <div class="d-flex justify-content-end drp-languages">
            <ul class="list-unstyled mb-0 m-2">
                <li class="dropdown dash-h-item drp-language">
                    <a class="dash-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
                        role="button" aria-haspopup="false" aria-expanded="false">
                        <span class="drp-text hide-mob text-primary"> <?php echo e(__('Joining Letter')); ?>

                            <i class="ti ti-chevron-down drp-arrow nocolor hide-mob"></i>
                    </a>
                    <div class="dropdown-menu dash-h-dropdown">
                        <a href="<?php echo e(route('joiningletter.download.pdf', $employee->id)); ?>" class=" btn-icon dropdown-item"
                            data-bs-toggle="tooltip" data-bs-placement="top" target="_blanks"><i
                                class="ti ti-download ">&nbsp;</i><?php echo e(__('PDF')); ?></a>

                        <a href="<?php echo e(route('joininglatter.download.doc', $employee->id)); ?>" class=" btn-icon dropdown-item"
                            data-bs-toggle="tooltip" data-bs-placement="top" target="_blanks"><i
                                class="ti ti-download ">&nbsp;</i><?php echo e(__('DOC')); ?></a>
                    </div>
                </li>
            </ul>
            <ul class="list-unstyled mb-0 m-2">
                <li class="dropdown dash-h-item drp-language">
                    <a class="dash-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
                        role="button" aria-haspopup="false" aria-expanded="false">
                        <span class="drp-text hide-mob text-primary"> <?php echo e(__('Experience Certificate')); ?>

                            <i class="ti ti-chevron-down drp-arrow nocolor hide-mob"></i>
                    </a>
                    <div class="dropdown-menu dash-h-dropdown">
                        <a href="<?php echo e(route('exp.download.pdf', $employee->id)); ?>" class=" btn-icon dropdown-item"
                            data-bs-toggle="tooltip" data-bs-placement="top" target="_blanks"><i
                                class="ti ti-download ">&nbsp;</i><?php echo e(__('PDF')); ?></a>

                        <a href="<?php echo e(route('exp.download.doc', $employee->id)); ?>" class=" btn-icon dropdown-item"
                            data-bs-toggle="tooltip" data-bs-placement="top" target="_blanks"><i
                                class="ti ti-download ">&nbsp;</i><?php echo e(__('DOC')); ?></a>
                    </div>
                </li>
            </ul>
            <ul class="list-unstyled mb-0 m-2">
                <li class="dropdown dash-h-item drp-language">
                    <a class="dash-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
                        role="button" aria-haspopup="false" aria-expanded="false">
                        <span class="drp-text hide-mob text-primary"> <?php echo e(__('NOC')); ?>

                            <i class="ti ti-chevron-down drp-arrow nocolor hide-mob"></i>
                    </a>
                    <div class="dropdown-menu dash-h-dropdown">
                        <a href="<?php echo e(route('noc.download.pdf', $employee->id)); ?>" class=" btn-icon dropdown-item"
                            data-bs-toggle="tooltip" data-bs-placement="top" target="_blanks"><i
                                class="ti ti-download ">&nbsp;</i><?php echo e(__('PDF')); ?></a>

                        <a href="<?php echo e(route('noc.download.doc', $employee->id)); ?>" class=" btn-icon dropdown-item"
                            data-bs-toggle="tooltip" data-bs-placement="top" target="_blanks"><i
                                class="ti ti-download ">&nbsp;</i><?php echo e(__('DOC')); ?></a>
                    </div>
                </li>
            </ul>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<style>
    .document-link { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; display: inline-block; max-width: 100%; }
    .document-row-container { margin-bottom: 3rem; padding-bottom: 3rem; }
</style>
<div class="row">
    <div class="col-xl-12">
        <div class="row">
            <div class="col-sm-12 col-md-6">
                <div class="card ">
                    <div class="card-body employee-detail-body fulls-card">
                        <h5><?php echo e(__('Personal Detail')); ?></h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold"><?php echo e(__('Employee ID')); ?> : </strong>
                                    <?php
                                        // Tampilkan id_emplloye_frontend; fallback ke $employeesId jika null/empty
                                        $frontendCode = $employee->id_emplloye_frontend ?: $employeesId;
                                    ?>
                                    <span><?php echo e($frontendCode); ?></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm font-style">
                                    <strong class="font-bold"><?php echo e(__('Name')); ?> :</strong>
                                    <span><?php echo e($employee->name); ?></span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info text-sm font-style">
                                    <strong class="font-bold"><?php echo e(__('Email Personal')); ?> :</strong>
                                    <span><?php echo e($employee->personal_email ?? '-'); ?></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm font-style">
                                    <strong class="font-bold"><?php echo e(__('NIK')); ?> :</strong>
                                    <span><?php echo e($employee->nik ?? '-'); ?></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold"><?php echo e(__('Place of Birth')); ?> :</strong>
                                    <span><?php echo e($employee->pob ?? '-'); ?></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold"><?php echo e(__('Date of Birth')); ?> :</strong>
                                    <span><?php echo e(\Auth::user()->dateFormat($employee->dob)); ?></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold"><?php echo e(__('Pendidikan')); ?> :</strong>
                                    <span><?php echo e($employee->education ?? '-'); ?></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold"><?php echo e(__('Agama')); ?> :</strong>
                                    <span><?php echo e($employee->religion ?? '-'); ?></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold"><?php echo e(__('Kewarganegaraan')); ?> :</strong>
                                    <span><?php echo e($employee->nationality ?? '-'); ?></span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold"><?php echo e(__('Telepon Pribadi')); ?> :</strong>
                                    <span><?php echo e($employee->phone); ?></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold"><?php echo e(__('Address')); ?> :</strong>
                                    <span><?php echo e($employee->address); ?></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold"><?php echo e(__('Alamat Domisili')); ?> :</strong>
                                    <span><?php echo e($employee->domicile_address); ?></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold"><?php echo e(__('Instagram')); ?> :</strong>
                                    <span><?php echo e($employee->instagram); ?></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold"><?php echo e(__('Tiktok')); ?> :</strong>
                                    <span><?php echo e($employee->tiktok); ?></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold"><?php echo e(__('Facebook')); ?> :</strong>
                                    <span><?php echo e($employee->facebook); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-6">
                <div class="card ">
                    <div class="card-body employee-detail-body fulls-card emp-card">
                        <h5><?php echo e(__('Company Detail')); ?></h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info text-sm font-style">
                                    <strong class="font-bold"><?php echo e(__('Email Employee')); ?> :</strong>
                                    <span><?php echo e($employee->email); ?></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold"><?php echo e(__('Telepon Kantor')); ?> :</strong>
                                    <span><?php echo e($employee->office_phone); ?></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold"><?php echo e(__('Branch')); ?> : </strong>
                                    <span><?php echo e(optional($employee->branch)->name ?? ''); ?></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm font-style">
                                    <strong class="font-bold"><?php echo e(__('Department')); ?> :</strong>
                                    <span><?php echo e(optional($employee->department)->name ?? ''); ?></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold"><?php echo e(__('Designation')); ?> :</strong>
                                    <span><?php echo e(optional($employee->designation)->name ?? ''); ?></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold"><?php echo e(__('Date Of Joining')); ?> :</strong>
                                    <span><?php echo e(\Auth::user()->dateFormat($employee->company_doj)); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="row">
            <div class="col-sm-12 col-md-6">
                <div class="card">
                    <div class="card-body employee-detail-body fulls-card emp-card">
                        <h5><?php echo e(__('Document Detail')); ?></h5>
                        <hr>
                        <div class="row document-row-container">
                            <?php
                                $employeedoc = $employee->documents()->pluck('document_value', 'document_id');
                                $logo = \App\Models\Utility::get_file('uploads/document');
                            ?>
                            <?php if(!$documents->isEmpty()): ?>
                                <?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col-md-6">
                                        <div class="info text-sm">
                                            <strong class="font-bold"><?php echo e($document->name); ?> : </strong>
                                            <span>
                                                <?php if(!empty($employeedoc[$document->id])): ?>
                                                    <a href="<?php echo e($logo . '/' . $employeedoc[$document->id]); ?>"
                                                    target="_blank"
                                                    class="document-link"
                                                    data-bs-toggle="tooltip"
                                                    data-bs-placement="top"
                                                    title="<?php echo e($employeedoc[$document->id]); ?>">
                                                        <?php echo e($employeedoc[$document->id]); ?>

                                                    </a>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </span>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <div class="text-center">
                                    <?php echo e(__('No Document Type Added.!')); ?>

                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php $__env->startPush('script-page'); ?>
                    <script>
                        $(function () {
                            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
                            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                                return new bootstrap.Tooltip(tooltipTriggerEl)
                            })
                        })
                    </script>
                <?php $__env->stopPush(); ?>
            </div>
            <div class="col-sm-12 col-md-6">
                <div class="card ">
                    <div class="card-body employee-detail-body fulls-card emp-card">
                        <h5><?php echo e(__('Bank Account Detail')); ?></h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold"><?php echo e(__('Account Holder Name')); ?> : </strong>
                                    <span><?php echo e($employee->account_holder_name); ?></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm font-style">
                                    <strong class="font-bold"><?php echo e(__('Account Number')); ?> :</strong>
                                    <span><?php echo e($employee->account_number); ?></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold"><?php echo e(__('Bank Name')); ?> :</strong>
                                    <span><?php echo e($employee->bank_name); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><?php echo e(__('Cabang Tambahan')); ?></h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th style="width:25%"><?php echo e(__('Cabang')); ?></th>
                                        <th style="width:20%"><?php echo e(__('Departemen')); ?></th>
                                        <th style="width:20%"><?php echo e(__('Jabatan')); ?></th>
                                        <th style="width:15%"><?php echo e(__('Kode')); ?></th>
                                        <th style="width:20%"><?php echo e(__('ID Karyawan (Per Cabang)')); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $pad3 = fn($n) => str_pad((string)($n ?? 0), 3, '0', STR_PAD_LEFT);
                                    ?>

                                    <?php $__empty_1 = true; $__currentLoopData = $employee->branchRelations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <?php
                                            $branchName = optional($rel->branch)->name ?? '';
                                            $deptName   = optional($rel->department)->name ?? '';
                                            $desigName  = optional($rel->designation)->name ?? '';
                                            $code       = $rel->code ?? '';
                                            $seq        = (int)($rel->seq_order ?? 0);
                                            $empBrandId = $rel->employee_brand_id ?: ($code . $pad3($seq));
                                        ?>
                                        <tr>
                                            <td><?php echo e($branchName); ?></td>
                                            <td><?php echo e($deptName); ?></td>
                                            <td><?php echo e($desigName); ?></td>
                                            <td><code><?php echo e($code); ?></code></td>
                                            <td><strong><?php echo e($empBrandId); ?></strong></td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">
                                                <?php echo e(__('Belum ada cabang tambahan.')); ?>

                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
        

        
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5><?php echo e(__('Data Keluarga')); ?></h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th><?php echo e(__('Jenis Hubungan')); ?></th>
                                        <th><?php echo e(__('Nama')); ?></th>
                                        <th><?php echo e(__('Alamat')); ?></th>
                                        <th><?php echo e(__('Nomor HP')); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $employee->familyMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr>
                                            <td><?php echo e($member->relationship_type); ?></td>
                                            <td><?php echo e($member->name); ?></td>
                                            <td><?php echo e($member->address); ?></td>
                                            <td><?php echo e($member->phone_number); ?></td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr>
                                            <td colspan="4" class="text-center"><?php echo e(__('Belum ada data keluarga.')); ?></td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\hris_dsi_new\resources\views/employee/show.blade.php ENDPATH**/ ?>