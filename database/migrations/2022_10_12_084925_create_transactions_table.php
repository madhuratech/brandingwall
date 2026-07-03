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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->uuid('transaction_id')->unique();
            $table->foreignId('user_id')->nullable();
            $table->foreignId('package_id')->nullable();
            $table->double('amount_paid', 20, 4)->nullable();
            $table->string('package_name')->nullable();
            $table->bigInteger('validity_days')->nullable();
            $table->bigInteger('post_count')->nullable();
            $table->string('reference_id')->nullable();
            $table->string('from_id')->nullable();
            $table->string('transaction_file')->nullable();
            $table->dateTime('transaction_datetime')->nullable();
            $table->dateTime('paid_datetime')->nullable();
            $table->unsignedTinyInteger('status')->default(PACKAGE_PAYMENT_STATUS_PENDING);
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
        Schema::dropIfExists('transactions');
    }
};
