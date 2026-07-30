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
        Schema::table('ksl_registrations', function (Blueprint $table) {
            $table->foreignId('ksl_membership_id')->nullable()->constrained('ksl_memberships')->onDelete('set null');
            $table->string('registration_number')->nullable()->unique();
            $table->decimal('amount_paid', 10, 2)->nullable();
            $table->string('payment_status')->default('Pending');
            $table->string('registration_status')->default('Pending');
            $table->date('membership_start_date')->nullable();
            $table->date('membership_end_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};
