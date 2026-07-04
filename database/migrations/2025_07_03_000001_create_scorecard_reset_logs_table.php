<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('scorecard_reset_logs', function (Blueprint $table) {
            $table->id();
            $table->string('admin_name');
            $table->string('action');
            $table->timestamp('reset_date');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('scorecard_reset_logs');
    }
};