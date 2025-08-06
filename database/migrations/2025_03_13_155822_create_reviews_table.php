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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->string('title', 191)->nullable();
            $table->string('email', 191)->nullable();
            $table->string('name', 191)->nullable();
            $table->string('country', 191)->nullable();
            $table->longText('review')->nullable();
            $table->tinyInteger('rating')->default(0);
            $table->string('image_name', 191)->nullable();
            $table->string('image_type', 191)->nullable();
            $table->string('image_size', 191)->nullable();
            $table->tinyInteger('status')->default(1);
            $table->tinyInteger('publish')->default(0);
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
        Schema::dropIfExists('reviews');
    }
};
