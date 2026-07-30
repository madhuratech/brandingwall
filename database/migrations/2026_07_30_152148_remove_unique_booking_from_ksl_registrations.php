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
            $table->dropUnique('unique_booking');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ksl_registrations', function (Blueprint $table) {
            $table->unique(['location', 'category'], 'unique_booking');
        });
    }
};
