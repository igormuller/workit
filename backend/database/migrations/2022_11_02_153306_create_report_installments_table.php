<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReportInstallmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('report_installments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('report_request_id');
            $table->unsignedBigInteger('report_form_payment_id');
            $table->string('release_code')->nullable()->comment('idLancamento');
            $table->decimal('value', 20, 6)->nullable()->comment('valor');
            $table->timestamp('due_date')->nullable()->comment('dataVencimento');
            $table->longText('observation', 20, 6)->nullable()->comment('obs');
            $table->string('destination')->nullable()->comment('destino');
            $table->timestamps();

            /** Foreign Keys */
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('report_request_id')->references('id')->on('report_requests')->onDelete('cascade');
            $table->foreign('report_form_payment_id')->references('id')->on('report_form_payments')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('report_installments');
    }
}
