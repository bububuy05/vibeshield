<?php

namespace App\Http\Controllers;

use App\Models\Scan;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ScanController extends Controller
{
    public function index()
    {
        $scans = Scan::query()
            ->orderByDesc('scanned_at')
            ->orderByDesc('id')
            ->paginate(10);

        return view('scans.index', compact('scans'));
    }

    public function create()
    {
        return view('scans.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'target_url' => ['required', 'url:http,https', 'max:2048'],
        ], [
            'target_url.required' => 'Alamat website wajib diisi.',
            'target_url.url' => 'Masukkan URL yang valid diawali http:// atau https://, contoh https://contoh.com.',
            'target_url.max' => 'Alamat website maksimal 2048 karakter.',
        ]);

        $targetUrl = trim($data['target_url']);
        $host = parse_url($targetUrl, PHP_URL_HOST);

        if (!$host) {
            throw ValidationException::withMessages([
                'target_url' => 'Nama host atau domain dari URL tidak dapat dibaca.',
            ]);
        }

        // Data temuan di bawah adalah SIMULASI untuk demo prototype Kewirausahaan.
        // Aplikasi tidak mengirim request, crawling, atau pengujian keamanan ke website target.
        $simulation = $this->generateSimulatedReport($host);

        $scan = Scan::create([
            'target_url' => $targetUrl,
            'host' => strtolower($host),
            'score' => $simulation['score'],
            'risk_level' => $simulation['risk_level'],
            'status' => 'Selesai (Simulasi)',
            'findings' => $simulation['findings'],
            'scanned_at' => now(),
        ]);

        return redirect()
            ->route('scans.show', $scan)
            ->with('success', 'Simulasi VibeScan selesai. Laporan demo berhasil disimpan ke database.');
    }

    public function show(Scan $scan)
    {
        return view('scans.show', compact('scan'));
    }

    public function destroy(Scan $scan)
    {
        $scan->delete();

        return redirect()
            ->route('scans.index')
            ->with('success', 'Riwayat pemeriksaan berhasil dihapus.');
    }

    /**
     * Menghasilkan laporan simulasi bervariasi tanpa mengakses website target.
     */
    private function generateSimulatedReport(string $host): array
    {
        $profiles = [
            [
                'base_score' => 52,
                'findings' => [
                    [
                        'level' => 'High',
                        'title' => 'Validasi input perlu ditinjau',
                        'description' => 'Contoh temuan simulasi: form dan parameter input perlu dipastikan divalidasi di sisi server agar terhindar dari data tidak valid atau berbahaya.',
                        'recommendation' => 'Terapkan validasi server-side, whitelist tipe data, pembatasan panjang input, dan escaping output.',
                    ],
                    [
                        'level' => 'High',
                        'title' => 'Perlindungan endpoint sensitif perlu diperiksa',
                        'description' => 'Contoh temuan simulasi: endpoint yang memproses data penting harus memiliki kontrol otorisasi yang konsisten.',
                        'recommendation' => 'Gunakan middleware autentikasi, policy otorisasi per objek, dan batasi hak akses berbasis peran.',
                    ],
                    [
                        'level' => 'Medium',
                        'title' => 'Security headers belum dievaluasi',
                        'description' => 'Contoh temuan simulasi: konfigurasi header keamanan HTTP perlu ditinjau pada audit nyata.',
                        'recommendation' => 'Pertimbangkan penerapan Content-Security-Policy, X-Content-Type-Options, dan X-Frame-Options.',
                    ],
                    [
                        'level' => 'Low',
                        'title' => 'Informasi versi layanan perlu diminimalkan',
                        'description' => 'Contoh temuan simulasi: header atau pesan publik sebaiknya tidak mengungkap versi framework maupun server.',
                        'recommendation' => 'Nonaktifkan tampilan versi server/framework pada konfigurasi produksi.',
                    ],
                ],
            ],
            [
                'base_score' => 64,
                'findings' => [
                    [
                        'level' => 'High',
                        'title' => 'Kontrol akses pengguna perlu ditinjau',
                        'description' => 'Contoh temuan simulasi: setiap halaman yang memuat data pengguna perlu memverifikasi kepemilikan data.',
                        'recommendation' => 'Terapkan pemeriksaan otorisasi eksplisit di setiap controller dan API endpoint.',
                    ],
                    [
                        'level' => 'Medium',
                        'title' => 'Pengelolaan sesi dan cookie perlu diperkuat',
                        'description' => 'Contoh temuan simulasi: atribut cookie sesi berperan penting untuk mencegah pencurian sesi.',
                        'recommendation' => 'Aktifkan atribut Secure, HttpOnly, dan SameSite=Lax/Strict pada cookie aplikasi.',
                    ],
                    [
                        'level' => 'Low',
                        'title' => 'Pesan error publik perlu disederhanakan',
                        'description' => 'Contoh temuan simulasi: detail stack trace atau pesan teknis sebaiknya tidak tampil ke pengguna akhir.',
                        'recommendation' => 'Set APP_DEBUG=false di produksi dan catat detail error hanya pada log internal.',
                    ],
                ],
            ],
            [
                'base_score' => 72,
                'findings' => [
                    [
                        'level' => 'Medium',
                        'title' => 'Konfigurasi CORS dan CSRF perlu ditinjau',
                        'description' => 'Contoh temuan simulasi: permintaan lintas domain dan aksi pengubahan data perlu dilindungi dengan baik.',
                        'recommendation' => 'Pastikan token CSRF aktif pada seluruh form dan batasi origin yang diizinkan pada CORS.',
                    ],
                    [
                        'level' => 'Medium',
                        'title' => 'Pembatasan laju permintaan (rate limiting)',
                        'description' => 'Contoh temuan simulasi: endpoint login atau form publik perlu pembatasan request untuk mencegah penyalahgunaan.',
                        'recommendation' => 'Terapkan rate limiter pada route login, registrasi, dan endpoint API penting.',
                    ],
                    [
                        'level' => 'Low',
                        'title' => 'Pembaruan dependensi secara berkala',
                        'description' => 'Contoh temuan simulasi: library pihak ketiga perlu diperiksa rutin terhadap catatan keamanan terbaru.',
                        'recommendation' => 'Jadwalkan audit paket menggunakan composer audit dan perbarui versi yang terdampak.',
                    ],
                ],
            ],
            [
                'base_score' => 84,
                'findings' => [
                    [
                        'level' => 'Medium',
                        'title' => 'Audit berkala header keamanan browser',
                        'description' => 'Contoh temuan simulasi: postur dasar terlihat baik, namun kebijakan CSP dan HSTS tetap perlu dipantau berkala.',
                        'recommendation' => 'Lakukan tinjauan berkala pada header Strict-Transport-Security dan Content-Security-Policy.',
                    ],
                    [
                        'level' => 'Low',
                        'title' => 'Pencatatan log aktivitas keamanan',
                        'description' => 'Contoh temuan simulasi: monitoring log login gagal dan perubahan penting membantu deteksi dini.',
                        'recommendation' => 'Sentralisasi audit log dan buat notifikasi untuk pola aktivitas tidak wajar.',
                    ],
                ],
            ],
            [
                'base_score' => 58,
                'findings' => [
                    [
                        'level' => 'High',
                        'title' => 'Paparan data sensitif perlu dicegah',
                        'description' => 'Contoh temuan simulasi: file konfigurasi, backup, atau respons API berisiko membocorkan rahasia jika tidak dibatasi.',
                        'recommendation' => 'Pastikan file .env, log, dan backup tidak dapat diakses publik serta hindari menyimpan rahasia di kode.',
                    ],
                    [
                        'level' => 'Medium',
                        'title' => 'Keamanan unggahan file perlu ditinjau',
                        'description' => 'Contoh temuan simulasi: fitur upload file tanpa pembatasan tipe dan ukuran berpotensi disalahgunakan.',
                        'recommendation' => 'Validasi MIME type, batasi ukuran file, ubah nama file, dan simpan di luar folder publik bila memungkinkan.',
                    ],
                    [
                        'level' => 'Low',
                        'title' => 'Konsistensi penerapan HTTPS',
                        'description' => 'Contoh temuan simulasi: seluruh traffic aplikasi perlu diarahkan ke koneksi terenkripsi.',
                        'recommendation' => 'Aktifkan redirect HTTP ke HTTPS dan perbarui sertifikat TLS secara otomatis.',
                    ],
                ],
            ],
            [
                'base_score' => 78,
                'findings' => [
                    [
                        'level' => 'Medium',
                        'title' => 'Manajemen autentikasi & kata sandi',
                        'description' => 'Contoh temuan simulasi: kebijakan kata sandi kuat dan autentikasi dua faktor meningkatkan keamanan akun.',
                        'recommendation' => 'Gunakan hashing standar (bcrypt/argon2), aturan panjang kata sandi, dan opsi 2FA.',
                    ],
                    [
                        'level' => 'Low',
                        'title' => 'Dokumentasi dan prosedur backup',
                        'description' => 'Contoh temuan simulasi: pemulihan cepat membutuhkan backup rutin yang telah diuji.',
                        'recommendation' => 'Otomatiskan backup database terenkripsi dan lakukan uji restore secara berkala.',
                    ],
                    [
                        'level' => 'Low',
                        'title' => 'Kebersihan hak akses tim',
                        'description' => 'Contoh temuan simulasi: akun yang tidak aktif sebaiknya segera dinonaktifkan.',
                        'recommendation' => 'Tinjau daftar pengguna dan terapkan prinsip least privilege.',
                    ],
                ],
            ],
        ];

        $hash = abs(crc32(strtolower($host)));
        $profile = $profiles[$hash % count($profiles)];
        $offset = ($hash % 9) - 4; // variasi -4 sampai +4
        $score = max(0, min(100, $profile['base_score'] + $offset));

        $riskLevel = match (true) {
            $score >= 80 => 'Risiko Rendah',
            $score >= 60 => 'Risiko Sedang',
            default => 'Risiko Tinggi',
        };

        return [
            'score' => $score,
            'risk_level' => $riskLevel,
            'findings' => $profile['findings'],
        ];
    }
}
