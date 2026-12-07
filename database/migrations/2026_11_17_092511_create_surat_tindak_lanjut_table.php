
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_tindak_lanjut', function (Blueprint $table) {
            $table->id();

            $table->foreignId('permohonan_id')
                ->unique()
                ->constrained('permohonan_domain')
                ->restrictOnDelete();

            $table->foreignId('domain_id')
                ->unique()
                ->constrained('domains')
                ->restrictOnDelete();

            // Identitas surat
            $table->string('nomor_surat', 100)->nullable()->unique();
            $table->date('tanggal_surat')->nullable();

            // Tujuan surat
            $table->string('tujuan_surat', 150)->nullable();
            $table->text('alamat_tujuan')->nullable();

            // Referensi surat dari Camat
            $table->string('nomor_surat_referensi', 100)->nullable();
            $table->date('tanggal_surat_referensi')->nullable();

            // Data yang digunakan dalam surat
            $table->text('nameserver')->nullable();

            // Draft atau sudah diterbitkan
            $table->string('status', 20)->default('draft')->index();

            // Lokasi file PDF yang sudah diterbitkan
            $table->string('path_pdf', 500)->nullable();

            // Admin yang menerbitkan
            $table->foreignId('diterbitkan_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('diterbitkan_pada')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_tindak_lanjut');
    }
};
