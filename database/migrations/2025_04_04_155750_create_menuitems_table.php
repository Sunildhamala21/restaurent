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
        Schema::create('menuitems', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->longText('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->string('slug')->nullable();
            $table->text('quantity')->nullable();
            $table->unsignedInteger('price')->nullable();
            $table->unsignedInteger('offer_price')->nullable();
            $table->integer('menu_category_id')->nullable();
            $table->string('image_name');
            $table->string('image_alt')->nullable();
            $table->tinyInteger('block_1')->default(0);
            $table->tinyInteger('status')->default(1);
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
        Schema::dropIfExists('menuitems');
    }
};
