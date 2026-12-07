<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    const UPDATED_AT = null;

    protected $table = 'notifikasi';

    protected $fillable = ['user_id', 'permohonan_id', 'judul', 'pesan', 'sudah_dibaca'];

    protected $casts = ['sudah_dibaca' => 'boolean'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(PermohonanDomain::class, 'permohonan_id');
    }
}