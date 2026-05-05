<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('report_id')->unique();
            $table->string('title');
            $table->foreignId('unit_id')->nullable()->constrained('units')->nullOnDelete();
            $table->string('type');
            $table->date('date_range_start')->nullable();
            $table->date('date_range_end')->nullable();
            $table->string('format');
            $table->json('config')->nullable();
            $table->string('status')->default('pending');
            $table->string('file_path')->nullable();
            $table->integer('file_size')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('reports');
    }
};
