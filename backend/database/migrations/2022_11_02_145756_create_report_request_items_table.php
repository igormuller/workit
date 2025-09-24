<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReportRequestItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('report_request_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('report_request_id');
            $table->string('code')->nullable()->comment('codigo');
            $table->string('description')->nullable()->comment('descricao');
            $table->decimal('quantity', 20, 6)->nullable()->comment('quantidade');
            $table->decimal('value_unity', 20, 6)->nullable()->comment('valorunidade');
            $table->decimal('price_cost', 20, 6)->nullable()->comment('precocusto');
            $table->decimal('discount_item', 20, 6)->nullable()->comment('descontoItem');
            $table->string('unity')->nullable()->comment('un');
            $table->decimal('gross_weight', 20, 6)->nullable()->comment('pesoBruto');
            $table->decimal('width', 20, 6)->nullable()->comment('largura');
            $table->decimal('height', 20, 6)->nullable()->comment('altura');
            $table->decimal('depth', 20, 6)->nullable()->comment('profundidade');
            $table->string('unit_measure')->nullable()->comment('unidadeMedida');
            $table->text('detailed_description')->nullable()->comment('descricaoDetalhada');
            $table->timestamps();

            /** Foreign Keys */
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('report_request_id')->references('id')->on('report_requests')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('report_request_items');
    }
}
