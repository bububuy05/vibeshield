@extends('layouts.app')

@section('title', 'Detail Hasil Scan')

@section('content')
    @php
        $findings = is_array($scan->findings) ? $scan->findings : [];
        $highCount = collect($findings)->filter(fn ($f) => strtolower($f['level'] ?? '') === 'high')->count();
        $mediumCount = collect($findings)->filter(fn ($f) => strtolower($f['level'] ?? '') === 'medium')->count();
        $lowCount = collect($findings)->filter(fn ($f) => strtolower($f['level'] ?? '') === 'low')->count();
    @endphp

    <div class="page-header">
        <div>
            <h1>Detail Hasil VibeScan</h1>
            <p>Laporan simulasi keamanan untuk <strong>{{ $scan->host ?: $scan->target_url }}</strong></p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('scans.index') }}" class="btn btn-secondary btn-sm">Kembali ke Riwayat</a>
            <a href="{{ route('scans.create') }}" class="btn btn-primary btn-sm">Scan Website Lain</a>
        </div>
    </div>

    <div class="notice-box">
        <strong>Disclaimer Simulasi:</strong> Laporan ini dihasilkan secara simulatif untuk keperluan demo tugas Kewirausahaan. VIBESHIELD belum melakukan pemindaian aktif, crawling, atau penetration testing terhadap <code>{{ $scan->target_url }}</code>.
    </div>

    <section class="card">
        <div class="score-summary">
            <div>
                <div class="score-circle {{ $scan->scoreToneClass() }}">
                    <span class="score-num">{{ (int) $scan->score }}</span>
                    <span class="score-max">dari 100</span>
                </div>
            </div>

            <div>
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:8px;">
                    <span class="badge {{ $scan->riskBadgeClass() }}">{{ $scan->risk_level }}</span>
                    <span class="badge badge-neutral">{{ $scan->status }}</span>
                </div>

                <h2 style="font-size:1.35rem;margin-bottom:4px;">{{ $scan->host ?: 'Domain tidak tersedia' }}</h2>
                <p style="margin:0 0 10px;color:#64748b;word-break:break-all;">{{ $scan->target_url }}</p>

                <div class="progress-track">
                    <div class="progress-fill {{ $scan->scoreToneClass() }}" style="width: {{ max(0, min(100, (int) $scan->score)) }}%;"></div>
                </div>

                <div class="meta-grid">
                    <div class="meta-item">
                        <span>Tanggal Pemeriksaan</span>
                        <strong>{{ optional($scan->scanned_at)->format('d M Y, H:i:s') ?? optional($scan->created_at)->format('d M Y, H:i:s') ?? '-' }}</strong>
                    </div>
                    <div class="meta-item">
                        <span>Ringkasan Temuan ({{ count($findings) }})</span>
                        <strong>High: {{ $highCount }} &bull; Medium: {{ $mediumCount }} &bull; Low: {{ $lowCount }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="card">
        <div class="card-header">
            <h2>Daftar Temuan Keamanan &amp; Rekomendasi</h2>
            <span class="badge badge-neutral">{{ count($findings) }} temuan simulasi</span>
        </div>

        @if (empty($findings))
            <div class="empty-state">
                <h3>Tidak ada data temuan</h3>
                <p>Laporan ini tidak memiliki rincian temuan keamanan.</p>
            </div>
        @else
            <div class="findings-list">
                @foreach ($findings as $finding)
                    @php
                        $level = $finding['level'] ?? 'Medium';
                        $levelLower = strtolower($level);
                        $itemClass = match ($levelLower) {
                            'high', 'tinggi', 'kritis' => 'finding-high',
                            'low', 'rendah' => 'finding-low',
                            default => 'finding-medium',
                        };
                        $badgeClass = match ($levelLower) {
                            'high', 'tinggi', 'kritis' => 'badge-high',
                            'low', 'rendah' => 'badge-low',
                            default => 'badge-medium',
                        };
                    @endphp

                    <article class="finding-item {{ $itemClass }}">
                        <div class="finding-top">
                            <h3>{{ $finding['title'] ?? 'Temuan keamanan' }}</h3>
                            <span class="badge {{ $badgeClass }}">Risiko: {{ $level }}</span>
                        </div>
                        <p>{{ $finding['description'] ?? 'Tidak ada deskripsi tambahan.' }}</p>
                        <div class="finding-rec">
                            <strong>Rekomendasi Perbaikan:</strong> {{ $finding['recommendation'] ?? 'Lakukan peninjauan teknis oleh pengembang aplikasi.' }}
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>

        <form action="{{ route('scans.destroy', $scan) }}" method="POST" class="inline-form" onsubmit="return confirm('Yakin ingin menghapus laporan ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Hapus Laporan Ini</button>
        </form>
    </div>
@endsection
