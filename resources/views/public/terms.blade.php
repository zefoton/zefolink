@extends('public._layout', [
    'title' => 'Ketentuan Layanan — BeznLink',
    'description' => 'Ketentuan penggunaan BeznLink: tanggung jawab pengguna, larangan penyalahgunaan, penangguhan akun, batasan tanggung jawab, dan mekanisme pelaporan.',
])

@section('content')
<section class="mx-auto max-w-3xl px-4 py-16">
    <h1 class="text-3xl font-extrabold">Ketentuan Layanan</h1>
    <p class="mt-2 text-sm text-gray-400">Terakhir diperbarui: {{ date('d F Y') }}</p>

    <div class="prose prose-sm mt-8 max-w-none dark:prose-invert">
        <p><strong>BeznLink adalah produk dari Bezn Project</strong> (beznproject.com, <a href="mailto:support@beznproject.com">support@beznproject.com</a>). Dengan mendaftar dan menggunakan BeznLink, kamu setuju untuk terikat pada ketentuan berikut. Mohon dibaca dengan saksama.</p>

        <h2>1. Penggunaan Layanan</h2>
        <p>BeznLink menyediakan layanan pemendek tautan (shortlink) dan halaman biolink. Kamu bertanggung jawab penuh atas konten dan tautan yang kamu buat. Kami tidak dapat memantau setiap tautan secara langsung, karena itu laporan dari pengguna sangat kami andalkan untuk menjaga keamanan bersama.</p>

        <h2>2. Akun</h2>
        <p>Kamu wajib memberikan informasi yang benar saat mendaftar (nama lengkap, username, email). Kamu bertanggung jawab menjaga kerahasiaan password dan seluruh aktivitas pada akunmu.</p>

        <h2>3. Larangan</h2>
        <p>Kamu <strong>dilarang</strong> menggunakan BeznLink untuk:</p>
        <ul>
            <li>Menyebarkan malware, virus, atau perangkat lunak berbahaya;</li>
            <li>Phishing, penipuan, atau pencurian identitas;</li>
            <li>Spam atau tautan massal yang tidak dikehendaki;</li>
            <li>Konten ilegal, kekerasan, ujaran kebencian, atau pornografi anak;</li>
            <li>Pelanggaran hak cipta atau kekayaan intelektual pihak lain;</li>
            <li>Aktivitas apa pun yang melanggar hukum yang berlaku.</li>
        </ul>

        <h2 id="penghapusan">4. Penangguhan &amp; Penghapusan Akun</h2>
        <div class="rounded-xl border border-amber-300 bg-amber-50 p-4 not-prose dark:border-amber-700 dark:bg-amber-900/20">
            <p class="text-sm text-amber-800 dark:text-amber-200">
                <strong>PENTING:</strong> Kami berhak <strong>menangguhkan atau menghapus akun kamu kapan saja, tanpa pemberitahuan sebelumnya</strong>, apabila kamu melanggar salah satu ketentuan pada halaman ini — khususnya larangan pada poin 3. Penghapusan bersifat <strong>permanen</strong> dan mencakup seluruh shortlink, biolink, serta data analytics yang terkait. Keputusan tim moderasi bersifat final.
            </p>
        </div>

        <h2>5. Pelaporan Penyalahgunaan</h2>
        <p>Jika kamu menemukan tautan atau akun yang melanggar ketentuan ini, silakan laporkan melalui <a href="{{ route('report') }}">halaman laporan</a> atau kirim email ke <a href="mailto:support@beznproject.com">support@beznproject.com</a>. Setiap laporan akan kami tinjau.</p>

        <h2>6. Donasi &amp; Custom Domain</h2>
        <p>BeznLink gratis untuk seluruh fitur inti. Donasi adalah tindakan <strong>sukarela</strong> untuk mendukung pengembangan; sebagai ucapan terima kasih, donatur dapat mengajukan <strong>custom domain</strong> lewat alur "Req Domain" di dashboard. Custom domain <strong>bukan</strong> produk berbayar dengan jaminan layanan: permintaan ditinjau oleh tim Bezn Project, dan domain hanya aktif setelah verifikasi DNS oleh kamu berhasil. Kami tidak menjanjikan domain tertentu dapat disetujui atau diaktifkan.</p>

        <h2>7. Iklan di Halaman Pengalihan</h2>
        <p>BeznLink dapat menampilkan <strong>iklan dari pihak ketiga pada halaman pengalihan (splash)</strong> — yaitu halaman perantara yang muncul sesaat sebelum kamu diarahkan ke tautan tujuan. Iklan tidak ditampilkan di beranda, dashboard, halaman biolink, atau halaman lain selain halaman pengalihan. Penyedia iklan dapat memasang cookie di perangkat kamu saat halaman pengalihan dimuat; rinciannya dijelaskan dalam <a href="{{ route('privacy') }}">Kebijakan Privasi</a>. Dengan menggunakan layanan, kamu menyetujui penayangan iklan tersebut.</p>

        <h2>8. Batasan Tanggung Jawab</h2>
        <p>Layanan disediakan <strong>"sebagaimana adanya"</strong>, tanpa jaminan apa pun (termasuk tanpa jaminan ketersediaan atau kesesuaian untuk tujuan tertentu). BeznLink tidak bertanggung jawab atas kerugian langsung maupun tidak langsung yang timbul dari penggunaan layanan, tautan yang dibuat pengguna, atau gangguan layanan apa pun. Sejauh diizinkan hukum, total tanggung jawab Bezn Project atas semua klaim dibatasi pada jumlah yang benar-benar kamu bayarkan kepada kami (donasi) dalam 12 bulan terakhir.</p>

        <h2>9. Ganti Rugi oleh Pengguna</h2>
        <p>Kamu setuju untuk membebaskan dan melindungi Bezn Project beserta staf, afiliasi, dan mitranya dari segala tuntutan, kerugian, atau biaya (termasuk biaya hukum yang wajar) yang timbul karena: (a) konten atau tautan yang kamu buat, (b) pelanggaran ketentuan ini, atau (c) pelanggaran hak pihak ketiga oleh kamu.</p>

        <h2>10. Perubahan Ketentuan</h2>
        <p>Kami dapat memperbarui ketentuan ini sewaktu-waktu. Penggunaan layanan yang berlanjut setelah perubahan berarti kamu menyetujui ketentuan yang baru.</p>

        <h2>11. Akurasi Data &amp; Usia Minimum</h2>
        <p>Kamu menjamin informasi yang kamu berikan benar dan mutakhir, dan layanan ini hanya boleh digunakan oleh pengguna berusia minimal 13 tahun. Dengan mendaftar, kamu menyatakan setuju terhadap <a href="{{ route('privacy') }}">Kebijakan Privasi</a> kami.</p>

        <h2>12. Hukum yang Berlaku</h2>
        <p>Ketentuan ini diatur oleh hukum Republik Indonesia (termasuk UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi). Sengketa diselesaikan terlebih dahulu secara musyawarah, dan bila tidak tercapai, melalui pengadilan yang berwenang di Indonesia.</p>

        <h2>13. Kontak</h2>
        <p>BeznLink dikembangkan dan dikelola oleh <strong>Bezn Project</strong>. Ada pertanyaan? Hubungi kami di <a href="mailto:support@beznproject.com">support@beznproject.com</a>.</p>
    </div>

    <div class="mt-10 flex gap-3">
        <a href="{{ route('privacy') }}" class="btn-secondary">Baca Kebijakan Privasi →</a>
        <a href="{{ route('report') }}" class="btn-secondary">Laporkan Penyalahgunaan</a>
    </div>
</section>
@endsection
