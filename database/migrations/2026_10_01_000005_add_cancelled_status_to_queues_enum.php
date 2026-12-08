<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Kolom queues.status adalah ENUM, jadi nilai baru "cancelled" harus
 * ditambahkan lewat ALTER, bukan sekadar update baris.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement(
            "ALTER TABLE queues MODIFY COLUMN status "
            . "ENUM('pending','active','called','completed','skipped','expired','cancelled') "
            . "NOT NULL DEFAULT 'pending'"
        );
    }

    public function down(): void
    {
        DB::statement(
            "ALTER TABLE queues MODIFY COLUMN status "
            . "ENUM('pending','active','called','completed','skipped','expired') "
            . "NOT NULL DEFAULT 'pending'"
        );
    }
};
