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
        Schema::create('shop_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number')->unique();
            $table->string('shop_name');
            $table->string('owner_name');
            $table->string('mobile_number');
            $table->string('email');
            $table->text('complete_address');
            $table->string('category');
            $table->foreignId('shop_location_id')->nullable()->constrained('shop_locations')->onDelete('set null');
            $table->foreignId('membership_plan_id')->nullable()->constrained('membership_plans')->onDelete('set null');
            $table->decimal('amount_paid', 10, 2)->nullable();
            $table->string('payment_status')->default('Pending');
            $table->string('registration_status')->default('Pending');
            $table->date('membership_start_date')->nullable();
            $table->date('membership_end_date')->nullable();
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
        Schema::dropIfExists('shop_registrations');
    }
};
