@extends('public._layout', ['title' => 'Kebijakan Privasi — BeznLink'])

@section('content')
<section class="mx-auto max-w-3xl px-4 py-16">
    <h1 class="text-3xl font-extrabold">Kebijakan Privasi</h1>
    <p class="mt-2 text-sm text-gray-400">Terakhir diperbarui: {{ date('d F Y') }}</p>

    <div class="prose prose-sm mt-8 max-w-none dark:prose-invert">
        <p>BeznLink ("kami") menghormati privasi kamu. Halaman ini menjelaskan data apa yang kami kumpulkan dan bagaimana kami menggunakannya.</p>

        <h2>1. Data yang Kami Kumpulkan</h2>
        <ul>
            <li><strong>Data akun:</strong> nama lengkap, username, email, dan password (disimpan dalam bentuk hash, tidak pernah plaintext).</li>
            <li><strong>Data link:</strong> URL tujuan, kode shortlink, serta konten biolink yang kamu buat.</li>
            <li><strong>Data analytics klik:</strong> saat seseorang mengklik link kamu, kami mencatat waktu, jenis perangkat, browser, sistem operasi, negara, dan sumber referrer.</li>
        </ul>

        <h2>2. Anonimisasi Alamat IP</h2>
        <p>Alamat IP pengunjung <strong>dianonimkan sebelum disimpan</strong> — oktet/segmen terakhir diganti menjadi <code>0</code> (mis. <code>192.168.1.0</code>). Kami tidak menyimpan IP pengunjung secara utuh.</p>

        <h2>3. Penggunaan Data</h2>
        <p>Data digunakan untuk menyediakan layanan shortlink & biolink, menampilkan analytics kepada pemilik link, mencegah penyalahgunaan, dan meningkatkan kualitas layanan. Kami <strong>tidak menjual</strong> data pribadi kamu kepada pihak ketiga.</p>

        <h2>4. Cookie</h2>
        <p>Kami menggunakan cookie sesi untuk autentikasi login dan preferensi tema (light/dark). Cookie ini penting agar layanan berfungsi.</p>

        <h2>5. Keamanan</h2>
        <p>Password di-hash dengan bcrypt, koneksi dilindungi CSRF, dan input divalidasi untuk mencegah injeksi. Meski demikian, tidak ada sistem yang 100% aman.</p>

        <h2>6. Hak Kamu (Ekspor & Penghapusan Data)</h2>
        <p>Kamu dapat meminta ekspor atau penghapusan data pribadi kamu dengan menghubungi <a href="mailto:support@beznproject.com">support@beznproject.com</a>. Menghapus akun akan menghapus seluruh shortlink, biolink, dan data terkait secara permanen.</p>

        <h2>7. Kontak</h2>
        <p>Pertanyaan tentang privasi? Email kami di <a href="mailto:support@beznproject.com">support@beznproject.com</a>.</p>
    </div>

    <div class="mt-10 flex gap-3">
        <a href="{{ route('terms') }}" class="btn-secondary">Baca Ketentuan Layanan →</a>
        <a href="{{ route('report') }}" class="btn-secondary">Laporkan Penyalahgunaan</a>
    </div>
</section>
@endsection
