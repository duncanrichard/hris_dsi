<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('employee_branch_relations', function (Blueprint $table) {
            $table->id();

            // karyawan pemilik relasi (FK ke employees.id)
            $table->unsignedBigInteger('employee_id');

            // cabang/brand (FK ke branches.id)
            $table->unsignedBigInteger('branch_id');

            // optional turunan organisasi
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('designation_id')->nullable();

            // prefix code per cabang (misal: "ABC")
            $table->string('code', 20)->nullable();

            // urutan per cabang, mulai dari 0/1 sesuai kebutuhan
            $table->unsignedInteger('seq_order')->default(0);

            // ID unik karyawan per cabang = code + LPAD(seq_order,3,'0') => contoh: ABC007
            $table->string('employee_brand_id', 64)->nullable();

            // scoping perusahaan
            $table->unsignedBigInteger('created_by')->index();

            $table->timestamps();

            $table->foreign('employee_id')->references('id')->on('employees')->cascadeOnDelete();
            $table->foreign('branch_id')->references('id')->on('branches')->restrictOnDelete();

            // Cegah duplikasi pada satu cabang (per perusahaan)
            $table->unique(['created_by','branch_id','seq_order'], 'uniq_branch_seq_per_company');

            // ID per cabang mesti unik juga (kalau diisi)
            $table->unique(['created_by','employee_brand_id'], 'uniq_emp_brand_id_per_company');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_branch_relations');
    }
};
