<?php

namespace Tests\Feature;

use App\Models\Scan;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class VibeShieldTest extends TestCase
{
    use DatabaseTransactions;

    public function test_all_public_pages_return_ok(): void
    {
        $this->get('/')->assertOk()->assertSee('VIBESHIELD');
        $this->get('/scan')->assertOk()->assertSee('Mulai VibeScan');
        $this->get('/riwayat-scan')->assertOk()->assertSee('Riwayat Scan');
        $this->get('/layanan')->assertOk()->assertSee('Layanan VIBESHIELD');
        $this->get('/tentang')->assertOk()->assertSee('Tentang');
    }

    public function test_store_validates_target_url(): void
    {
        $this->post('/scan', ['target_url' => ''])
            ->assertSessionHasErrors('target_url');

        $this->post('/scan', ['target_url' => 'bukan-url'])
            ->assertSessionHasErrors('target_url');

        $this->post('/scan', ['target_url' => 'ftp://contoh.com'])
            ->assertSessionHasErrors('target_url');

        $this->post('/scan', ['target_url' => 'javascript:alert(1)'])
            ->assertSessionHasErrors('target_url');

        $this->assertSame(0, Scan::where('target_url', 'ftp://contoh.com')->count());
    }

    public function test_user_can_create_view_list_and_delete_scan(): void
    {
        $initialCount = Scan::count();

        $response = $this->post('/scan', [
            'target_url' => 'https://toko-contoh.id/produk',
        ]);

        $scan = Scan::where('target_url', 'https://toko-contoh.id/produk')->latest('id')->firstOrFail();

        $response->assertRedirect(route('scans.show', $scan));
        $this->assertSame('https://toko-contoh.id/produk', $scan->target_url);
        $this->assertSame('toko-contoh.id', $scan->host);
        $this->assertGreaterThanOrEqual(0, $scan->score);
        $this->assertLessThanOrEqual(100, $scan->score);
        $this->assertNotEmpty($scan->risk_level);
        $this->assertNotEmpty($scan->status);
        $this->assertIsArray($scan->findings);
        $this->assertNotEmpty($scan->findings);
        $this->assertNotNull($scan->scanned_at);

        $this->get(route('scans.show', $scan))
            ->assertOk()
            ->assertSee('toko-contoh.id')
            ->assertSee((string) $scan->score)
            ->assertSee($scan->risk_level)
            ->assertSee($scan->findings[0]['title'])
            ->assertSee($scan->findings[0]['recommendation']);

        $this->get(route('scans.index'))
            ->assertOk()
            ->assertSee('toko-contoh.id');

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('toko-contoh.id')
            ->assertSee((string) count($scan->findings));

        $this->delete(route('scans.destroy', $scan))
            ->assertRedirect(route('scans.index'));

        $this->assertSame($initialCount, Scan::count());
    }

    public function test_different_domains_produce_varied_simulation_results(): void
    {
        $domains = [
            'https://alpha.example.com',
            'https://beta-shop.id',
            'https://gamma-app.org',
            'https://delta-portal.ac.id',
            'https://epsilon-web.co.id',
        ];

        foreach ($domains as $url) {
            $this->post('/scan', ['target_url' => $url]);
        }

        $scans = Scan::whereIn('target_url', $domains)->get();
        $this->assertCount(5, $scans);
        $this->assertGreaterThan(1, $scans->pluck('score')->unique()->count());
        $this->assertGreaterThan(1, $scans->pluck('risk_level')->unique()->count());
    }

    public function test_history_pagination_works_with_more_than_ten_scans(): void
    {
        $base = Scan::count();
        for ($i = 1; $i <= 12; $i++) {
            $this->post('/scan', ['target_url' => "https://site-{$i}.example.com"]);
        }

        $total = $base + 12;
        $this->get(route('scans.index'))
            ->assertOk()
            ->assertSee('dari ' . $total . ' data');

        $this->get(route('scans.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('dari ' . $total . ' data');
    }

    public function test_xss_characters_in_url_are_escaped(): void
    {
        $payloadUrl = 'https://safe.example.com/?q=%3Cscript%3Ealert(1)%3C/script%3E';
        $this->post('/scan', ['target_url' => $payloadUrl]);
        $scan = Scan::where('target_url', $payloadUrl)->latest('id')->firstOrFail();

        $this->get(route('scans.show', $scan))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false);
    }
}
