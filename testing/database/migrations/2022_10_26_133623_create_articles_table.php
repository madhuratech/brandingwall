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
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->uuid('article_id')->unique();
            $table->foreignId('user_id')->nullable();
            $table->string('article_title')->nullable();
            $table->string('url_slug')->nullable();
            $table->longText('content')->nullable();
            $table->unsignedSmallInteger('article_type')->nullable();
            $table->string('navigation_link')->nullable();
            $table->string('tags')->nullable();
            $table->string('keywords')->nullable();
            $table->unsignedTinyInteger('article_format')->default(1)->comment('1 => Text, 2 => Media File, 3 => Media URL');
            $table->dateTimeTz('created_date')->useCurrent();
            $table->unsignedTinyInteger('status')->nullable()->default(ITEM_STATUS_ACTIVE)->comment('0 = Inactive, 1 = Active');
            $table->unsignedTinyInteger('is_live')->nullable()->default(ITEM_STATUS_ACTIVE)->comment('0 = Inactive, 1 = Active');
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
        Schema::dropIfExists('articles');
    }
};
