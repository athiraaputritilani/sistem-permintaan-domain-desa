<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PermohonanDomain extends Model
{
    protected $table = 'permohonan_domain';

    protected $fillable = [
        'nomor_permohonan',
        'desa_id',
        'kecamatan_id',
        'nama_desa',
        'kode_desa',
        'alamat_desa',
        'email_desa',
        'no_telepon_desa',
        'pemohon_id',
        'petugas_id',
        'nama_domain_diajukan',
        'nama_penanggung_jawab',
        'kontak_penanggung_jawab',
        'status',
        'alasan_keputusan',
        'jumlah_pengiriman',
        'tanggal_pengajuan',
        'tanggal_keputusan',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'datetime',
        'tanggal_keputusan' => 'datetime',
    ];

    public const STATUS_META = [
        'diajukan'     => ['label' => 'Diajukan', 'color' => 'blue'],
        'diverifikasi' => ['label' => 'Diverifikasi', 'color' => 'amber'],
        'perlu_revisi' => ['label' => 'Perlu revisi', 'color' => 'amber'],
        'disetujui'    => ['label' => 'Disetujui', 'color' => 'green'],
        'selesai'      => ['label' => 'Selesai', 'color' => 'violet'],
        'ditolak'      => ['label' => 'Ditolak', 'color' => 'red'],
    ];

    public function statusMeta(): array
    {
        return self::STATUS_META[$this->status]
            ?? [
                'label' => ucfirst((string) $this->status),
                'color' => 'blue',
            ];
    }

    public static function buatNomor(): string
    {
        $urut = static::whereDate('created_at', today())->count() + 1;

        return 'PD-' . now()->format('Ymd') . '-' .
            str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }

    // Relasi ke Desa
    public function desa(): BelongsTo
    {
        return $this->belongsTo(Desa::class);
    }

    // Relasi ke Kecamatan
    public function kecamatan(): BelongsTo
    {
        return $this->belongsTo(Kecamatan::class);
    }

    // Relasi ke pengguna yang mengajukan
    public function pemohon(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pemohon_id');
    }

    // Relasi ke petugas yang menangani
    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    // Relasi ke dokumen permohonan
    public function dokumen(): HasMany
    {
        return $this->hasMany(
            DokumenPermohonan::class,
            'permohonan_id'
        );
    }

    // Relasi ke riwayat keputusan
    public function keputusan(): HasMany
    {
        return $this->hasMany(
            RiwayatKeputusan::class,
            'permohonan_id'
        );
    }

    // Relasi ke data domain
    public function domain(): HasOne
    {
        return $this->hasOne(
            Domain::class,
            'permohonan_asal_id'
        );
    }

    // Relasi ke riwayat perubahan status
    public function riwayat(): HasMany
    {
        return $this->hasMany(
            RiwayatPermohonan::class,
            'permohonan_id'
        );
    }

    // Relasi ke surat tindak lanjut
    public function suratTindakLanjut(): HasOne
    {
        return $this->hasOne(
            SuratTindakLanjut::class,
            'permohonan_id'
        );
    }
}
