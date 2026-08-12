<p class="mb-4">Widget dipasang di: login, register, report, dan form shortener di halaman utama. Menyalakan/mematikan lewat env <code class="code">TURNSTILE_ENABLED</code>; <strong class="text-gray-200">saat enabled, verifikasi fail-closed</strong> (token hilang/rusak/secret kosong ⇒ ditolak).</p>

<h3 class="mb-2 font-semibold text-bio-100">Alur</h3>
<ol class="mb-4 list-decimal space-y-1 pl-5">
    <li><code class="code">resources/views/components/turnstile.blade.php</code> merender div <code class="code">cf-turnstile</code>. Script <code class="code">api.js</code> dimuat di <code class="code">layouts/guest.blade.php</code> dan <code class="code">public/_layout.blade.php</code> hanya saat enabled.</li>
    <li>Submit form mengirim <code class="code">cf-turnstile-response</code> (token).</li>
    <li>Rule validasi <code class="code">turnstile</code> (implicit, terdaftar di <code class="code">AppServiceProvider</code>) → <code class="code">TurnstileService::verify()</code>.</li>
    <li><code class="code">TurnstileService</code> memanggil <code class="code">POST https://challenges.cloudflare.com/turnstile/v0/siteverify</code>, membandingkan <code class="code">success === true</code>, plus cek <code class="code">hostname</code> bila <code class="code">TURNSTILE_EXPECT_HOSTNAME</code> diisi. Mengembalikan <code class="code">false</code> saat verifikasi gagal/rahasia kosong.</li>
</ol>

<h3 class="mb-2 mt-6 font-semibold text-bio-100">Detail penting</h3>
<ul class="mb-4 list-disc space-y-1 pl-5">
    <li>Rule terdaftar dengan <code class="code">Validator::extendImplicit()</code> sehingga berjalan walau field tidak dikirim (token hilang ⇒ ditolak saat enabled).</li>
    <li>Secret tidak boleh di-hard-code; diisi lewat env <code class="code">TURNSTILE_SECRET</code> saat deploy.</li>
    <li>Di test, <code class="code">phpunit.xml</code> menetapkan <code class="code">TURNSTILE_ENABLED=false</code> sehingga suite tetap hijau tanpa token.</li>
</ul>
