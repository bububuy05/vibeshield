@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <section class="hero">
        <div>
            <span class="hero-tag">Prototype Demo &bull; Simulasi Keamanan</span>
            <h1>Lindungi Aplikasi Web Anda dengan VIBESHIELD</h1>
            <p>
                Platform simulasi pemeriksaan keamanan aplikasi berbasis AI untuk membantu UMKM dan tim pengembang memahami prioritas risiko keamanan secara cepat dan terstruktur.
            </p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('scans.create') }}" class="btn btn-primary">Mulai VibeScan</a>
            <a href="{{ route('scans.index') }}" class="btn btn-outline-light">Lihat Riwayat</a>
        </div>
    </section>

    <div class="notice-box">
        <strong>Catatan Prototype:</strong> Seluruh hasil pemeriksaan pada aplikasi ini merupakan <strong>data simulasi</strong> untuk demonstrasi bisnis mata kuliah Kewirausahaan. Sistem tidak mengakses atau melakukan penetration testing terhadap website yang dimasukkan.
    </div>

    <section class="stats-grid" aria-label="Ringkasan statistik">
        <div class="stat-card">
            <p class="stat-label">Total Scan</p>
            <p class="stat-value accent">{{ $totalScans }}</p>
            <p class="stat-sub">Laporan simulasi tersimpan</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Total Website Diperiksa</p>
            <p class="stat-value">{{ $totalSites }}</p>
            <p class="stat-sub">Domain unik</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Total Temuan Keamanan</p>
            <p class="stat-value">{{ $totalFindings }}</p>
            <p class="stat-sub">Dari seluruh laporan</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Rata-rata Security Score</p>
            <p class="stat-value">{{ $averageScore }}<span style="font-size:1rem;color:#64748b;font-weight:600;">/100</span></p>
            <p class="stat-sub">Skor simulasi</p>
        </div>
    </section>

    <section class="card">
        <div class="card-header">
            <h2>Riwayat Scan Terbaru</h2>
            <a href="{{ route('scans.index') }}" class="btn btn-secondary btn-sm">Semua Riwayat</a>
        </div>

        @if ($latestScans->isEmpty())
            <div class="empty-state">
                <h3>Belum ada riwayat pemeriksaan</h3>
                <p>Mulai simulasi pertama Anda untuk melihat skor keamanan, tingkat risiko, dan rekomendasi perbaikan.</p>
                <a href="{{ route('scans.create') }}" class="btn btn-primary">Mulai VibeScan Sekarang</a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Website</th>
                            <th>Skor</th>
                            <th>Tingkat Risiko</th>
                            <th>Temuan</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($latestScans as $scan)
                            <tr>
                                <td>
                                    <div class="host-name">{{ $scan->host ?: '-' }}</div>
                                    <div class="url-cell" title="{{ $scan->target_url }}">{{ $scan->target_url }}</div>
                                </td>
                                <td>
                                    <span class="score-pill {{ $scan->scoreToneClass() }}">{{ $scan->score }}/100</span>
                                </td>
                                <td>
                                    <span class="badge {{ $scan->riskBadgeClass() }}">{{ $scan->risk_level }}</span>
                                </td>
                                <td>{{ count($scan->findings ?? []) }} temuan</td>
                                <td>{{ optional($scan->scanned_at)->format('d M Y, H:i') ?? optional($scan->created_at)->format('d M Y, H:i') ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('scans.show', $scan) }}" class="btn btn-secondary btn-sm">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
