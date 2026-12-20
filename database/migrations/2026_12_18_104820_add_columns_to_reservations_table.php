<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            if (! Schema::hasColumn('reservations', 'table_id')) {
                $table->foreignId('table_id')->nullable()->after('id')->constrained('tables')->nullOnDelete();
            }
            if (! Schema::hasColumn('reservations', 'nama_tamu')) {
                $table->string('nama_tamu', 120)->nullable()->after('table_id');
            }
            if (! Schema::hasColumn('reservations', 'telepon')) {
                $table->string('telepon', 30)->nullable()->after('nama_tamu');
            }
            if (! Schema::hasColumn('reservations', 'waktu_reservasi')) {
                $table->dateTime('waktu_reservasi')->nullable()->after('telepon');
            }
            if (! Schema::hasColumn('reservations', 'status')) {
                $table->string('status', 30)->default('booked')->after('waktu_reservasi');
            }
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            if (Schema::hasColumn('reservations', 'table_id')) {
                $table->dropConstrainedForeignId('table_id');
            }
            $table->dropColumn(['nama_tamu', 'telepon', 'waktu_reservasi', 'status']);
        });
    }
};