<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pembatalan antrean oleh petugas loket (mis. salah input walk-in atau
 * pelanggan membatalkan). Dibedakan dari "dilewati" (tidak hadir) dan
 * "kedaluwarsa" (tidak check-in) agar laporan tetap jujur.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('queues', function (Blueprint $table) {
            $table->timestamp('cancelled_at')->nullable()->after('expired_at');
        });
    }

    public function down(): void
    {
        Schema::table('queues', function (Blueprint $table) {
            $table->dropColumn('cancelled_at');
        });
    }
};
