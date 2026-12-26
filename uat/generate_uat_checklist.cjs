const ExcelJS = require('exceljs');

const wb = new ExcelJS.Workbook();
wb.creator = 'Zefoton Technologies';
wb.created = new Date();

const headerFill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FF1F2937' } };
const headerFont = { bold: true, color: { argb: 'FFFFFFFF' }, size: 10 };
const moduleFill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FFEEF2FF' } };
const moduleFont = { bold: true, color: { argb: 'FF312E81' }, size: 10 };
const wrap = { textWrap: true, vertical: 'top' };
const border = {
    top: { style: 'thin', color: { argb: 'FFE5E7EB' } },
    left: { style: 'thin', color: { argb: 'FFE5E7EB' } },
    bottom: { style: 'thin', color: { argb: 'FFE5E7EB' } },
    right: { style: 'thin', color: { argb: 'FFE5E7EB' } },
};

const readme = wb.addWorksheet('Petunjuk Pengisian');
readme.columns = [{ width: 26 }, { width: 95 }];
readme.getColumn(2).alignment = wrap;
const rows = [
    ['Zefolink - Checklist UAT', ''],
    ['Tanggal Template', '11 Agustus 2026'],
    ['Nama Produk', 'Zefolink (https://mysrc.me) - produk dari Zefoton Technologies'],
    ['Tujuan', 'Memvalidasi kesiapan Zefolink sebagai SaaS publik: fungsionalitas, keamanan, privasi, dan performa.'],
    ['', ''],
    ['CARA PENGISIAN', ''],
    ['Lingkungan Uji', 'Tulis environment yang dipakai: Production (mysrc.me) / Staging / Lokal, serta browser/OS/device yang dipakai.'],
    ['Kolom Status', 'Isi PASS jika hasil sesuai, FAIL jika tidak sesuai, N/A jika fitur tidak relevan untuk diuji (dropdown tersedia).'],
    ['Kolom Catatan', 'Isi dengan bukti (URL screenshot, pesan error, langkah reproduksi) bila status FAIL.'],
    ['Kolom Penguji & Tanggal', 'Isi nama penguji dan tanggal uji pada setiap baris.'],
    ['Sheet Rangkuman', 'Jumlah PASS/FAIL/N/A per modul dihitung otomatis dari kolom Status tiap sheet.'],
    ['Keputusan Rilis', 'Setelah semua modul selesai, isi bagian keputusan rilis pada sheet Rangkuman & Keputusan.'],
    ['', ''],
    ['CATATAN PENTING', ''],
    ['Custom domain', 'Fitur custom domain TIDAK gratis - tersedia lewat alur Req Domain yang terkait donasi. Jangan menguji/mengklaim sebagai fitur gratis.'],
    ['Data penguji', 'Gunakan data uji yang aman. Jangan pakai akun produksi nyata atau data pribadi orang lain.'],
    ['Pelaporan bug', 'Setiap temuan FAIL boleh langsung dibuat laporan lewat /report/bug agar masuk ke antrean tim.'],
    ['', ''],
    ['Referensi', 'Dokumentasi pengembang: docs-dev/README.md. Halaman laporan: /report dan /report/bug. Kontak: support@zefoton.com'],
];
rows.forEach((r, i) => {
    const c1 = readme.getCell('A' + (i + 1));
    const c2 = readme.getCell('B' + (i + 1));
    c1.font = { bold: /Zefolink - Checklist|CARA|CATATAN PENTING/.test(r[0]), size: 12 };
    c2.value = r[1];
});

function buildSheet(name, module, cases) {
    const ws = wb.addWorksheet(name, { views: [{ state: 'frozen', ySplit: 4 }] });
    ws.columns = [
        { width: 5 }, { width: 11 }, { width: 9 }, { width: 44 }, { width: 52 }, { width: 10 }, { width: 30 }, { width: 12 }, { width: 12 },
    ];
    ws.getCell('A1').value = 'Modul: ' + module + ' - Zefolink UAT';
    ws.getCell('A1').font = { bold: true, size: 13 };
    ws.mergeCells('A1:I1');
    ws.getCell('A2').value = 'Lingkungan Uji: ____________________   |   Browser/OS/Device: ____________________   |   Penguji: ____________________';
    ws.getCell('A2').font = { italic: true, color: { argb: 'FF6B7280' } };
    ws.mergeCells('A2:I2');

    const hdrs = ['No', 'ID Test', 'Prioritas', 'Skenario / Langkah Uji', 'Hasil yang Diharapkan', 'Status', 'Catatan / Bukti', 'Tanggal', 'Penguji'];
    const hRow = 4;
    hdrs.forEach((h, i) => {
        const c = ws.getCell(hRow, i + 1);
        c.value = h;
        c.fill = headerFill;
        c.font = headerFont;
        c.alignment = { horizontal: 'center', vertical: 'middle' };
        c.border = border;
    });
    ws.getRow(hRow).height = 20;

    let r = hRow + 1;
    let no = 1;
    cases.forEach((c) => {
        if (c.module) {
            ws.mergeCells(r, 1, r, 9);
            const mc = ws.getCell(r, 1);
            mc.value = '- ' + c.module;
            mc.fill = moduleFill;
            mc.font = moduleFont;
            for (let i = 1; i <= 9; i++) ws.getCell(r, i).border = border;
            r++;
            return;
        }
        const scenario = c[0];
        const expect = c[1];
        const id = c[2];
        const pri = c[3] || 'P1';
        const vals = [no, id, pri, scenario, expect, 'PASS', '', '', ''];
        vals.forEach((v, i) => {
            const cell = ws.getCell(r, i + 1);
            cell.value = v;
            cell.border = border;
            if (i >= 3) cell.alignment = wrap;
            if (i === 2) cell.alignment = { horizontal: 'center' };
        });
        ws.getRow(r).height = 42;
        ws.getCell(r, 6).dataValidation = {
            type: 'list', allowBlank: true, formulae: ['"PASS,FAIL,N/A"'],
            showErrorMessage: true, errorTitle: 'Status tidak valid', error: 'Pilih salah satu: PASS, FAIL, atau N/A',
        };
        r++;
        no++;
    });

    ws.getCell(r + 1, 1).value = 'RINGKASAN MODUL';
    ws.getCell(r + 1, 1).font = { bold: true };
    ws.mergeCells(r + 1, 1, r + 1, 5);
    ws.getCell(r + 1, 6).value = '=COUNTIF(F5:F' + (r - 1) + ',"PASS") & " PASS  /  " & COUNTIF(F5:F' + (r - 1) + ',"FAIL") & " FAIL  /  " & COUNTIF(F5:F' + (r - 1) + ',"N/A") & " N/A"';
    ws.getCell(r + 1, 6).font = { bold: true };
    return ws;
}

const modules = [
    {
        name: 'Auth & Akun',
        cases: [
            { module: 'Registrasi' },
            ['Membuka halaman register', 'Form tampil: username, email, password; tanpa tombol lupa password.', 'AUTH-01', 'P1'],
            ['Register dengan username, email, password valid', 'Akun dibuat, biolink otomatis terbentuk dari username, redirect ke dashboard.', 'AUTH-02', 'P1'],
            ['Register dengan username yang sudah dipakai', 'Pengecekan live /username/check menolak dengan pesan jelas sebelum submit.', 'AUTH-03', 'P1'],
            ['Register dengan email duplikat', 'Validasi menolak dengan pesan yang jelas.', 'AUTH-04', 'P1'],
            ['Register dengan password lemah / konfirmasi tidak cocok', 'Validasi menolak.', 'AUTH-05', 'P2'],
            ['Turnstile (jika aktif) - submit tanpa verifikasi', 'Submit ditolak; widget wajib diselesaikan.', 'AUTH-06', 'P1'],
            { module: 'Login' },
            ['Login pakai email + password benar', 'Login berhasil, redirect ke dashboard.', 'AUTH-07', 'P1'],
            ['Login pakai username + password benar', 'Login berhasil, redirect ke dashboard.', 'AUTH-08', 'P1'],
            ['Login dengan password salah berulang kali', 'Dibatasi rate limit (30/menit) + per-email; muncul pesan error.', 'AUTH-09', 'P2'],
            ['Login sebagai admin', 'Redirect ke /admin (bukan dashboard user).', 'AUTH-10', 'P1'],
            ['Fitur lupa password', 'TIDAK tersedia; halaman login mengarahkan ke /contact (support@zefoton.com).', 'AUTH-11', 'P1'],
            ['Logout', 'Sesi berakhir; halaman protected tidak bisa diakses lagi.', 'AUTH-12', 'P1'],
        ],
    },
    {
        name: 'Shortlink & Dashboard',
        cases: [
            { module: 'Dashboard user' },
            ['Dashboard default', 'Ringkasan total shortlink, klik, biolink, QR tampil benar.', 'SL-01', 'P1'],
            { module: 'Buat shortlink' },
            ['Buat shortlink dengan custom code', 'Code dipakai, link pendek tersalin, langsung valid.', 'SL-02', 'P1'],
            ['Buat shortlink: code sudah dipakai', 'Ditolak atau diberi saran alternatif dengan pesan jelas.', 'SL-03', 'P1'],
            ['Buat shortlink anonim (tanpa login, dari landing)', 'Link dibuat dan otomatis berlaku 90 hari (3 bulan).', 'SL-04', 'P1'],
            ['Shortlink dengan password', 'Klik link > halaman password > benar > splash > redirect.', 'SL-05', 'P1'],
            ['Shortlink dengan tanggal kadaluarsa', 'Setelah tanggal, link menampilkan halaman tidak aktif.', 'SL-06', 'P1'],
            ['Edit shortlink (URL tujuan / code)', 'Perubahan tersimpan dan berlaku.', 'SL-07', 'P1'],
            ['Hapus shortlink', 'Link tidak bisa diakses lagi; klik analytics ikut terhapus.', 'SL-08', 'P1'],
            ['Cari & filter shortlink', 'Hasil sesuai kata kunci / status.', 'SL-09', 'P2'],
            ['Dropdown domain saat buat/edit', 'Domain sistem terverifikasi muncul; pilih domain > link memakai domain tsb.', 'SL-10', 'P1'],
            ['QR code per shortlink', 'QR ditampilkan / diunduh dan memindai ke URL tujuan.', 'SL-11', 'P1'],
            ['Kode reservasi (admin/control, dll)', 'Tidak bisa dipakai user sebagai custom code.', 'SL-12', 'P1'],
        ],
    },
    {
        name: 'Biolink',
        cases: [
            ['Halaman biolink publik /@username', 'Tampil dengan nama, bio, avatar, dan daftar item.', 'BIO-01', 'P1'],
            ['Tambah item (link, sosmed, dll) dari dashboard', 'Item muncul di halaman publik dengan urutan benar.', 'BIO-02', 'P1'],
            ['Drag & drop urutan item (SortableJS)', 'Urutan berubah dan tersimpan setelah reload.', 'BIO-03', 'P1'],
            ['Ganti tema & font biolink', 'Perubahan tampil di halaman publik.', 'BIO-04', 'P2'],
            ['Upload avatar PNG', 'Avatar tampil; file non-PNG / bukan PNG asli (magic bytes) ditolak.', 'BIO-05', 'P1'],
            ['Biolink dengan custom domain terverifikasi', 'Biolink tampil langsung di root domain kustom.', 'BIO-06', 'P1'],
            ['Analytics klik item biolink', 'Klik pada item biolink tercatat di analytics.', 'BIO-07', 'P1'],
            ['Tag meta halaman biolink', 'Robots noindex,follow; canonical = publicUrl biolink.', 'BIO-08', 'P2'],
        ],
    },
    {
        name: 'Analytics',
        cases: [
            ['Halaman analytics shortlink', 'Total klik, klik unik, tren, perangkat/browser/OS, referrer, negara tampil.', 'AN-01', 'P1'],
            ['Filter rentang tanggal analytics', 'Data mengikuti rentang yang dipilih.', 'AN-02', 'P1'],
            ['Klik baru langsung muncul', 'Setelah mengklik link, hitungan bertambah.', 'AN-03', 'P1'],
            ['IP tidak pernah tampil utuh', 'IP dianonimkan (oktet/segmen terakhir = 0).', 'AN-04', 'P1'],
            ['Negara asal pengunjung', 'Terisi dari header CDN (Cloudflare); tanpa CDN tetap aman (kosong).', 'AN-05', 'P2'],
            ['Admin: halaman analitik situs', 'KPI, tren, device/browser/OS, jam, hari, halaman terpopuler, referrer, shortlink terpopuler tampil.', 'AN-06', 'P1'],
            ['Admin: filter rentang analitik situs (7/30/90 hari)', 'Data & perbandingan mengikuti rentang.', 'AN-07', 'P2'],
        ],
    },
    {
        name: 'QR Code',
        cases: [
            ['QR tersedia untuk setiap shortlink', 'Ada tombol / halaman QR.', 'QR-01', 'P1'],
            ['Unduh QR', 'File gambar QR terunduh dan bisa dipindai.', 'QR-02', 'P1'],
        ],
    },
    {
        name: 'Custom Domain',
        cases: [
            { module: 'Req Domain (user)' },
            ['Akses halaman Req Domain dari sidebar', 'Form: nama, email, telepon, nama donatur, host, target + checkbox TOS/privasi/donasi.', 'DOM-01', 'P1'],
            ['Submit request valid', 'Request masuk status pending dan muncul di halaman request user.', 'DOM-02', 'P1'],
            ['Submit duplikat (host sama / sudah punya domain / masih ada request pending)', 'Ditolak dengan pesan jelas (batas 1 domain per user).', 'DOM-03', 'P1'],
            ['Submit tanpa centang TOS/privasi/donasi', 'Ditolak.', 'DOM-04', 'P1'],
            ['Halaman show request: cek DNS live', 'Menampilkan status CNAME + TXT secara realtime.', 'DOM-05', 'P1'],
            ['Tombol verifikasi DNS', 'Hanya muncul bila CNAME & TXT valid secara global.', 'DOM-06', 'P1'],
            ['Setelah verified: pakai domain untuk shortlink', 'Bisa dipilih di dropdown; link memakai domain tsb.', 'DOM-07', 'P1'],
            ['Setelah verified: pakai domain untuk biolink', 'Biolink tampil di root domain.', 'DOM-08', 'P1'],
            { module: 'Admin' },
            ['Admin accept/decline request', 'Status berubah; pesan admin tersimpan dan tampil di sisi user.', 'DOM-09', 'P1'],
            ['Admin hapus request', 'Request hilang dari daftar.', 'DOM-10', 'P2'],
            ['Domain sistem di /admin/domains', 'Add, verify, toggle primary, edit berfungsi.', 'DOM-11', 'P1'],
            ['Batas 1 domain per user (admin accept / tambah manual)', 'Tidak bisa menambah domain kedua.', 'DOM-12', 'P2'],
        ],
    },
    {
        name: 'Laporan',
        cases: [
            ['Halaman /report (penyalahgunaan)', 'Form publik tampil dan tersimpan ke antrean laporan.', 'RP-01', 'P1'],
            ['Halaman /report/bug', 'Form bug dengan kategori (shortlink/biolink/analytics/dashboard/auth/qr/other) tersimpan.', 'RP-02', 'P1'],
            ['Laporan dari dashboard user (/dashboard/reports)', 'User bisa submit dan melihat progres status (Open/Review/Solved).', 'RP-03', 'P1'],
            ['Admin: /admin/reports filter tipe & status', 'Filter abuse/bug serta status bekerja.', 'RP-04', 'P1'],
            ['Admin: update status laporan', 'Perubahan terlihat di sisi user (stepper).', 'RP-05', 'P1'],
            ['Badge notifikasi sidebar admin', 'Angka badge pada Laporan Penyalahgunaan, Laporan Bug, Semua Laporan, dan Req Domain sesuai jumlah yang belum selesai; berubah setelah diproses.', 'RP-06', 'P1'],
            ['Rate limit laporan', 'POST /report dan /report/bug masing-masing dibatasi 30/menit.', 'RP-07', 'P2'],
        ],
    },
    {
        name: 'Admin Panel',
        cases: [
            ['Akses /admin sebagai admin', 'Panel terbuka; landing halaman admin benar.', 'AD-01', 'P1'],
            ['Akses /admin sebagai user biasa', 'Ditolak (403 / redirect).', 'AD-02', 'P1'],
            ['Akses /dashboard sebagai admin', 'Admin tidak memakai dashboard user; redirect keluar.', 'AD-03', 'P1'],
            ['CRUD user (buat, edit, hapus, toggle role)', 'Berfungsi; field plan selalu free (tidak bisa diedit).', 'AD-04', 'P1'],
            ['Moderasi semua shortlink (list/edit/hapus)', 'Berfungsi.', 'AD-05', 'P1'],
            ['Aktivitas pengguna', 'Daftar login / aktivitas terlihat.', 'AD-06', 'P2'],
            ['Pengaturan situs (nama, tagline, base URL)', 'Perubahan berlaku; anonymous TTL read-only 90 hari.', 'AD-07', 'P1'],
            ['Manajemen backup (create/list/download/restore/delete)', 'Backup terbuat, bisa diunduh; restore wajib ketik nama file & membuat pre-restore dump.', 'AD-08', 'P1'],
            ['Halaman docs admin (/admin/docs)', '16 topik tampil.', 'AD-09', 'P3'],
            ['Halaman analitik situs', 'Tampil tanpa error JS (Chart.js).', 'AD-10', 'P1'],
            ['Admin logout', 'Sesi berakhir.', 'AD-11', 'P1'],
        ],
    },
    {
        name: 'Halaman Publik & SEO',
        cases: [
            ['Landing /, /pricing, /bio, /docs, /contact, /privacy, /terms', 'Semua tampil tanpa error; meta title & description unik per halaman.', 'SEO-01', 'P1'],
            ['Atribusi Zefoton Technologies', 'Footer / konten menyebut Zefolink adalah produk dari Zefoton Technologies.', 'SEO-02', 'P1'],
            ['/sitemap.xml', 'XML valid; memakai base URL kelolaan admin; mencakup /bio.', 'SEO-03', 'P1'],
            ['/robots.txt', 'Mengizinkan halaman marketing; memblokir /@, /s/, /admin, /dashboard, /login, /register.', 'SEO-04', 'P1'],
            ['Canonical & OG tag di halaman publik', 'Canonical memakai base URL; OG/Twitter card lengkap.', 'SEO-05', 'P2'],
            ['Redirect shortlink (splash)', 'Splash 3 detik lalu redirect ke tujuan; ada link laporkan.', 'SEO-06', 'P1'],
            ['Shortlink berpassword dari sisi publik', 'Unlock > splash > redirect.', 'SEO-07', 'P1'],
            ['Klik tercatat sebelum redirect', 'Klik tercatat walau pengunjung membatalkan redirect.', 'SEO-08', 'P1'],
            ['Pembuatan shortlink anonim dari landing', 'Berhasil; muncul hasil + QR.', 'SEO-09', 'P1'],
            ['Tombol donasi', 'Mengarah ke link donasi yang dikonfigurasi (di luar sistem).', 'SEO-10', 'P2'],
            ['404 untuk kode tidak dikenal', 'Tidak crash; ada halaman 404.', 'SEO-11', 'P1'],
            ['Footer biolink "Powered by Zefolink"', 'Ada link balik yang wajar.', 'SEO-12', 'P3'],
        ],
    },
    {
        name: 'Keamanan',
        cases: [
            ['HTTPS aktif (produksi)', 'Seluruh lalu lintas via HTTPS; tidak ada halaman HTTP.', 'SEC-01', 'P1'],
            ['Header keamanan (CSP, X-Frame-Options, dll)', 'Header terpasang pada respons halaman publik.', 'SEC-02', 'P1'],
            ['CSRF pada semua form', 'Form POST menyertakan token; tanpa token ditolak.', 'SEC-03', 'P1'],
            ['XSS: input berisi <script> pada judul/nama link', 'Di-escape, tidak tereksekusi.', 'SEC-04', 'P1'],
            ['SQL injection: parameter tidak valid', 'Tidak terjadi error SQL / kebocoran data.', 'SEC-05', 'P1'],
            ['Upload avatar: file bukan PNG (ekstensi & magic bytes)', 'Ditolak.', 'SEC-06', 'P1'],
            ['Path traversal pada restore backup', 'Nama file di luar direktori backup ditolak.', 'SEC-07', 'P1'],
            ['Rate limit shortlink publik', 'POST /shorten dibatasi 30/menit (sekali percobaan).', 'SEC-08', 'P2'],
            ['Akses /admin tanpa login', 'Redirect ke login.', 'SEC-09', 'P1'],
            ['Akses /admin sebagai user non-admin', 'Ditolak 403.', 'SEC-10', 'P1'],
            ['Cookie session httpOnly & Secure (produksi)', 'Tidak bisa dibaca JS; hanya dikirim via HTTPS.', 'SEC-11', 'P1'],
            ['Turnstile menolak token invalid (jika aktif)', 'Submit gagal dengan pesan.', 'SEC-12', 'P1'],
            ['Password tersimpan ter-hash', 'Database tidak menyimpan plaintext password.', 'SEC-13', 'P1'],
            ['Bot menekan form laporan/shorten', 'Rate limit &/atau Turnstile membatasi.', 'SEC-14', 'P2'],
        ],
    },
    {
        name: 'Privasi & Legal',
        cases: [
            ['Kebijakan Privasi akurat dengan sistem', 'Klaim sesuai kode: IP dianonimkan, TTL anonim 90 hari, tanpa penjualan data, tanpa cookie pelacakan pihak ketiga.', 'PV-01', 'P1'],
            ['Ketentuan Layanan akurat dengan sistem', 'Menyebut Zefolink produk Zefoton Technologies; custom domain via donasi (bukan gratis).', 'PV-02', 'P1'],
            ['Hak hapus akun', 'User bisa hapus akun; shortlink + biolink ikut terhapus, username bisa dipakai ulang.', 'PV-03', 'P1'],
            ['Retensi link anonim', 'Link anonim otomatis kedaluwarsa 90 hari.', 'PV-04', 'P1'],
            ['Cookie yang dipakai', 'Hanya cookie sesi autentikasi + XSRF (bukan pelacak).', 'PV-05', 'P1'],
        ],
    },
    {
        name: 'Performa & Production',
        cases: [
            ['Landing page memuat cepat', 'Catat waktu muat; wajar di bawah ~2-3 detik (3G).', 'PF-01', 'P1'],
            ['Console browser bebas error JS', 'Tidak ada error Chart.js/Alpine di halaman admin & dashboard.', 'PF-02', 'P1'],
            ['Halaman analytics tetap responsif dgn data banyak', 'Query admin analytics cepat (ada indeks pendukung).', 'PF-03', 'P1'],
            ['Worker & scheduler berjalan (produksi)', 'Antrean terproses; backup otomatis berjalan (cek backup terbaru).', 'PF-04', 'P1'],
            ['Migrasi berjalan di container app', 'php artisan migrate status clean (tanpa pending).', 'PF-05', 'P1'],
            ['Backup manual via /admin/backups', 'Backup baru terbuat dan bisa diunduh.', 'PF-06', 'P1'],
        ],
    },
];

const sheetNames = [];
modules.forEach((m) => {
    const ws = buildSheet(m.name, m.name, m.cases);
    sheetNames.push(m.name);
});

const sum = wb.addWorksheet('Rangkuman & Keputusan');
sum.columns = [{ width: 34 }, { width: 12 }, { width: 12 }, { width: 12 }, { width: 12 }];
['Modul', 'PASS', 'FAIL', 'N/A', 'Total'].forEach((h, i) => {
    const c = sum.getCell(2, i + 1);
    c.value = h;
    c.fill = headerFill;
    c.font = headerFont;
    c.alignment = { horizontal: 'center' };
});
let sr = 3;
for (const sn of sheetNames) {
    sum.getCell(sr, 1).value = sn;
    ['PASS', 'FAIL', 'N/A'].forEach((col, i) => {
        const cell = sum.getCell(sr, i + 2);
        cell.value = { formula: "COUNTIF('" + sn + "'!F:F,\"" + col + "\")", result: 0 };
        cell.alignment = { horizontal: 'center' };
    });
    const t = sum.getCell(sr, 5);
    t.value = { formula: "COUNTA('" + sn + "'!A:A)-4", result: 0 };
    t.alignment = { horizontal: 'center' };
    sr++;
}
sum.getCell(sr, 1).value = 'TOTAL';
sum.getCell(sr, 1).font = { bold: true };
for (let i = 2; i <= 5; i++) {
    const cell = sum.getCell(sr, i);
    cell.value = { formula: 'SUM(' + String.fromCharCode(64 + i) + '3:' + String.fromCharCode(64 + i) + (sr - 1) + ')', result: 0 };
    cell.font = { bold: true };
    cell.alignment = { horizontal: 'center' };
}

sr += 2;
sum.getCell(sr, 1).value = 'KEPUTUSAN RILIS';
sum.getCell(sr, 1).font = { bold: true, size: 13 };
sum.mergeCells(sr, 1, sr, 5);
sr += 2;
const rows2 = [
    ['Kriteria layak rilis', 'Seluruh skenario prioritas P1 (High) berstatus PASS, tidak ada FAIL yang memblokir fungsi inti.'],
    ['Persetujuan QA / Penguji', 'Nama: ____________   Tanda tangan: ____________   Tanggal: ____________'],
    ['Persetujuan Owner / Zefoton Technologies', 'Nama: ____________   Tanda tangan: ____________   Tanggal: ____________'],
    ['Status', 'pilih: Layak Rilis ke Publik (https://mysrc.me)  /  Perlu Perbaikan  /  Tidak Layak'],
];
rows2.forEach((r, i) => {
    sum.getCell(sr + i, 1).value = r[0];
    sum.getCell(sr + i, 1).font = { bold: true };
    sum.mergeCells(sr + i, 2, sr + i, 5);
    sum.getCell(sr + i, 2).value = r[1];
    sum.getCell(sr + i, 2).alignment = wrap;
});

const out = '/home/nafiurohman/www/dev/zefolink/uat/Zefolink_UAT_Checklist.xlsx';
wb.xlsx.writeFile(out).then(() => {
    console.log('OK ->', out);
    console.log('Sheets:', wb.worksheets.map((s) => s.name).join(', '));
}).catch((e) => {
    console.error(e);
    process.exit(1);
});
