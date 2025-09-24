<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompaniesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('fantasy_name')->nullable();
            $table->string('owner_code')->unique();
            $table->string('state_code')->nullable();
            $table->string('municipal_code')->nullable();
            $table->string('email')->nullable();
            $table->string('apiKey')->nullable();
            $table->timestamp('valid_until')->nullable();
            $table->text('image')->nullable();
            $table->timestamps();
            $table->softDeletes();

            /** Indexes */
            $table->index('state_code');
            $table->index('municipal_code');
            $table->index('email');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('companies');
    }
}
