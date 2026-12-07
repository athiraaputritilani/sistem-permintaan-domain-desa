<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatPermohonan extends Model
{
    protected $table = 'riwayat_permohonan';

    protected $fillable = [
        'permohonan_id',
        'status_sebelumnya',
        'status_sesudahnya',
        'catatan',
        'diubah_oleh',
    ];

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(
            PermohonanDomain::class,
            'permohonan_id'
        );
    }

    public function diubahOleh(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'diubah_oleh'
        );
    }
}
