<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReportTransportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('report_transports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('report_request_id');
            $table->unsignedBigInteger('report_transport_address_id')->nullable();
            $table->string('shipping_company_name')->nullable()->comment('transportadora');
            $table->string('owner_code')->nullable()->comment('cnpj');
            $table->string('type_freight')->nullable()->comment('tipo_frete');
            $table->timestamps();

            /** Foreign Keys */
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('report_request_id')->references('id')->on('report_requests')->onDelete('cascade');
            // $table->foreign('report_transport_address_id')->references('id')->on('report_transport_addresses')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('report_transports');
    }
}
