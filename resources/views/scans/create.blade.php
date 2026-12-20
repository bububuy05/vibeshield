@extends('layouts.app')

@section('title', 'VibeScan')

@section('content')
    <div class="page-header" style="max-width:720px;margin:0 auto 24px;">
        <div>
            <h1>Mulai VibeScan</h1>
            <p>Masukkan alamat URL website untuk membuat laporan simulasi pemeriksaan keamanan.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm">Kembali ke Dashboard</a>
    </div>

    <div class="card card-narrow">
        <div class="notice-box">
            <strong>Penting (Mode Simulasi):</strong> VibeScan adalah prototype demonstrasi bisnis. Aplikasi ini <strong>tidak mengirim permintaan, crawling, ataupun pengujian keamanan</strong> ke website yang Anda masukkan. Laporan dibuat secara otomatis dari profil simulasi dan disimpan ke database MySQL lokal.
        </div>

        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('scans.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="target_url" class="form-label">URL Website Target</label>
                <input
                    id="target_url"
                    type="url"
                    name="target_url"
                    class="form-input"
                    placeholder="https://contoh-umkm.id"
                    value="{{ old('target_url') }}"
                    required
                    maxlength="2048"
                    autofocus
                >
                <span class="form-hint">Gunakan format lengkap diawali <code>http://</code> atau <code>https://</code>. Domain yang berbeda menghasilkan variasi skor dan temuan simulasi.</span>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Jalankan Simulasi VibeScan</button>
                <a href="{{ route('scans.index') }}" class="btn btn-secondary">Lihat Riwayat Scan</a>
            </div>
        </form>
    </div>

    <section class="card card-narrow" style="margin-top:24px;">
        <h2>Alur Simulasi VibeScan</h2>
        <div class="steps-grid" style="grid-template-columns: repeat(2, minmax(0, 1fr));">
            <div class="step-box">
                <span class="step-num">1</span>
                <h4>Input &amp; Validasi URL</h4>
                <p>Format URL diperiksa menggunakan validasi server-side Laravel.</p>
            </div>
            <div class="step-box">
                <span class="step-num">2</span>
                <h4>Analisis Simulasi</h4>
                <p>Sistem memilih profil skor (0&ndash;100), tingkat risiko, dan contoh temuan.</p>
            </div>
            <div class="step-box">
                <span class="step-num">3</span>
                <h4>Simpan ke MySQL</h4>
                <p>Seluruh laporan simulasi disimpan pada tabel <code>scans</code>.</p>
            </div>
            <div class="step-box">
                <span class="step-num">4</span>
                <h4>Laporan &amp; Rekomendasi</h4>
                <p>Hasil ditampilkan lengkap dengan rekomendasi mitigasi praktis.</p>
            </div>
        </div>
    </section>
@endsection
