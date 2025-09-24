<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReportTransportAddressesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('report_transport_addresses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->string('name')->nullable()->comment('nome');
            $table->string('street')->nullable()->comment('endereco');
            $table->string('number', 20)->nullable()->comment('numero');
            $table->longText('complement')->nullable()->comment('complemento');
            $table->string('city')->nullable()->comment('cidade');
            $table->string('district')->nullable()->comment('bairro');
            $table->string('zip_code')->nullable()->comment('cep');
            $table->string('state')->nullable()->comment('uf');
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
        Schema::dropIfExists('report_transport_addresses');
    }
}
