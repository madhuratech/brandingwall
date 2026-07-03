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
        Schema::table('shop_keepers', function (Blueprint $table) {
            $table->string('profile_img')->nullable()->after('phone_number');
            $table->foreignId('country_id')->nullable()->after('password');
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
        Schema::table('shop_keepers', function (Blueprint $table) {
            $table->dropColumn('profile_img');
            $table->dropColumn('country_id');
            $table->dropColumn('state_id');
            $table->dropColumn('city_id');
            $table->dropColumn('address_line_1');
            $table->dropColumn('address_line_2');
            $table->dropColumn('pincode');
        });
    }
};
