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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->uuid('company_id')->unique();
            $table->foreignId('shop_keeper_id')->nullable();
            $table->string('company_name')->nullable();
            $table->string('title')->nullable();
            $table->string('comapny_logo')->nullable();
            $table->string('description')->nullable();
            $table->string('keywords')->nullable();
            $table->string('registration_certificate')->nullable();
            $table->string('gst_pan')->nullable();
            $table->date('starts_at')->nullable();
            $table->foreignId('country_id')->nullable();
            $table->foreignId('state_id')->nullable();
            $table->foreignId('city_id')->nullable();
            $table->string('address_line_1')->nullable();
            $table->string('address_line_2')->nullable();
            $table->string('pincode', 20)->nullable();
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
        Schema::dropIfExists('companies');
    }
};
