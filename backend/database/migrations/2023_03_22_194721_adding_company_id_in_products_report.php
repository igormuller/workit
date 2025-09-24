<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddingCompanyIdInProductsReport extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('products_report', function (Blueprint $table) {
            $table->unsignedBigInteger('company_id')->after('id');
            $table->bigInteger('bling_id')->after('company_id')->comment('Id do Bling! do produto');
            $table->string('code')->nullable()->change();
            $table->string('brand')->nullable()->change();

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
        Schema::table('products_report', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
            $table->dropColumns(['company_id', 'bling_id']);
        });
    }
}
