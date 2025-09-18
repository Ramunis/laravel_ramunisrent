<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->string('adres');
            $table->integer('sq');
            $table->integer('level');
            $table->integer('term');
            $table->integer('price');
            $table->boolean('isarchive');
            $table->string('img');
            $table->timestamps();

            $table->unsignedBigInteger('servic_id')->nullable();
            $table->index('servic_id','contract_servic_idx');
            $table->foreign('servic_id','contract_servic_fk')->on('servics')->references('id');

            $table->unsignedBigInteger('district_id')->nullable();
            $table->index('district_id','contract_district_idx');
            $table->foreign('district_id','contract_district_fk')->on('districts')->references('id');

            $table->unsignedBigInteger('userprofile_id')->nullable();
            $table->index('userprofile_id','contract_userprofile_idx');
            $table->foreign('userprofile_id','contract_userprofile_fk')->on('userprofiles')->references('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
