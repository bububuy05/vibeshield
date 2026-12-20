@extends('layouts.app')

@section('title', 'Layanan')

@section('content')
    <div class="page-header">
        <div>
            <h1>Layanan VIBESHIELD</h1>
            <p>Konsep layanan keamanan aplikasi yang dirancang untuk startup, UMKM digital, dan instansi.</p>
        </div>
        <a href="{{ route('scans.create') }}" class="btn btn-primary">Coba Demo VibeScan</a>
    </div>

    <div class="notice-box">
        <strong>Informasi Konsep Bisnis:</strong> Daftar paket di bawah merupakan simulasi model bisnis VIBESHIELD untuk presentasi mata kuliah Kewirausahaan.
    </div>

    <section class="feature-grid">
        <article class="feature-card">
            <span class="badge badge-neutral" style="align-self:flex-start;margin-bottom:12px;">Starter</span>
            <h3>VibeScan Basic</h3>
            <p>Pemeriksaan awal otomatis untuk membantu pemilik website memahami prioritas keamanan dasar.</p>
            <div class="price">Gratis <small>/ simulasi demo</small></div>
            <ul class="check-list">
                <li>Ringkasan Security Score 0&ndash;100</li>
                <li>Klasifikasi tingkat risiko aplikasi</li>
                <li>Daftar rekomendasi perbaikan umum</li>
                <li>Penyimpanan riwayat pemeriksaan</li>
            </ul>
            <a href="{{ route('scans.create') }}" class="btn btn-secondary">Mulai Simulasi</a>
        </article>

        <article class="feature-card highlight">
            <span class="badge badge-low" style="align-self:flex-start;margin-bottom:12px;">Paling Populer</span>
            <h3>VibeScan Pro AI</h3>
            <p>Monitoring berkala dengan asisten AI untuk tim pengembang yang rutin merilis fitur baru.</p>
            <div class="price">Rp299.000 <small>/ bulan (konsep)</small></div>
            <ul class="check-list">
                <li>Semua fitur VibeScan Basic</li>
                <li>Rencana integrasi jadwal audit rutin</li>
                <li>Prioritas rekomendasi berbasis dampak bisnis</li>
                <li>Dashboard monitoring multi-domain</li>
            </ul>
            <a href="{{ route('scans.create') }}" class="btn btn-primary">Lihat Demo Laporan</a>
        </article>

        <article class="feature-card">
            <span class="badge badge-neutral" style="align-self:flex-start;margin-bottom:12px;">Enterprise</span>
            <h3>Advisory &amp; Review Tim</h3>
            <p>Pendampingan evaluasi keamanan aplikasi bersama tim ahli sebelum rilis skala besar.</p>
            <div class="price">Kustom <small>/ per proyek (konsep)</small></div>
            <ul class="check-list">
                <li>Tinjauan arsitektur keamanan aplikasi</li>
                <li>Sesi konsultasi &amp; workshop tim dev</li>
                <li>Checklist kepatuhan dan kontrol akses</li>
                <li>Laporan eksekutif untuk manajemen</li>
            </ul>
            <a href="{{ route('about') }}" class="btn btn-secondary">Pelajari Lebih Lanjut</a>
        </article>
    </section>

    <section class="card">
        <h2>Alur Kerja Layanan (Konsep)</h2>
        <div class="steps-grid">
            <div class="step-box">
                <span class="step-num">1</span>
                <h4>Daftarkan Aplikasi</h4>
                <p>Pengguna memasukkan domain aplikasi yang ingin dievaluasi secara resmi.</p>
            </div>
            <div class="step-box">
                <span class="step-num">2</span>
                <h4>Pemetaan Risiko</h4>
                <p>Sistem menyajikan skor keamanan dan area yang perlu segera ditinjau.</p>
            </div>
            <div class="step-box">
                <span class="step-num">3</span>
                <h4>Panduan Perbaikan</h4>
                <p>Setiap temuan disertai langkah mitigasi dalam bahasa yang mudah dipahami.</p>
            </div>
            <div class="step-box">
                <span class="step-num">4</span>
                <h4>Pemantauan Berkala</h4>
                <p>Riwayat scan membantu tim melacak perkembangan postur keamanan dari waktu ke waktu.</p>
            </div>
        </div>
    </section>
@endsection
