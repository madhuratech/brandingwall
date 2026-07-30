<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ksl_location_slots', function (Blueprint $table) {
            $table->id();
            $table->string('pincode')->unique();
            $table->string('location_name')->nullable();
            $table->integer('total_slots')->default(20);
            $table->integer('booked_slots')->default(0);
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
        Schema::dropIfExists('ksl_location_slots');
    }
};
