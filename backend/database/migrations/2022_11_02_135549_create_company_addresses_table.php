<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompanyAddressesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('company_addresses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->string('nickname');
            $table->string('zip_code');
            $table->string('state');
            $table->string('city');
            $table->string('district');
            $table->string('street');
            $table->bigInteger('number');
            $table->longText('complement')->nullable();
            $table->timestamps();
            $table->softDeletes();

            /** Uniques */
            $table->unique('company_id','nickname');

            /** Indexes */
            $table->index('zip_code');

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
        Schema::dropIfExists('company_addresses');
    }
}
