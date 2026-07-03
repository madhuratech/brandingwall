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
            $table->string('profession')->nullable()->after('name');
            $table->string('cover_img')->nullable()->after('profile_img');
            $table->string('description')->nullable()->after('cover_img');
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
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('profession');
            $table->dropColumn('cover_img');
            $table->dropColumn('description');
            $table->dropColumn('youtube_link');
            $table->dropColumn('facebook_link');
            $table->dropColumn('twitter_link');
            $table->dropColumn('linkedin_link');
            $table->dropColumn('website');
        });
    }
};
