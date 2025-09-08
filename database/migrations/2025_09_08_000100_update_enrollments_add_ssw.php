<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->unsignedBigInteger('ssw_class_id')->nullable()->after('jlpt_class_id');
            $table->foreign('ssw_class_id')->references('id')->on('ssw_classes')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropForeign(['ssw_class_id']);
            $table->dropColumn('ssw_class_id');
        });
    }
};


