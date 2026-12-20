@extends('layouts.app')

@section('title', 'Riwayat Scan')

@section('content')
    <div class="page-header">
        <div>
            <h1>Riwayat Scan</h1>
            <p>Daftar seluruh laporan simulasi pemeriksaan keamanan yang tersimpan di database.</p>
        </div>
        <a href="{{ route('scans.create') }}" class="btn btn-primary">Mulai VibeScan Baru</a>
    </div>

    <section class="card">
        @if ($scans->isEmpty())
            <div class="empty-state">
                <h3>Belum ada data riwayat scan</h3>
                <p>Silakan jalankan simulasi VibeScan pertama Anda untuk membuat laporan demo.</p>
                <a href="{{ route('scans.create') }}" class="btn btn-primary">Mulai VibeScan</a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Website / Domain</th>
                            <th>Security Score</th>
                            <th>Risk Level</th>
                            <th>Status</th>
                            <th>Temuan</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($scans as $scan)
                            <tr>
                                <td>{{ $scans->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="host-name">{{ $scan->host ?: '-' }}</div>
                                    <div class="url-cell" title="{{ $scan->target_url }}">{{ $scan->target_url }}</div>
                                </td>
                                <td>
                                    <span class="score-pill {{ $scan->scoreToneClass() }}">{{ $scan->score }}/100</span>
                                    <div class="progress-track" style="width:90px;height:6px;margin-top:4px;">
                                        <div class="progress-fill {{ $scan->scoreToneClass() }}" style="width: {{ max(0, min(100, (int) $scan->score)) }}%;"></div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge {{ $scan->riskBadgeClass() }}">{{ $scan->risk_level }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-neutral">{{ $scan->status }}</span>
                                </td>
                                <td>{{ count($scan->findings ?? []) }} temuan</td>
                                <td>{{ optional($scan->scanned_at)->format('d M Y, H:i') ?? optional($scan->created_at)->format('d M Y, H:i') ?? '-' }}</td>
                                <td>
                                    <div class="actions-cell">
                                        <a href="{{ route('scans.show', $scan) }}" class="btn btn-secondary btn-sm">Detail</a>
                                        <form action="{{ route('scans.destroy', $scan) }}" method="POST" class="inline-form" onsubmit="return confirm('Hapus riwayat scan untuk {{ e($scan->host ?: $scan->target_url) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $scans->links('components.pagination') }}
        @endif
    </section>
@endsection
