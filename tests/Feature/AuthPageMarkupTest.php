<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthPageMarkupTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_links_to_register_as_plain_text(): void
    {
        $html = $this->get(route('login'))->assertOk()->getContent();

        $this->assertStringContainsString('Belum punya akun?', $html);
        $this->assertStringContainsString('Daftar Sekarang', $html);
        $this->assertStringContainsString(route('register'), $html);

        preg_match('#<a href="[^"]*'.preg_quote(route('register'), '#').'"[^>]*>Daftar Sekarang</a>#', $html, $m);
        $this->assertNotSame([], $m, 'Tautan "Daftar Sekarang" harus ada sebagai tautan teks.');
        $this->assertStringNotContainsString('btn-primary', $m[0], 'Tautan daftar tidak boleh berupa tombol besar.');
    }

    public function test_register_page_links_to_login_as_plain_text(): void
    {
        $html = $this->get(route('register'))->assertOk()->getContent();

        $this->assertStringContainsString('Sudah punya akun?', $html);
        $this->assertStringContainsString('Masuk', $html);
        $this->assertStringContainsString(route('login'), $html);

        preg_match('#<a href="[^"]*'.preg_quote(route('login'), '#').'"[^>]*>Masuk</a>#', $html, $m);
        $this->assertNotSame([], $m, 'Tautan "Masuk" harus ada sebagai tautan teks.');
        $this->assertStringNotContainsString('btn-secondary', $m[0], 'Tautan masuk tidak boleh berupa tombol.');
    }
}
