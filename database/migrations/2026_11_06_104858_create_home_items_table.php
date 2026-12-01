<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_items', function (Blueprint $table) {
            $table->id();
            $table->string('group')->index();          // informasi | layanan
            $table->string('key')->nullable();         // kunci gambar bawaan di public/images/{group}/{key}.png
            $table->string('title');
            $table->string('url')->nullable();         // /path, https://..., atau #
            $table->string('image')->nullable();       // path di storage/app/public
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_items');
    }
};