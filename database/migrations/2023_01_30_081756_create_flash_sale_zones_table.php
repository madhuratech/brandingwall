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
        Schema::create('flash_sale_zones', function (Blueprint $table) {
            $table->id();
            $table->uuid('flash_sale_zone_id')->unique();
            $table->foreignId('flash_sale_id')->nullable();
            $table->foreignId('zone_id')->nullable();
            $table->unsignedTinyInteger('status')->nullable()->default(ITEM_STATUS_ACTIVE)->comment('0 = Inactive, 1 = Active');
            $table->timestamps();
            $table->softDeletes($column = 'deleted_at', $precision = 0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('flash_sale_zones');
    }
};
