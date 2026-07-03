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
        Schema::table('companies', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('shop_keeper_id');
            $table->string('business_type')->nullable()->after('title');
            $table->string('cover_img')->nullable()->after('comapny_logo');
            $table->string('youtube_link')->nullable()->after('pincode');
            $table->string('facebook_link')->nullable()->after('pincode');
            $table->string('twitter_link')->nullable()->after('pincode');
            $table->string('linkedin_link')->nullable()->after('pincode');
            $table->string('whatsapp_link')->nullable()->after('pincode');
            $table->string('instagram_link')->nullable()->after('pincode');
            $table->string('website')->nullable()->after('pincode');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn('user_id');
            $table->dropColumn('business_type');
            $table->dropColumn('cover_img');
            $table->dropColumn('youtube_link');
            $table->dropColumn('facebook_link');
            $table->dropColumn('twitter_link');
            $table->dropColumn('linkedin_link');
            $table->dropColumn('whatsapp_link');
            $table->dropColumn('instagram_link');
            $table->dropColumn('website');
        });
    }
};
