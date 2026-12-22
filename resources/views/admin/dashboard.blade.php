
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
                    <span class="note {{ str_starts_with($s['note'], '-') ? 'down' : '' }}">
                        {{ $s['note'] }}
                    </span>
                </div>

                <div class="stat-value">{{ $s['value'] }}</div>
                <div class="stat-label">{{ $s['label'] }}</div>
            </div>
        @endforeach
    </div>

    <div class="grid">

        {{-- GRAFIK PERMOHONAN PER BULAN --}}
        <div class="card chart">
            <div class="card-head">
                <h2>Permohonan per Bulan</h2>
                <span class="badge blue">6 bulan terakhir</span>
            </div>

            <div class="bars" id="permohonanChart">
                @foreach ($bulan as $i => [$nama, $jumlah])
                    @php
                        $tinggiBar = $jumlah > 0
                            ? max(3, round(($jumlah / $maxBulan) * 85))
                            : 0;
                    @endphp

                    <button
                        type="button"
                        class="bar-col"
                        style="--bar-height: {{ $tinggiBar }}%;"
                        data-label="{{ $nama }}"
                        data-value="{{ $jumlah }}"
                        aria-label="{{ $nama }}: {{ $jumlah }} permohonan"
                        aria-pressed="false"
                    >
                        {{-- TOOLTIP JUMLAH PERMOHONAN --}}
                        <span class="chart-tooltip" role="status">
                            {{ $jumlah }} permohonan
                        </span>

                        {{-- BATANG GRAFIK --}}
                        <span
                            class="bar {{ $loop->last ? 'current' : '' }}"
                            style="height: {{ $tinggiBar }}%;"
                        ></span>

                        {{-- NAMA BULAN --}}
                        <span class="bar-month">{{ $nama }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        {{-- PERMOHONAN TERBARU --}}
        <div class="card recent">
            <div class="card-head">
                <h2>Permohonan Terbaru</h2>
                <a href="{{ route('admin.permohonan.index') }}" class="link">
                    Lihat semua
                </a>
            </div>

            <ul>
                @forelse ($terbaru as $t)
                    <li>
                        <span class="avatar sm">
                            {{ substr($t['nama'], -1) }}
                        </span>

                        <div class="info">
                            <strong>{{ $t['nama'] }}</strong>
                            <small>{{ $t['domain'] }}</small>
                        </div>

                        <span class="badge {{ $t['warna'] }}">
                            <b></b>{{ $t['status'] }}
                        </span>
                    </li>
                @empty
                    <li>
                        <span class="muted">Belum ada permohonan domain.</span>
                    </li>
                @endforelse
            </ul>
        </div>

    </div>

    {{-- CSS GRAFIK --}}
    <style>
        .bars {
            height: 280px;
            min-height: 280px;
            display: flex;
            align-items: stretch;
            gap: 20px;
            padding: 45px 5px 0;
            overflow: visible;
        }

        .bar-col {
            position: relative;
            flex: 1;
            min-width: 0;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            align-items: center;
            gap: 8px;
            padding: 0;
            border: none;
            outline: none;
            background: transparent;
            cursor: pointer;
            font-family: inherit;
        }

        .bar-col .bar {
            display: block;
            width: 100%;
            max-width: 56px;
            min-height: 0;
            border-radius: 10px;
            background: #E4EDF6;
            transition: background .25s ease, box-shadow .25s ease;
        }

        .bar-col .bar.current {
            background: linear-gradient(180deg, #3979B9, #174D7B);
        }

        .bar-col .bar-month {
            display: block;
            font-size: 12px;
            font-weight: 500;
            color: #718399;
        }

        /* BATANG BERUBAH WARNA SAAT DIKLIK */
        .bar-col.active .bar {
            background: linear-gradient(180deg, #55A0E5, #174D7B);
            box-shadow: 0 4px 12px rgba(36, 92, 145, .22);
        }

        /* TOOLTIP JUMLAH PERMOHONAN */
        .chart-tooltip {
            position: absolute;
            left: 50%;
            bottom: calc(var(--bar-height) + 48px);
            transform: translate(-50%, 6px);
            padding: 9px 14px;
            border-radius: 9px;
            background: #245C91;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            z-index: 20;
            box-shadow: 0 5px 14px rgba(36, 92, 145, .2);
            transition: opacity .2s ease, transform .2s ease;
        }

        .chart-tooltip::after {
            content: "";
            position: absolute;
            left: 50%;
            bottom: -6px;
            transform: translateX(-50%);
            border-left: 6px solid transparent;
            border-right: 6px solid transparent;
            border-top: 6px solid #245C91;
        }

        .bar-col.active .chart-tooltip {
            opacity: 1;
            visibility: visible;
            transform: translate(-50%, 0);
        }

        .bar-col:focus-visible {
            outline: 2px solid #3979B9;
            outline-offset: 4px;
            border-radius: 8px;
        }

        @media (max-width: 600px) {
            .bars {
                gap: 10px;
                height: 240px;
                min-height: 240px;
            }

            .bar-col .bar {
                max-width: 38px;
            }

            .chart-tooltip {
                font-size: 11px;
                padding: 7px 9px;
            }
        }
    </style>

    {{-- JAVASCRIPT INTERAKSI GRAFIK --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const chart = document.getElementById('permohonanChart');

            if (!chart) return;

            const bars = chart.querySelectorAll('.bar-col');

            bars.forEach(function (bar) {
                bar.addEventListener('click', function (event) {
                    event.stopPropagation();

                    const sedangAktif = this.classList.contains('active');

                    // Reset semua batang
                    bars.forEach(function (item) {
                        item.classList.remove('active');
                        item.setAttribute('aria-pressed', 'false');
                    });

                    // Aktifkan batang yang diklik
                    if (!sedangAktif) {
                        this.classList.add('active');
                        this.setAttribute('aria-pressed', 'true');
                    }
                });
            });

            // Klik di luar grafik untuk menutup tooltip
            document.addEventListener('click', function (event) {
                if (!chart.contains(event.target)) {
                    bars.forEach(function (bar) {
                        bar.classList.remove('active');
                        bar.setAttribute('aria-pressed', 'false');
                    });
                }
            });
        });
    </script>

@endsection
