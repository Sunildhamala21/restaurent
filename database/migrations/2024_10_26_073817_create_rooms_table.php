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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name', 191)->nullable();
            $table->text('sub_title')->nullable();
            $table->string('slug', 191)->nullable();
            $table->longText('description')->nullable();
            $table->integer('no_of_beds')->default(1);
            $table->integer('max_people')->default(1);
            $table->mediumText('area')->nullable();
            $table->mediumText('beds')->nullable();
            $table->mediumText('general')->nullable();
            $table->mediumText('furniture')->nullable();
            $table->mediumText('food_kitchen')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->tinyInteger('show_status')->default(1);
            $table->tinyInteger('block_1')->default(0);
            $table->tinyInteger('block_2')->default(0);
            $table->double('price', 8, 2)->default(0);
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
        Schema::dropIfExists('rooms');
    }
};
