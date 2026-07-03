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
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->uuid('package_id')->unique();
            $table->string('package_name')->nullable();
            $table->bigInteger('validity_days')->nullable();
            $table->bigInteger('post_count')->nullable();
            $table->double('amount', 20,4)->nullable();
            $table->unsignedTinyInteger('status')->default(ITEM_STATUS_ACTIVE);
            $table->timestamps();
            $table->softDeletesTz($column = 'deleted_at', $precision = 0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('packages');
    }
};
