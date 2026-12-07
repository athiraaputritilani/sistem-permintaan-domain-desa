<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Desa extends Model
{
    protected $table = 'desas';

    protected $fillable = [
        'kecamatan_id', 'kode_desa', 'nama_desa', 'alamat',
        'email_resmi', 'nama_kepala_desa', 'no_telepon',
    ];

    public function kecamatan(): BelongsTo
    {
        return $this->belongsTo(Kecamatan::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function permohonan(): HasMany
    {
        return $this->hasMany(PermohonanDomain::class);
    }
}