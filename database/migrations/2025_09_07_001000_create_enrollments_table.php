<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('enrollments')) {
            Schema::create('enrollments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('jlpt_class_id')->constrained('jlpt_classes')->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['user_id', 'jlpt_class_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};


