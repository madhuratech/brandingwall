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
        Schema::create('shop_locations', function (Blueprint $table) {
            $table->id();
            $table->string('country');
            $table->string('state');
            $table->string('district');
            $table->string('area');
            $table->string('pincode');
            $table->integer('total_slots')->default(20);
            $table->integer('booked_slots')->default(0);
            $table->timestamps();
            
            $table->unique(['country', 'state', 'district', 'area', 'pincode'], 'unique_location_pincode');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('shop_locations');
    }
};
