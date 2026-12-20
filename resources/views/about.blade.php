@extends('layouts.app')

@section('title', 'Tentang VIBESHIELD')

@section('content')
    <section class="hero">
        <div>
            <span class="hero-tag">Tentang Proyek</span>
            <h1>Keamanan Aplikasi yang Mudah Dipahami</h1>
            <p>
                VIBESHIELD adalah prototype platform pemeriksaan keamanan aplikasi berbasis AI yang dikembangkan sebagai tugas mata kuliah Kewirausahaan untuk menjembatani kebutuhan keamanan digital bagi UMKM dan pengembang pemula.
            </p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('scans.create') }}" class="btn btn-primary">Coba VibeScan</a>
            <a href="{{ route('services') }}" class="btn btn-outline-light">Lihat Layanan</a>
        </div>
    </section>

    <section class="feature-grid-2">
        <article class="card">
            <h2>Masalah yang Ingin Diselesaikan</h2>
            <p style="color:#475569;margin-top:10px;">
                Banyak bisnis kecil dan tim startup membangun aplikasi web dengan cepat, tetapi sering kesulitan memahami risiko keamanan karena laporan keamanan konvensional terlalu teknis, mahal, dan memakan waktu.
            </p>
        </article>

        <article class="card">
            <h2>Solusi yang Ditawarkan</h2>
            <p style="color:#475569;margin-top:10px;">
                VIBESHIELD menyederhanakan konsep evaluasi keamanan ke dalam satu dashboard ringkas: menampilkan Security Score (0&ndash;100), klasifikasi tingkat risiko, serta rekomendasi perbaikan praktis yang mudah diikuti.
            </p>
        </article>
    </section>

    <section class="card">
        <h2>Status Prototype &amp; Batasan Simulasi</h2>
        <p style="color:#475569;margin-top:10px;">
            Versi saat ini adalah <strong>prototype simulasi</strong> menggunakan Laravel 12, Blade Template, dan MySQL untuk keperluan demonstrasi konsep bisnis:
        </p>
        <ul class="check-list" style="margin-bottom:0;">
            <li>Data laporan, skor keamanan, dan daftar temuan dibuat dari profil simulasi di sisi server.</li>
            <li>Aplikasi <strong>tidak</strong> mengakses, melakukan crawling, atau melakukan penetration testing terhadap URL target.</li>
            <li>Seluruh laporan simulasi tersimpan dengan aman pada database lokal MySQL (<code>vibeshield</code>).</li>
            <li>Pengembangan tahap lanjut dapat mencakup integrasi scanner resmi berbasis izin tertulis dari pemilik domain.</li>
        </ul>
    </section>
@endsection
