<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBrandEmployeePrefixesTable extends Migration
{
    public function up()
    {
        Schema::create('brand_employee_prefixes', function (Blueprint $table) {
            $table->id();

            // Relasi ke branches (brand)
            $table->foreignId('brand_id')
                  ->constrained('branches')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            // Prefix kode karyawan untuk brand tsb
            $table->string('employee_prefix', 50);

            // Pemilik data (multi-tenant sesuai pola created_by di settings)
            $table->unsignedBigInteger('created_by')->index();

            $table->timestamps();

            // Unik per brand per owner
            $table->unique(['brand_id', 'created_by'], 'uniq_brand_owner');
        });
    }

    public function down()
    {
        Schema::dropIfExists('brand_employee_prefixes');
    }
}
