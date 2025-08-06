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
        Schema::create('dining_image', function (Blueprint $table) {
            $table->id();
            $table->integer('dining_id')->nullable();
            $table->string('image_name')->nullable();
            $table->string('image_type')->nullable();
            $table->integer('order_by')->default(100)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('dining_image');
    }
};
