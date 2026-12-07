<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratTindakLanjut extends Model
{
    protected $table = 'surat_tindak_lanjut';

    protected $fillable = [
        'permohonan_id',
        'domain_id',
        'nomor_surat',
        'tanggal_surat',
        'tujuan_surat',
        'alamat_tujuan',
        'nomor_surat_referensi',
        'tanggal_surat_referensi',
        'nameserver',
        'status',
        'path_pdf',
        'diterbitkan_oleh',
        'diterbitkan_pada',
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
        'tanggal_surat_referensi' => 'date',
        'diterbitkan_pada' => 'datetime',
    ];

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(
            PermohonanDomain::class,
            'permohonan_id'
        );
    }

    public function domain(): BelongsTo
    {
        return $this->belongsTo(
            Domain::class,
            'domain_id'
        );
    }

    public function penerbit(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'diterbitkan_oleh'
        );
    }
}
