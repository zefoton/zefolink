@extends('public._layout', [
    'title' => 'Kebijakan Privasi — BeznLink',
    'description' => 'Data yang dikumpulkan BeznLink dan cara pemrosesannya. Alamat IP pengunjung dianonimkan sebelum disimpan. Selaras UU PDP No. 27/2022 dan GDPR.',
])

@section('content')
<section class="mx-auto max-w-3xl px-4 py-16">
    <h1 class="text-3xl font-extrabold">Kebijakan Privasi</h1>
    <p class="mt-2 text-sm text-gray-400">Terakhir diperbarui: {{ date('d F Y') }}</p>

    <div class="prose prose-sm mt-8 max-w-none dark:prose-invert">
        <p><strong>BeznLink adalah produk dari Bezn Project.</strong> BeznLink ("kami", "Bezn Project") menghormati privasi kamu. Halaman ini menjelaskan data apa yang kami kumpulkan dan bagaimana kami menggunakannya, sesuai dengan apa yang benar-benar terjadi di dalam sistem — tanpa klaim yang tidak kami lakukan.</p>

        <h2>1. Data yang Kami Kumpulkan</h2>
        <ul>
            <li><strong>Data akun:</strong> nama lengkap, username, email, dan password (disimpan dalam bentuk hash, tidak pernah plaintext).</li>
            <li><strong>Data link:</strong> URL tujuan, kode shortlink, serta konten biolink yang kamu buat.</li>
            <li><strong>Data analytics klik:</strong> saat seseorang mengklik link kamu, kami mencatat waktu, jenis perangkat, browser, sistem operasi, negara, dan sumber referrer.</li>
            <li><strong>Data verifikasi domain:</strong> saat mengajukan domain kustom, kami mengumpulkan nama, email, nomor telepon, nama donatur, serta host yang diminta.</li>
            <li><strong>Data kunjungan situs:</strong> halaman yang dikunjungi di situs ini secara anonim (tanpa identitas pengunjung).</li>
            <li><strong>Log keamanan &amp; aktivitas:</strong> event keamanan (akses ditolak, percobaan login berlebihan, verifikasi captcha gagal) serta jejak aktivitas akun, dengan IP yang dianonimkan.</li>
        </ul>

        <h2>2. Dasar Hukum Pemrosesan</h2>
        <p>Kami memproses data pribadi kamu atas dasar <strong>persetujuan</strong> (saat mendaftar dan menyetujui kebijakan ini), <strong>pelaksanaan kontrak</strong> (menyediakan layanan shortlink &amp; biolink), serta <strong>kepentingan sah</strong> (mencegah penyalahgunaan dan meningkatkan layanan), sesuai <strong>Undang-Undang No. 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP)</strong> dan — bagi pengguna di Uni Eropa — <strong>GDPR</strong>.</p>

        <h2>3. Anonimisasi Alamat IP</h2>
        <p>Alamat IP pengunjung <strong>dianonimkan sebelum disimpan</strong> — oktet/segmen terakhir diganti menjadi <code>0</code> (mis. <code>192.168.1.0</code>). Kami tidak menyimpan IP pengunjung secara utuh.</p>

        <h2>4. Penggunaan Data</h2>
        <p>Data digunakan untuk menyediakan layanan shortlink &amp; biolink, menampilkan analytics kepada pemilik link, memverifikasi kepemilikan domain, mencegah penyalahgunaan, dan meningkatkan kualitas layanan. Kami <strong>tidak menjual</strong> data pribadi kamu kepada pihak ketiga.</p>

        <h2>5. Pihak Ketiga &amp; Pemroses Data</h2>
        <p>Sebagian infrastruktur dikelola pihak ketiga yang bertindak sebagai <strong>pemroses data</strong> atas nama kami: penyedia hosting/server, serta Cloudflare (jaringan pengiriman konten/CDN dan perlindungan bot). Mereka hanya memproses data seperlunya untuk menjalankan layanan dan terikat kewajiban kerahasiaan.</p>

        <h2>6. Retensi (Masa Simpan) Data</h2>
        <p>Data akun dan link disimpan selama akun masih aktif. Link anonim otomatis kedaluwarsa dalam 3 bulan. Log sistem — login, aktivitas, keamanan, dan kunjungan situs — disimpan selama <strong>14 hari</strong> lalu dihapus otomatis oleh sistem tanpa tindakan manual. File log error harian juga dibersihkan otomatis dalam rentang yang sama. Menghapus akun akan menghapus data terkait secara permanen.</p>

        <h2>7. Cookie &amp; Penyimpanan Lokal</h2>
        <p>Kami hanya menggunakan <strong>cookie sesi</strong> untuk autentikasi login dan <strong>cookie XSRF-TOKEN</strong> untuk perlindungan CSRF. Cookie ini penting agar layanan berfungsi. Untuk fitur yang dikelola di sisi browser (mis. riwayat pemakaian pada dashboard), kami memakai <strong>localStorage</strong> di perangkat kamu, bukan cookie. Kami <strong>tidak</strong> menggunakan cookie pelacakan iklan di halaman-halaman inti.</p>
        <p><strong>Iklan di halaman pengalihan:</strong> halaman pengalihan (splash) dapat menampilkan iklan dari penyedia iklan pihak ketiga. Penyedia tersebut dapat memasang cookie atau teknologi serupa di perangkat kamu saat halaman pengalihan dimuat, untuk menampilkan dan mengukur iklan. Kamu dapat mengelola preferensi atau menonaktifkan iklan yang dipersonalisasi melalui pengaturan penyedia iklan yang bersangkutan. Halaman selain splash <em>tidak</em> memuat iklan.</p>

        <h2>8. Keamanan</h2>
        <p>Password di-hash dengan bcrypt, seluruh data dienkripsi saat dikirim (HTTPS), koneksi dilindungi CSRF, dan input divalidasi untuk mencegah injeksi. Meski demikian, tidak ada sistem yang 100% aman.</p>

        <h2>9. Data Anak</h2>
        <p>Layanan ini ditujukan untuk pengguna berusia minimal 13 tahun. Kami tidak dengan sengaja mengumpulkan data pribadi anak di bawah usia tersebut.</p>

        <h2>10. Hak Kamu (UU PDP &amp; GDPR)</h2>
        <p>Kamu berhak untuk: (a) <strong>mengakses</strong> dan (b) <strong>memperbaiki</strong> data pribadimu, (c) <strong>menghapus</strong> data (right to erasure), (d) <strong>membatasi</strong> pemrosesan, (e) <strong>keberatan</strong> atas pemrosesan, (f) <strong>portabilitas data</strong>, serta (g) <strong>menarik kembali persetujuan</strong> kapan saja. Untuk ekspor atau penghapusan data, hubungi <a href="mailto:support@beznproject.com">support@beznproject.com</a>. Menghapus akun akan menghapus seluruh shortlink, biolink, dan data terkait secara permanen. Kamu juga berhak mengajukan keluhan kepada otoritas pelindungan data yang berwenang.</p>

        <h2>11. Transfer Data Internasional</h2>
        <p>Data kamu dapat diproses di infrastruktur cloud yang tersebar secara geografis (termasuk via Cloudflare). Kami memastikan transfer tersebut dilindungi mekanisme yang sesuai regulasi, mis. standard contractual clauses (SCC).</p>

        <h2>12. Kontak / DPO</h2>
        <p>Pertanyaan tentang privasi atau ingin menggunakan hak kamu? Email kami di <a href="mailto:support@beznproject.com">support@beznproject.com</a>.</p>
    </div>

    <div class="mt-10 flex gap-3">
        <a href="{{ route('terms') }}" class="btn-secondary">Baca Ketentuan Layanan →</a>
        <a href="{{ route('report') }}" class="btn-secondary">Laporkan Penyalahgunaan</a>
    </div>
</section>
@endsection
