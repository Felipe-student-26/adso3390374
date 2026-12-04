<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('name');
            $table->string('image')-> default('no-image.png');
            $table->string('kind');
            $table->float('weight');
            $table->float('age');
            $table->string('breed');
            $table->string('location');
            $table->text('description');
            $table->boolean('is_active')-> default(1);
            $table->boolean('is_adopted')-> default(0);
            $table->boolean('status')-> default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
