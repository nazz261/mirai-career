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
        // Update existing news records that have full URLs to just store the path
        \DB::table('news')
            ->whereNotNull('thumbnail_url')
            ->where('thumbnail_url', 'like', '%storage/%')
            ->update([
                'thumbnail_url' => \DB::raw("REPLACE(thumbnail_url, '" . asset('storage/') . "', '')")
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration is not easily reversible as we don't know the original URLs
        // If you need to reverse, you would need to manually restore the full URLs
    }
};
