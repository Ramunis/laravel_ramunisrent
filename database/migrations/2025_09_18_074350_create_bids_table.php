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
        Schema::create('bids', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->unsignedBigInteger('contract_id')->nullable();
            $table->index('contract_id','bid_contract_idx');
            $table->foreign('contract_id','bid_contract_fk')->on('contracts')->references('id');

            $table->unsignedBigInteger('userclient_id')->nullable();
            $table->index('userclient_id','contract_userclient_idx');
            $table->foreign('userclient_id','contract_userclient_fk')->on('userprofiles')->references('id');

            $table->unsignedBigInteger('userowner_id')->nullable();
            $table->index('userowner_id','contract_userowner_idx');
            $table->foreign('userowner_id','contract_userowner_fk')->on('userprofiles')->references('id');

            $table->unsignedBigInteger('status_id')->nullable();
            $table->index('status_id','bid_status_idx');
            $table->foreign('status_id','bid_status_fk')->on('statuses')->references('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bids');
    }
};
