<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatDomain extends Model
{
    const UPDATED_AT = null;

    protected $table = 'riwayat_domain';

    protected $fillable = [
        'domain_id', 'permohonan_id', 'status_sebelumnya',
        'status_sesudahnya', 'jenis_perubahan', 'catatan', 'diubah_oleh',
    ];

    public function domain(): BelongsTo
    {
        return $this->belongsTo(Domain::class);
    }

    public function pengubah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diubah_oleh');
    }
}