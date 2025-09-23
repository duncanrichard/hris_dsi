@extends('layouts.admin')

@section('page-title')
    {{ __('Employee') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Home') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ url('employee') }}">{{ __('Employee') }}</a></li>
    <li class="breadcrumb-item">{{ __('Manage Employee') }}</li>
@endsection

@section('action-button')
    <div class="float-end">
        @can('edit employee')
            <a href="{{ route('employee.edit', \Illuminate\Support\Facades\Crypt::encrypt($employee->id)) }}"
                data-bs-toggle="tooltip" title="{{ __('Edit') }}"class="btn btn-sm btn-primary">
                <i class="ti ti-pencil"></i>
            </a>
        @endcan
    </div>
    <div class="text-end mb-3">
        <div class="d-flex justify-content-end drp-languages">
            <ul class="list-unstyled mb-0 m-2">
                <li class="dropdown dash-h-item drp-language">
                    <a class="dash-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
                        role="button" aria-haspopup="false" aria-expanded="false">
                        <span class="drp-text hide-mob text-primary"> {{ __('Joining Letter') }}
                            <i class="ti ti-chevron-down drp-arrow nocolor hide-mob"></i>
                    </a>
                    <div class="dropdown-menu dash-h-dropdown">
                        <a href="{{ route('joiningletter.download.pdf', $employee->id) }}" class=" btn-icon dropdown-item"
                            data-bs-toggle="tooltip" data-bs-placement="top" target="_blanks"><i
                                class="ti ti-download ">&nbsp;</i>{{ __('PDF') }}</a>

                        <a href="{{ route('joininglatter.download.doc', $employee->id) }}" class=" btn-icon dropdown-item"
                            data-bs-toggle="tooltip" data-bs-placement="top" target="_blanks"><i
                                class="ti ti-download ">&nbsp;</i>{{ __('DOC') }}</a>
                    </div>
                </li>
            </ul>
            <ul class="list-unstyled mb-0 m-2">
                <li class="dropdown dash-h-item drp-language">
                    <a class="dash-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
                        role="button" aria-haspopup="false" aria-expanded="false">
                        <span class="drp-text hide-mob text-primary"> {{ __('Experience Certificate') }}
                            <i class="ti ti-chevron-down drp-arrow nocolor hide-mob"></i>
                    </a>
                    <div class="dropdown-menu dash-h-dropdown">
                        <a href="{{ route('exp.download.pdf', $employee->id) }}" class=" btn-icon dropdown-item"
                            data-bs-toggle="tooltip" data-bs-placement="top" target="_blanks"><i
                                class="ti ti-download ">&nbsp;</i>{{ __('PDF') }}</a>

                        <a href="{{ route('exp.download.doc', $employee->id) }}" class=" btn-icon dropdown-item"
                            data-bs-toggle="tooltip" data-bs-placement="top" target="_blanks"><i
                                class="ti ti-download ">&nbsp;</i>{{ __('DOC') }}</a>
                    </div>
                </li>
            </ul>
            <ul class="list-unstyled mb-0 m-2">
                <li class="dropdown dash-h-item drp-language">
                    <a class="dash-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
                        role="button" aria-haspopup="false" aria-expanded="false">
                        <span class="drp-text hide-mob text-primary"> {{ __('NOC') }}
                            <i class="ti ti-chevron-down drp-arrow nocolor hide-mob"></i>
                    </a>
                    <div class="dropdown-menu dash-h-dropdown">
                        <a href="{{ route('noc.download.pdf', $employee->id) }}" class=" btn-icon dropdown-item"
                            data-bs-toggle="tooltip" data-bs-placement="top" target="_blanks"><i
                                class="ti ti-download ">&nbsp;</i>{{ __('PDF') }}</a>

                        <a href="{{ route('noc.download.doc', $employee->id) }}" class=" btn-icon dropdown-item"
                            data-bs-toggle="tooltip" data-bs-placement="top" target="_blanks"><i
                                class="ti ti-download ">&nbsp;</i>{{ __('DOC') }}</a>
                    </div>
                </li>
            </ul>
        </div>
    </div>
@endsection

@section('content')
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
                        <h5>{{ __('Personal Detail') }}</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold">{{ __('Employee ID') }} : </strong>
                                    @php
                                        // Tampilkan id_emplloye_frontend; fallback ke $employeesId jika null/empty
                                        $frontendCode = $employee->id_emplloye_frontend ?: $employeesId;
                                    @endphp
                                    <span>{{ $frontendCode }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm font-style">
                                    <strong class="font-bold">{{ __('Name') }} :</strong>
                                    <span>{{ $employee->name }}</span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info text-sm font-style">
                                    <strong class="font-bold">{{ __('Email Personal') }} :</strong>
                                    <span>{{ $employee->personal_email ?? '-' }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm font-style">
                                    <strong class="font-bold">{{ __('NIK') }} :</strong>
                                    <span>{{ $employee->nik ?? '-' }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold">{{ __('Place of Birth') }} :</strong>
                                    <span>{{ $employee->pob ?? '-' }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold">{{ __('Date of Birth') }} :</strong>
                                    <span>{{ \Auth::user()->dateFormat($employee->dob) }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold">{{ __('Pendidikan') }} :</strong>
                                    <span>{{ $employee->education ?? '-' }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold">{{ __('Agama') }} :</strong>
                                    <span>{{ $employee->religion ?? '-' }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold">{{ __('Kewarganegaraan') }} :</strong>
                                    <span>{{ $employee->nationality ?? '-' }}</span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold">{{ __('Telepon Pribadi') }} :</strong>
                                    <span>{{ $employee->phone }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold">{{ __('Address') }} :</strong>
                                    <span>{{ $employee->address }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold">{{ __('Alamat Domisili') }} :</strong>
                                    <span>{{ $employee->domicile_address }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold">{{ __('Instagram') }} :</strong>
                                    <span>{{ $employee->instagram }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold">{{ __('Tiktok') }} :</strong>
                                    <span>{{ $employee->tiktok }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold">{{ __('Facebook') }} :</strong>
                                    <span>{{ $employee->facebook }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-6">
                <div class="card ">
                    <div class="card-body employee-detail-body fulls-card emp-card">
                        <h5>{{ __('Company Detail') }}</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info text-sm font-style">
                                    <strong class="font-bold">{{ __('Email Employee') }} :</strong>
                                    <span>{{ $employee->email }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold">{{ __('Telepon Kantor') }} :</strong>
                                    <span>{{ $employee->office_phone }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold">{{ __('Branch') }} : </strong>
                                    <span>{{ optional($employee->branch)->name ?? '' }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm font-style">
                                    <strong class="font-bold">{{ __('Department') }} :</strong>
                                    <span>{{ optional($employee->department)->name ?? '' }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold">{{ __('Designation') }} :</strong>
                                    <span>{{ optional($employee->designation)->name ?? '' }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold">{{ __('Date Of Joining') }} :</strong>
                                    <span>{{ \Auth::user()->dateFormat($employee->company_doj) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Document & Bank --}}
        <div class="row">
            <div class="col-sm-12 col-md-6">
                <div class="card">
                    <div class="card-body employee-detail-body fulls-card emp-card">
                        <h5>{{ __('Document Detail') }}</h5>
                        <hr>
                        <div class="row document-row-container">
                            @php
                                $employeedoc = $employee->documents()->pluck('document_value', 'document_id');
                                $logo = \App\Models\Utility::get_file('uploads/document');
                            @endphp
                            @if (!$documents->isEmpty())
                                @foreach ($documents as $key => $document)
                                    <div class="col-md-6">
                                        <div class="info text-sm">
                                            <strong class="font-bold">{{ $document->name }} : </strong>
                                            <span>
                                                @if (!empty($employeedoc[$document->id]))
                                                    <a href="{{ $logo . '/' . $employeedoc[$document->id] }}"
                                                    target="_blank"
                                                    class="document-link"
                                                    data-bs-toggle="tooltip"
                                                    data-bs-placement="top"
                                                    title="{{ $employeedoc[$document->id] }}">
                                                        {{ $employeedoc[$document->id] }}
                                                    </a>
                                                @else
                                                    -
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="text-center">
                                    {{ __('No Document Type Added.!') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @push('script-page')
                    <script>
                        $(function () {
                            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
                            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                                return new bootstrap.Tooltip(tooltipTriggerEl)
                            })
                        })
                    </script>
                @endpush
            </div>
            <div class="col-sm-12 col-md-6">
                <div class="card ">
                    <div class="card-body employee-detail-body fulls-card emp-card">
                        <h5>{{ __('Bank Account Detail') }}</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold">{{ __('Account Holder Name') }} : </strong>
                                    <span>{{ $employee->account_holder_name }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm font-style">
                                    <strong class="font-bold">{{ __('Account Number') }} :</strong>
                                    <span>{{ $employee->account_number }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info text-sm">
                                    <strong class="font-bold">{{ __('Bank Name') }} :</strong>
                                    <span>{{ $employee->bank_name }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ========================= CABANG TAMBAHAN ========================= --}}
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">{{ __('Cabang Tambahan') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th style="width:25%">{{ __('Cabang') }}</th>
                                        <th style="width:20%">{{ __('Departemen') }}</th>
                                        <th style="width:20%">{{ __('Jabatan') }}</th>
                                        <th style="width:15%">{{ __('Kode') }}</th>
                                        <th style="width:20%">{{ __('ID Karyawan (Per Cabang)') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $pad3 = fn($n) => str_pad((string)($n ?? 0), 3, '0', STR_PAD_LEFT);
                                    @endphp

                                    @forelse($employee->branchRelations as $rel)
                                        @php
                                            $branchName = optional($rel->branch)->name ?? '';
                                            $deptName   = optional($rel->department)->name ?? '';
                                            $desigName  = optional($rel->designation)->name ?? '';
                                            $code       = $rel->code ?? '';
                                            $seq        = (int)($rel->seq_order ?? 0);
                                            $empBrandId = $rel->employee_brand_id ?: ($code . $pad3($seq));
                                        @endphp
                                        <tr>
                                            <td>{{ $branchName }}</td>
                                            <td>{{ $deptName }}</td>
                                            <td>{{ $desigName }}</td>
                                            <td><code>{{ $code }}</code></td>
                                            <td><strong>{{ $empBrandId }}</strong></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">
                                                {{ __('Belum ada cabang tambahan.') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
        {{-- ======================= /CABANG TAMBAHAN ======================== --}}

        {{-- ======================== DATA KELUARGA ========================= --}}
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>{{ __('Data Keluarga') }}</h5>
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
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($employee->familyMembers as $member)
                                        <tr>
                                            <td>{{ $member->relationship_type }}</td>
                                            <td>{{ $member->name }}</td>
                                            <td>{{ $member->address }}</td>
                                            <td>{{ $member->phone_number }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">{{ __('Belum ada data keluarga.') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- ====================== /DATA KELUARGA ========================== --}}
    </div>
</div>
@endsection
