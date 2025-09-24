<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReportRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('report_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('report_customer_id');
            $table->string('store_order_number')->nullable()->comment('numeroPedidoLoja');
            $table->string('seller')->nullable()->comment('vendedor');
            $table->decimal('freight_value', 20, 6)->nullable()->comment('valorfrete');
            $table->decimal('discount', 20, 6)->nullable()->comment('desconto');
            $table->decimal('total_products', 20, 6)->nullable()->comment('totalprodutos');
            $table->decimal('total_sale', 20, 6)->nullable()->comment('totalvenda');
            $table->string('number', 20)->nullable()->comment('numero');
            $table->date('date')->nullable()->comment('data');
            $table->date('expected_date')->nullable()->comment('dataPrevista');
            $table->string('situation')->nullable()->comment('situacao');
            $table->bigInteger('store')->nullable()->comment('loja');
            $table->string('type_integration')->nullable()->comment('tipoIntegracao');
            $table->longText('observations')->nullable()->comment('observacoes');
            $table->longText('internal_observations')->nullable()->comment('observacaointerna');
            $table->timestamps();

            /** Foreign Keys */
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('report_customer_id')->references('id')->on('report_customers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('report_requests');
    }
}
