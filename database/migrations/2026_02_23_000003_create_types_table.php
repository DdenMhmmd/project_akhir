<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('types', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();
            $table->string('nama', 100)->unique();
            $table->text('deskripsi')->nullable();
            $table->string('icon', 50)->nullable()->default('category');
            $table->string('warna', 20)->nullable()->default('#38bdf8');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('is_active');
            $table->index('kode');
            $table->index('nama');
        });
    }

    public function down()
    {
        Schema::dropIfExists('types');
    }
};
