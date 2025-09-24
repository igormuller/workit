<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReportCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('report_customers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->string('code', 30)->nullable()->comment('id');
            $table->string('name')->nullable()->comment('nome');
            $table->string('owner_code')->nullable()->comment('cnpj');
            $table->string('state_code')->nullable()->comment('ie');
            $table->string('general_registration')->nullable()->comment('rg');
            $table->string('street')->nullable()->comment('endereco');
            $table->string('number', 20)->nullable()->comment('numero');
            $table->longText('complement')->nullable()->comment('complemento');
            $table->string('city')->nullable()->comment('cidade');
            $table->string('district')->nullable()->comment('bairro');
            $table->string('zip_code')->nullable()->comment('cep');
            $table->string('state')->nullable()->comment('uf');
            $table->string('email')->nullable()->comment('email');
            $table->string('mobile')->nullable()->comment('celular');
            $table->string('phone')->nullable()->comment('fone');
            $table->timestamps();

            /** Foreign Keys */
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('report_customers');
    }
}
