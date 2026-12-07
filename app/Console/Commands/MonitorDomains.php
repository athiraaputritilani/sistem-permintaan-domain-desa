<?php

namespace App\Console\Commands;

use App\Models\Domain;
use App\Models\User;
use App\Services\DomainMonitoringService;
use Illuminate\Console\Command;

class MonitorDomains extends Command
{
    protected $signature = 'domains:monitor';

    protected $description = 'Memeriksa masa berlaku seluruh domain desa';

    public function handle(DomainMonitoringService $monitoring): int
    {
        $admin = User::where('role', 'admin')->first();

        if (!$admin) {
            $this->error('Akun Admin tidak ditemukan.');

            return self::FAILURE;
        }

        $daftar = Domain::all();

        foreach ($daftar as $domain) {
            $hasil = $monitoring->monitorDomain(
                $domain,
                $admin->id
            );

            $this->line(
                $domain->nama_domain . ' : ' . $hasil
            );
        }

        $this->info('Monitoring seluruh domain selesai.');

        return self::SUCCESS;
    }
}
