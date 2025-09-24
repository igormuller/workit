<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProductInRequestItem extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('report_request_items', function (Blueprint $table) {
            $table->unsignedBigInteger('products_report_id')->nullable()->after('company_id');

            /** Foreign Keys */
            $table->foreign('products_report_id')->references('id')->on('products_report')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('report_request_items', function (Blueprint $table) {
            $table->dropForeign(['products_report_id']);
            $table->dropColumn('products_report_id');
        });
    }
}
