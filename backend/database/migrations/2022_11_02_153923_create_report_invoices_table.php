<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReportInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('report_invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('report_request_id');
            $table->string('serie')->nullable()->comment('serie');
            $table->string('number')->nullable()->comment('numero');
            $table->timestamp('inssuance_date')->nullable()->comment('dataEmissao');
            $table->string('situation')->nullable()->comment('situacao');
            $table->string('accessKey')->nullable()->comment('chaveAcesso');
            $table->decimal('invoice_value', 20, 6)->nullable()->comment('valorNota');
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
        Schema::dropIfExists('report_invoices');
    }
}
