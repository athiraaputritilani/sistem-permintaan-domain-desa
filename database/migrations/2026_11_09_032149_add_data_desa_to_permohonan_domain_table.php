
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permohonan_domain', function (Blueprint $table) {
            $table->foreignId('desa_id')
                ->nullable()
                ->change();

            $table->foreignId('kecamatan_id')
                ->nullable()
                ->after('desa_id')
                ->constrained('kecamatans')
                ->restrictOnDelete();

            $table->string('nama_desa', 150)->nullable();
            $table->string('kode_desa', 50)->nullable();
            $table->text('alamat_desa')->nullable();
            $table->string('email_desa', 150)->nullable();
            $table->string('no_telepon_desa', 20)->nullable();
        });

        Schema::table('desas', function (Blueprint $table) {
            $table->string('no_telepon', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('permohonan_domain', function (Blueprint $table) {
            $table->dropForeign(['kecamatan_id']);
            $table->dropColumn([
                'kecamatan_id',
                'nama_desa',
                'kode_desa',
                'alamat_desa',
                'email_desa',
                'no_telepon_desa',
            ]);

            $table->foreignId('desa_id')
                ->nullable(false)
                ->change();
        });

        Schema::table('desas', function (Blueprint $table) {
            $table->dropColumn('no_telepon');
        });
    }
};
