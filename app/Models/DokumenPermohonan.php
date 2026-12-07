<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DokumenPermohonan extends Model
{
    protected $table = 'dokumen_permohonan';

    protected $fillable = [
        'permohonan_id',
        'jenis_dokumen',
        'nama_file_asli',
        'path_file',
        'mime_type',
        'ukuran_byte',
        'uploaded_by',
    ];

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(
            PermohonanDomain::class,
            'permohonan_id'
        );
    }
}
