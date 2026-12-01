<?php

namespace Tests\Feature;

use App\Models\WorkItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LanguageSwitcherTest extends TestCase
{
    use RefreshDatabase;

    public function test_indonesian_home_renders_language_switcher_and_hreflang_alternates(): void
    {
        $response = $this->get('https://portfolio.example/');

        $response->assertOk();
        $response->assertHeaderMissing('Set-Cookie');
        $response->assertSee('<html lang="id">', false);
        $response->assertSee('<link rel="alternate" hreflang="id" href="https://portfolio.example">', false);
        $response->assertSee('<link rel="alternate" hreflang="en" href="https://portfolio.example/en">', false);
        $response->assertSee('<link rel="alternate" hreflang="x-default" href="https://portfolio.example">', false);
        $response->assertSee('data-language-switcher', false);
        $response->assertSee('Beranda');
        $response->assertSee('Hubungi saya');
        $response->assertSee('Unduh CV');
    }

    public function test_english_home_renders_english_content_metadata_and_cacheable_headers(): void
    {
        $response = $this->get('https://portfolio.example/en');

        $response->assertOk();
        $response->assertHeaderMissing('Set-Cookie');
        $response->assertHeader('Cache-Control', 'max-age=0, public, s-maxage=30, stale-if-error=604800, stale-while-revalidate=60');
        $response->assertSee('<html lang="en">', false);
        $response->assertSee('<meta property="og:locale" content="en_US">', false);
        $response->assertSee('<link rel="canonical" href="https://portfolio.example/en">', false);
        $response->assertSee('Hello, I am');
        $response->assertSee('Focused on');
        $response->assertSee('Contact me');
        $response->assertSee('Download CV');
        $response->assertSee('Let’s connect.');
        $response->assertSee('Copy email');
        $response->assertSee('href="https://portfolio.example/en/cv/unduh"', false);
        $response->assertSee('"inLanguage":"en-US"', false);
    }

    public function test_english_work_detail_translates_project_and_preserves_switcher_urls(): void
    {
        $work = WorkItem::factory()->published()->create([
            'title' => 'Kalkulator PoF TARMOC',
            'category' => 'Aplikasi Teknis',
            'summary' => 'Ringkasan Indonesia',
            'role' => 'Peran Indonesia',
            'outcome' => 'Hasil Indonesia',
        ]);

        $response = $this->get('https://portfolio.example/en/bukti/'.$work->id.'/kalkulator-pof-tarmoc');

        $response->assertOk();
        $response->assertHeaderMissing('Set-Cookie');
        $response->assertSee('<html lang="en">', false);
        $response->assertSee('TARMOC PoF Calculator');
        $response->assertSee('Engineering Tool');
        $response->assertSee('What I did');
        $response->assertSee('Project outcome');
        $response->assertSee('← Back to portfolio');
        $response->assertSee('href="https://portfolio.example/bukti/'.$work->id.'/kalkulator-pof-tarmoc"', false);
        $response->assertSee('href="https://portfolio.example/en/bukti/'.$work->id.'/kalkulator-pof-tarmoc"', false);
    }

    public function test_english_cv_route_downloads_english_cv_pdf(): void
    {
        $response = $this->get('https://portfolio.example/en/cv/unduh');

        $response->assertOk();
        $response->assertHeaderMissing('Set-Cookie');
        $response->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString('Tian-Maysa-CV-EN.pdf', (string) $response->headers->get('Content-Disposition'));
    }
}
