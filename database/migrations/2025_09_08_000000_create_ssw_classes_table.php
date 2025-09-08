<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ssw_classes', function (Blueprint $table) {
            $table->id();
            $table->string('program'); // e.g., Nursing Care, Construction
            $table->string('day');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('teacher');
            $table->string('location');
            $table->unsignedInteger('seats')->default(0);
            $table->decimal('price', 12, 2)->default(0);
            $table->enum('status', ['available', 'full'])->default('available');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ssw_classes');
    }
};


