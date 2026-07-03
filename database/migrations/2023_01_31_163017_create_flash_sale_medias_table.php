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
        Schema::create('flash_sale_medias', function (Blueprint $table) {
            $table->id();
            $table->uuid('flash_sale_media_id')->unique();
            $table->foreignId('flash_sale_id')->nullable();
            $table->unsignedSmallInteger('media_type')->comment('1 => Image, 2 => Video, 3 => Audio, 4 => Docs(PDF/Excel), 5 => Links');
            $table->text('media_path')->nullable();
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
        Schema::dropIfExists('flash_sale_medias');
    }
};
