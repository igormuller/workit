<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReportVolumesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('report_volumes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('report_transport_id');
            $table->unsignedBigInteger('report_shipping_volume_id')->nullable();
            $table->unsignedBigInteger('report_dimension_volume_id');
            $table->string('code')->nullable()->comment('id');
            $table->string('service_code')->nullable()->comment('idServico');
            $table->string('service')->nullable()->comment('servico');
            $table->string('tracking_code')->nullable()->comment('codigoRastreamento');
            $table->timestamp('departure_code')->nullable()->comment('codigoSaida');
            $table->string('expected_delivery_time')->nullable()->comment('prazoEntregaPrevisto');
            $table->decimal('estimated_freight_value', 20, 6)->nullable()->comment('valorFretePrevisto');
            $table->decimal('declared_value', 20, 6)->nullable()->comment('valorDeclarado');
            $table->text('tracking_url')->nullable()->comment('urlRastreamento');
            $table->timestamps();

            /** Foreign Keys */
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('report_transport_id')->references('id')->on('report_transports')->onDelete('cascade');
            // $table->foreign('report_shipping_volume_id')->references('id')->on('report_shipping_volumes')->onDelete('cascade');
            $table->foreign('report_dimension_volume_id')->references('id')->on('report_dimension_volumes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('report_volumes');
    }
}
