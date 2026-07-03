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
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedTinyInteger('is_agreed')->default(0)->after('phone_number');
            $table->date('dob')->nullable()->after('is_agreed');            
            $table->string('profile_img')->nullable()->after('dob');
            $table->unsignedTinyInteger('gender')->nullable()->after('profile_img');
            $table->foreignId('country_id')->nullable()->after('gender');
            $table->foreignId('state_id')->nullable()->after('country_id');
            $table->foreignId('city_id')->nullable()->after('state_id');
            $table->string('address_line_1')->nullable()->after('city_id');
            $table->string('address_line_2')->nullable()->after('address_line_1');
            $table->string('pincode', 20)->nullable()->after('address_line_2');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
