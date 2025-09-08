<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Attempt to drop FK and unique safely
        try { DB::statement('ALTER TABLE enrollments DROP FOREIGN KEY enrollments_jlpt_class_id_foreign'); } catch (\Throwable $e) {}
        try { DB::statement('ALTER TABLE enrollments DROP INDEX enrollments_user_id_jlpt_class_id_unique'); } catch (\Throwable $e) {}

        // Modify column to nullable via raw SQL for better cross-compatibility
        if (Schema::hasColumn('enrollments', 'jlpt_class_id')) {
            // MySQL syntax
            try { DB::statement('ALTER TABLE enrollments MODIFY jlpt_class_id BIGINT UNSIGNED NULL'); } catch (\Throwable $e) {}
        }

        // Recreate constraints; ignore if already exist
        try { DB::statement('ALTER TABLE enrollments ADD CONSTRAINT enrollments_jlpt_class_id_foreign FOREIGN KEY (jlpt_class_id) REFERENCES jlpt_classes(id) ON DELETE CASCADE'); } catch (\Throwable $e) {}
        try { DB::statement('ALTER TABLE enrollments ADD UNIQUE enrollments_user_id_jlpt_class_id_unique (user_id, jlpt_class_id)'); } catch (\Throwable $e) {}
        if (Schema::hasColumn('enrollments', 'ssw_class_id')) {
            try { DB::statement('ALTER TABLE enrollments ADD UNIQUE enrollments_user_id_ssw_class_id_unique (user_id, ssw_class_id)'); } catch (\Throwable $e) {}
        }
    }

    public function down(): void
    {
        // Down: best-effort revert
        try { DB::statement('ALTER TABLE enrollments DROP INDEX enrollments_user_id_ssw_class_id_unique'); } catch (\Throwable $e) {}
        try { DB::statement('ALTER TABLE enrollments DROP INDEX enrollments_user_id_jlpt_class_id_unique'); } catch (\Throwable $e) {}
        try { DB::statement('ALTER TABLE enrollments DROP FOREIGN KEY enrollments_jlpt_class_id_foreign'); } catch (\Throwable $e) {}
        try { DB::statement('ALTER TABLE enrollments MODIFY jlpt_class_id BIGINT UNSIGNED NOT NULL'); } catch (\Throwable $e) {}
        try { DB::statement('ALTER TABLE enrollments ADD CONSTRAINT enrollments_jlpt_class_id_foreign FOREIGN KEY (jlpt_class_id) REFERENCES jlpt_classes(id) ON DELETE CASCADE'); } catch (\Throwable $e) {}
        try { DB::statement('ALTER TABLE enrollments ADD UNIQUE enrollments_user_id_jlpt_class_id_unique (user_id, jlpt_class_id)'); } catch (\Throwable $e) {}
    }
};


