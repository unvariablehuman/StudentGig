<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaviconTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_file_favicon_ada_dan_valid(): void
    {
        $svg = file_get_contents(public_path('favicon.svg'));
        $this->assertStringContainsString('viewBox="0 0 40 40"', $svg);
        $this->assertStringContainsString('#163d3a', $svg); // kotak ink
        $this->assertStringContainsString('#80cbc4', $svg); // huruf mint
        $this->assertDoesNotMatchRegularExpression('/<script|\son[a-z]+=|href=|<text/i', $svg);

        // .ico bukan lagi file kosong bawaan Laravel; berisi ikon (header ICO: 00 00 01 00).
        $ico = file_get_contents(public_path('favicon.ico'));
        $this->assertGreaterThan(0, strlen($ico));
        $this->assertSame("\x00\x00\x01\x00", substr($ico, 0, 4));

        // apple-touch-icon: PNG 180x180 tanpa kanal alfa (latar penuh).
        [$width, $height, $type] = getimagesize(public_path('apple-touch-icon.png'));
        $this->assertSame([180, 180, IMAGETYPE_PNG], [$width, $height, $type]);
        $this->assertSame(2, ord(file_get_contents(public_path('apple-touch-icon.png'), false, null, 25, 1)), 'Color type PNG harus RGB (2), tanpa alfa.');
    }

    public function test_semua_layout_memasang_favicon_dan_theme_color(): void
    {
        $pages = [
            fn () => $this->get(route('beranda')),                         // publik
            fn () => $this->get(route('login.role', 'mahasiswa')),         // auth
            fn () => $this->get('/halaman-tidak-ada'),                     // error
            fn () => $this->actingAs(User::factory()->mahasiswa()->create())->get(route('mahasiswa.dashboard')), // dashboard
        ];

        foreach ($pages as $page) {
            $page()
                ->assertSee('<link rel="icon" href="'.asset('favicon.svg').'" type="image/svg+xml">', false)
                ->assertSee('<link rel="icon" href="'.asset('favicon.ico').'" sizes="32x32">', false)
                ->assertSee('<link rel="apple-touch-icon" href="'.asset('apple-touch-icon.png').'">', false)
                ->assertSee('<meta name="theme-color" content="#eef7f4">', false);
        }
    }

    public function test_theme_color_sama_dengan_token_soft(): void
    {
        preg_match('/--color-soft:\s*(#[0-9a-f]{6})/i', file_get_contents(resource_path('css/app.css')), $match);

        $this->assertSame(strtolower($match[1]), config('app.theme_color'));
    }
}
