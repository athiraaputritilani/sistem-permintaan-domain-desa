<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MonitoringDomain extends Model
{
    protected $table = 'monitoring_domain';

    protected $fillable = ['domain_id', 'tanggal_monitoring', 'status_hasil', 'keterangan', 'pemeriksa_id'];

    protected $casts = ['tanggal_monitoring' => 'datetime'];

    public function domain(): BelongsTo
    {
        return $this->belongsTo(Domain::class);
    }

    public function pemeriksa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pemeriksa_id');
    }
}