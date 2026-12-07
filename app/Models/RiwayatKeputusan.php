<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatKeputusan extends Model
{
    const UPDATED_AT = null;

    protected $table = 'riwayat_keputusan';

    protected $fillable = ['permohonan_id', 'petugas_id', 'keputusan', 'alasan', 'tanggal_keputusan'];

    protected $casts = ['tanggal_keputusan' => 'datetime'];

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(PermohonanDomain::class, 'permohonan_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}