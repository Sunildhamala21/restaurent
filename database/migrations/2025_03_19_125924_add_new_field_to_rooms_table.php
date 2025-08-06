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
        Schema::table('rooms', function (Blueprint $table) {
            $table->boolean('telephone')->default(false);
            $table->boolean('room_service')->default(false);
            $table->boolean('balcony')->default(false);
            $table->boolean('nosmoking')->default(false);
            $table->boolean('pool')->default(false);
            $table->boolean('beachview')->default(false);
            $table->boolean('freenewspaper')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('rooms', function (Blueprint $table) {
            //
        });
    }
};
