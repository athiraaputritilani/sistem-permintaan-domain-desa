<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kecamatans', function (Blueprint $t) {
            $t->id();
            $t->string('nama_kecamatan', 100)->unique();
            $t->timestamps();
        });

        Schema::create('desas', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kecamatan_id')->constrained('kecamatans')->restrictOnDelete();
            $t->string('kode_desa', 50)->nullable();
            $t->string('nama_desa', 150);
            $t->text('alamat')->nullable();
            $t->string('email_resmi', 150)->nullable();
            $t->string('nama_kepala_desa', 150)->nullable();
            $t->timestamps();
        });

        // Tambahan kolom pada tabel users
        Schema::table('users', function (Blueprint $t) {
            $t->foreignId('desa_id')->nullable()->after('id')->constrained('desas')->nullOnDelete();
            $t->string('no_hp', 20)->nullable()->after('email');
        });

        Schema::create('permohonan_domain', function (Blueprint $t) {
            $t->id();
            $t->string('nomor_permohonan', 50)->unique();
            $t->foreignId('desa_id')->constrained('desas')->restrictOnDelete();
            $t->foreignId('pemohon_id')->constrained('users')->restrictOnDelete();
            $t->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('nama_domain_diajukan', 253)->index();
            $t->string('nama_penanggung_jawab', 150);
            $t->string('kontak_penanggung_jawab', 100);
            $t->string('status', 30)->default('diajukan')->index();
            $t->text('alasan_keputusan')->nullable();
            $t->unsignedInteger('jumlah_pengiriman')->default(1);
            $t->dateTime('tanggal_pengajuan');
            $t->dateTime('tanggal_keputusan')->nullable();
            $t->timestamps();
        });

        Schema::create('dokumen_permohonan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('permohonan_id')->constrained('permohonan_domain')->cascadeOnDelete();
            $t->string('jenis_dokumen', 80);
            $t->string('nama_file_asli', 255);
            $t->string('path_file', 500);
            $t->string('mime_type', 100);
            $t->unsignedBigInteger('ukuran_byte');
            $t->foreignId('uploaded_by')->constrained('users')->restrictOnDelete();
            $t->timestamps();
        });

        Schema::create('domains', function (Blueprint $t) {
            $t->id();
            $t->foreignId('desa_id')->constrained('desas')->restrictOnDelete();
            $t->foreignId('permohonan_asal_id')->constrained('permohonan_domain')->restrictOnDelete();
            $t->string('nama_domain', 253)->unique();
            $t->string('status_domain', 30)->default('aktif');
            $t->dateTime('tanggal_aktif')->nullable();
            $t->date('masa_berlaku')->nullable();
            $t->text('keterangan')->nullable();
            $t->timestamps();
        });

        Schema::create('riwayat_domain', function (Blueprint $t) {
            $t->id();
            $t->foreignId('domain_id')->constrained('domains')->cascadeOnDelete();
            $t->foreignId('permohonan_id')->nullable()->constrained('permohonan_domain')->nullOnDelete();
            $t->string('status_sebelumnya', 50)->nullable();
            $t->string('status_sesudahnya', 50);
            $t->string('jenis_perubahan', 50);
            $t->text('catatan')->nullable();
            $t->foreignId('diubah_oleh')->constrained('users')->restrictOnDelete();
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('monitoring_domain', function (Blueprint $t) {
            $t->id();
            $t->foreignId('domain_id')->constrained('domains')->cascadeOnDelete();
            $t->dateTime('tanggal_monitoring');
            $t->string('status_hasil', 50);
            $t->text('keterangan')->nullable();
            $t->foreignId('pemeriksa_id')->constrained('users')->restrictOnDelete();
            $t->timestamps();
        });

        Schema::create('riwayat_keputusan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('permohonan_id')->constrained('permohonan_domain')->cascadeOnDelete();
            $t->foreignId('petugas_id')->constrained('users')->restrictOnDelete();
            $t->string('keputusan', 30);
            $t->text('alasan')->nullable();
            $t->dateTime('tanggal_keputusan');
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('notifikasi', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('permohonan_id')->nullable()->constrained('permohonan_domain')->nullOnDelete();
            $t->string('judul', 150);
            $t->text('pesan');
            $t->boolean('sudah_dibaca')->default(false);
            $t->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
        Schema::dropIfExists('riwayat_keputusan');
        Schema::dropIfExists('monitoring_domain');
        Schema::dropIfExists('riwayat_domain');
        Schema::dropIfExists('domains');
        Schema::dropIfExists('dokumen_permohonan');
        Schema::dropIfExists('permohonan_domain');

        Schema::table('users', function (Blueprint $t) {
            $t->dropConstrainedForeignId('desa_id');
            $t->dropColumn('no_hp');
        });

        Schema::dropIfExists('desas');
        Schema::dropIfExists('kecamatans');
    }
};