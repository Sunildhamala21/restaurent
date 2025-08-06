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
        Schema::create('dinings', function (Blueprint $table) {
            $table->id();
            $table->string('name', 191)->nullable();
            $table->text('sub_title')->nullable();
            $table->string('slug', 191)->nullable();
            $table->longText('description')->nullable();
            $table->mediumText('cuisine')->nullable();
            $table->mediumText('capacity')->nullable();
            $table->mediumText('facilities')->nullable();
            $table->string('contact', 191)->nullable();
            $table->string('days', 191)->nullable();
            $table->string('open_close_time', 191)->nullable();
            $table->string('saturday', 191)->nullable();
            $table->string('saturday_open_close_time', 191)->nullable();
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
        Schema::dropIfExists('dinings');
    }
};
