<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReportDimensionVolumesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('report_dimension_volumes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->decimal('weight', 20, 6)->nullable()->comment('peso');
            $table->decimal('height', 20, 6)->nullable()->comment('altura');
            $table->decimal('width', 20, 6)->nullable()->comment('largura');
            $table->decimal('length', 20, 6)->nullable()->comment('comprimento');
            $table->decimal('diameter', 20, 6)->nullable()->comment('diamentro');
            $table->timestamps();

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
        Schema::dropIfExists('report_dimension_volumes');
    }
}
