<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Domain extends Model
{
    protected $table = 'domains';

    protected $fillable = [
        'desa_id', 'permohonan_asal_id', 'nama_domain', 'nameserver', 'status_domain',
        'tanggal_aktif', 'masa_berlaku', 'keterangan',
    ];

    protected $casts = [
        'tanggal_aktif' => 'datetime',
        'masa_berlaku'  => 'date',
    ];

    public const STATUS_META = [
        'aktif'       => ['label' => 'Aktif',       'color' => 'green'],
        'nonaktif'    => ['label' => 'Nonaktif',    'color' => 'red'],
        'kedaluwarsa' => ['label' => 'Kedaluwarsa', 'color' => 'amber'],
    ];

    /** Domain aktif yang masa berlakunya sudah lewat otomatis tampil "Kedaluwarsa". */
    public function statusTampil(): array
    {
        $s = $this->status_domain;

        if ($s === 'aktif' && $this->masa_berlaku && $this->masa_berlaku->isPast()) {
            $s = 'kedaluwarsa';
        }

        return self::STATUS_META[$s] ?? ['label' => ucfirst((string) $s), 'color' => 'blue'];
    }

    public function desa(): BelongsTo
    {
        return $this->belongsTo(Desa::class);
    }

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(PermohonanDomain::class, 'permohonan_asal_id');
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatDomain::class);
    }

    public function monitoring(): HasMany
    {
        return $this->hasMany(MonitoringDomain::class);
    }

    // Relasi ke surat tindak lanjut
    public function suratTindakLanjut(): HasOne
    {
        return $this->hasOne(
            SuratTindakLanjut::class,
            'domain_id'
        );
    }
}