<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_permohonan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('permohonan_id')
                ->constrained('permohonan_domain')
                ->cascadeOnDelete();

            $table->string('status_sebelumnya', 30)->nullable();
            $table->string('status_sesudahnya', 30);
            $table->text('catatan')->nullable();

            $table->foreignId('diubah_oleh')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            $table->index(['permohonan_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_permohonan');
    }
};
