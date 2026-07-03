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
        Schema::create('flash_sales', function (Blueprint $table) {
            $table->id();
            $table->uuid('flash_sale_id')->unique();
            $table->foreignId('user_id')->nullable();
            $table->string('url_slug')->nullable();
            $table->string('title')->nullable();
            $table->string('content', 200)->nullable();
            $table->unsignedBigInteger('usage_limit')->nullable();
            $table->unsignedSmallInteger('sale_type')->nullable();
            $table->double('discount', 20,2)->nullable();            
            $table->double('amount',20,2)->nullable();
            $table->double('sale_amount',20,2)->nullable();
            $table->string('navigation_link')->nullable();
            $table->string('keywords')->nullable();
            $table->dateTimeTz('expiry_date')->nullable();
            $table->unsignedBigInteger('order_no')->default(0);
            $table->unsignedTinyInteger('is_expired')->default(1);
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
        Schema::dropIfExists('flash_sales');
    }
};
