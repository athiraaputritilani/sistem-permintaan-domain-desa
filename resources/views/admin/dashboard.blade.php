@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('subheading', 'Ringkasan permintaan domain pemerintah desa')

@section('content')

    <div class="stats">
        @foreach ($stats as $s)
            <div class="card stat">
                <div class="stat-top">
                    <span class="stat-icon {{ $s['color'] }}"><i></i></span>
                    <span class="note {{ str_starts_with($s['note'], '-') ? 'down' : '' }}">{{ $s['note'] }}</span>
                </div>
                <div class="stat-value">{{ $s['value'] }}</div>
                <div class="stat-label">{{ $s['label'] }}</div>
            </div>
        @endforeach
    </div>

    <div class="grid">
        <div class="card chart">
            <div class="card-head">
                <h2>Permohonan per Bulan</h2>
                <span class="badge blue">6 bulan terakhir</span>
            </div>
            <div class="bars">
                @foreach ($bulan as $i => [$nama, $jumlah])
                    <div class="bar-col">
                        <div class="bar {{ $loop->last ? 'current' : '' }}"
                             style="height: {{ round($jumlah / $maxBulan * 100) }}%"
                             title="{{ $jumlah }} permohonan"></div>
                        <span>{{ $nama }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card recent">
            <div class="card-head">
                <h2>Permohonan Terbaru</h2>
                <a href="#" class="link">Lihat semua</a>
            </div>
            <ul>
                @foreach ($terbaru as $t)
                    <li>
                        <span class="avatar sm">{{ substr($t['nama'], -1) }}</span>
                        <div class="info">
                            <strong>{{ $t['nama'] }}</strong>
                            <small>{{ $t['domain'] }}</small>
                        </div>
                        <span class="badge {{ $t['warna'] }}"><b></b>{{ $t['status'] }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

@endsection