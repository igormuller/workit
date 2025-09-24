<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCnpjsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cnpjs', function (Blueprint $table) {
            $table->id();
            $table->string('cnpj')->unique();
            $table->string('company_name')->nullable();
            $table->string('fantasy_name')->nullable();
            $table->string('status')->nullable();
            $table->string('email')->nullable();
            $table->date('open_date')->nullable();
            $table->string('zipcode')->nullable();
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->string('district')->nullable();
            $table->string('street')->nullable();
            $table->integer('number')->nullable();
            $table->longText('complement')->nullable();
            $table->string('ddd', 2)->nullable();
            $table->string('phone')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cnpjs');
    }
}
