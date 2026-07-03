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
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->uuid('country_id')->unique();
            $table->string('country_name', 150)->nullable();
            $table->string('code_alpha_2', 16)->nullable();
            $table->string('code_alpha_3', 36)->nullable();
            $table->string('phone_code', 8)->nullable();
            $table->string('capital', 100)->nullable();
            $table->string('currency', 36)->nullable();
            $table->string('currency_symbol', 36)->nullable();
            $table->string('continent', 100)->nullable();
            $table->string('continent_code', 36)->nullable();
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
        Schema::dropIfExists('countries');
    }
};
