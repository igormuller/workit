<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ProductsReport extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products_report', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->string('description');
            $table->string('brand')->nullable();
            $table->unsignedBigInteger('category_id');
            $table->timestamps();

            /** Foreign Keys */
            $table->foreign('category_id')->references('id')->on('product_categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products_report');
        
    }
}
