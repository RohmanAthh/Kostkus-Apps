<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumentasi Sistem, Stack &amp; API — Kostkus</title>
    <meta name="description" content="Dokumentasi lengkap Kostkus: keunggulan bisnis, arsitektur sistem, tech stack Web &amp; Android, alur operasional, akun demo, dan referensi REST API v1.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #FAFAFA;
            color: #0F172A;
            -webkit-font-smoothing: antialiased;
        }
        code, pre {
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
        }
        .tnum { font-variant-numeric: tabular-nums; }
    </style>
</head>
<body class="min-h-screen flex flex-col text-[13.5px] leading-relaxed">

    <!-- Top Navbar -->
    <header class="bg-white/95 backdrop-blur border-b border-[#E2E8F0] sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-14 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('landing') }}" class="flex items-center gap-2 hover:opacity-80 transition">
                    <div class="w-7 h-7 rounded-lg bg-[#181E4B] text-white flex items-center justify-center font-bold text-xs">K</div>
                    <span class="font-semibold text-[14px] tracking-tight text-[#0F172A]">Kostkus</span>
                </a>
                <span class="text-[#CBD5E1]">/</span>
                <span class="text-[13px] font-medium text-[#64748B]">Dokumentasi</span>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                <a href="{{ route('landing') }}" class="hidden sm:inline-flex px-3 py-1.5 rounded-lg text-[12px] font-medium text-[#64748B] hover:text-[#0F172A]">Beranda</a>
                <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-[12px] font-medium text-[#0F172A]">Masuk</a>
                <a href="{{ route('demo') }}" class="px-3.5 py-1.5 rounded-lg bg-[#181E4B] hover:bg-[#111524] text-white text-[12px] font-semibold">Coba Demo</a>
            </div>
        </div>
    </header>

    <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 py-8 lg:py-10 flex-1 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">

        <!-- Sticky Left Table of Contents -->
        <aside class="lg:col-span-3">
            <div class="lg:sticky lg:top-20 bg-white rounded-xl border border-[#E2E8F0] p-4 space-y-1">
                <p class="px-2.5 pb-2 text-[11px] font-bold uppercase tracking-wider text-[#64748B]">Daftar Isi</p>
                <a href="#ringkasan" class="block px-2.5 py-1.5 rounded-lg text-[13px] font-medium text-[#334155] hover:bg-[#F1F5F9] hover:text-[#0F172A]">1. Ringkasan &amp; Nilai Bisnis</a>
                <a href="#keunggulan" class="block px-2.5 py-1.5 rounded-lg text-[13px] font-medium text-[#334155] hover:bg-[#F1F5F9] hover:text-[#0F172A]">2. Keunggulan Utama</a>
                <a href="#perbandingan" class="block px-2.5 py-1.5 rounded-lg text-[13px] font-medium text-[#334155] hover:bg-[#F1F5F9] hover:text-[#0F172A]">3. Manual vs Kostkus</a>
                <a href="#stack" class="block px-2.5 py-1.5 rounded-lg text-[13px] font-medium text-[#334155] hover:bg-[#F1F5F9] hover:text-[#0F172A]">4. Arsitektur &amp; Tech Stack</a>
                <a href="#modul" class="block px-2.5 py-1.5 rounded-lg text-[13px] font-medium text-[#334155] hover:bg-[#F1F5F9] hover:text-[#0F172A]">5. Modul &amp; Alur Sistem</a>
                <a href="#keamanan" class="block px-2.5 py-1.5 rounded-lg text-[13px] font-medium text-[#334155] hover:bg-[#F1F5F9] hover:text-[#0F172A]">6. Keamanan &amp; Performa</a>
                <a href="#demo-akun" class="block px-2.5 py-1.5 rounded-lg text-[13px] font-medium text-[#334155] hover:bg-[#F1F5F9] hover:text-[#0F172A]">7. Uji Coba &amp; Akun Demo</a>
                <a href="#api" class="block px-2.5 py-1.5 rounded-lg text-[13px] font-medium text-[#334155] hover:bg-[#F1F5F9] hover:text-[#0F172A]">8. Referensi REST API v1</a>
            </div>
        </aside>

        <!-- Main Documentation Content -->
        <main class="lg:col-span-9 space-y-10 min-w-0">

            <!-- 1. Hero / Ringkasan & Nilai Bisnis -->
            <section id="ringkasan" class="bg-white rounded-2xl border border-[#E2E8F0] p-6 sm:p-8 space-y-5">
                <div class="flex flex-wrap items-center gap-2 text-[11px] font-semibold">
                    <span class="px-2.5 py-1 rounded-md bg-[#181E4B] text-white">Versi 1.0</span>
                    <span class="px-2.5 py-1 rounded-md bg-[#F1F5F9] text-[#334155]">Laravel 13 + Kotlin Compose</span>
                    <span class="px-2.5 py-1 rounded-md bg-[#ECFDF5] text-[#065F46]">Siap Uji Coba Interaktif</span>
                </div>

                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#0F172A]">Dokumentasi Sistem Kostkus</h1>
                    <p class="text-[#475569] mt-2 text-[14.5px] max-w-3xl">
                        <strong>Kostkus</strong> adalah platform manajemen operasional rumah kost (*boarding house*) terpadu untuk dua peran sekaligus: <strong>Pengelola/Pemilik</strong> dan <strong>Penghuni Kamar</strong>. Seluruh alur—mulai dari pendataan unit kamar, kontrak sewa, penagihan bulanan, verifikasi transfer, pelaporan kendala, log paket kurir, hingga rekap laba bersih—berjalan dalam satu sumber data (*single source of truth*) di Web, Android Native, dan iOS Web PWA.
                    </p>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
                    <div class="rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] p-3.5">
                        <p class="text-[11px] text-[#64748B] font-medium">Platform Aktif</p>
                        <p class="text-[18px] font-bold text-[#0F172A] mt-0.5">Web, Android, iOS</p>
                    </div>
                    <div class="rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] p-3.5">
                        <p class="text-[11px] text-[#64748B] font-medium">Ukuran APK Rilis</p>
                        <p class="text-[18px] font-bold text-[#0F172A] mt-0.5 tnum">~2.1 MB</p>
                    </div>
                    <div class="rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] p-3.5">
                        <p class="text-[11px] text-[#64748B] font-medium">Endpoint API v1</p>
                        <p class="text-[18px] font-bold text-[#0F172A] mt-0.5 tnum">45+ Rute</p>
                    </div>
                    <div class="rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] p-3.5">
                        <p class="text-[11px] text-[#64748B] font-medium">Target Respon API</p>
                        <p class="text-[18px] font-bold text-[#0F172A] mt-0.5 tnum">&lt; 200 ms</p>
                    </div>
                </div>
            </section>

            <!-- 2. Keunggulan Utama (Marketing & Operasional) -->
            <section id="keunggulan" class="space-y-4">
                <div>
                    <h2 class="text-lg font-bold text-[#0F172A]">2. Keunggulan Menggunakan Kostkus</h2>
                    <p class="text-[#64748B] text-[13px] mt-0.5">Nilai tambah nyata bagi pemilik kost, pengelola harian, maupun penghuni.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 space-y-2">
                        <h3 class="font-semibold text-[14.5px] text-[#0F172A]">1. Akhiri Rekap Bukti Transfer via Chat</h3>
                        <p class="text-[#475569] text-[13px]">
                            Penghuni mengunggah bukti transfer langsung pada tagihan bulanannya. Pengelola cukup memverifikasi 1-klik dari web atau HP—kwitansi digital resmi dan nomor invoice terbit otomatis tanpa edit manual.
                        </p>
                    </div>
                    <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 space-y-2">
                        <h3 class="font-semibold text-[14.5px] text-[#0F172A]">2. Transparansi Laba Bersih &amp; Ekspor CSV</h3>
                        <p class="text-[#475569] text-[13px]">
                            Tidak hanya mencatat uang masuk, Kostkus mencatat pengeluaran operasional (listrik, air, kebersihan, perbaikan) sehingga pemilik langsung melihat laba bersih bulanan dan dapat mengunduh rekap CSV.
                        </p>
                    </div>
                    <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 space-y-2">
                        <h3 class="font-semibold text-[14.5px] text-[#0F172A]">3. Proteksi Check-Out Anti-Tunggakan</h3>
                        <p class="text-[#475569] text-[13px]">
                            Saat penghuni mengajukan selesai sewa atau pindah kamar, sistem otomatis memeriksa tagihan belum lunas di seluruh riwayat kontraknya agar tidak ada tunggakan yang terlewat.
                        </p>
                    </div>
                    <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 space-y-2">
                        <h3 class="font-semibold text-[14.5px] text-[#0F172A]">4. Layanan Harian Penghuni Terpusat</h3>
                        <p class="text-[#475569] text-[13px]">
                            Pelaporan kerusakan AC/air/Wi-Fi berstatus jelas (*Dilaporkan → Diproses → Selesai*), pencatatan paket kurir di pos jaga, permintaan cek CCTV, inventaris kamar, hingga papan pengumuman kost.
                        </p>
                    </div>
                    <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 space-y-2">
                        <h3 class="font-semibold text-[14.5px] text-[#0F172A]">5. Multi-Perangkat Tanpa Wajib App Store</h3>
                        <p class="text-[#475569] text-[13px]">
                            Pengguna Android dapat memakai aplikasi native Kotlin yang sangat ringan (~2.1 MB), sedangkan pengguna iPhone maupun desktop cukup membuka browser atau memasangnya sebagai PWA.
                        </p>
                    </div>
                    <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 space-y-2">
                        <h3 class="font-semibold text-[14.5px] text-[#0F172A]">6. Privasi Dokumen &amp; Isolasi Peran Ketat</h3>
                        <p class="text-[#475569] text-[13px]">
                            Foto KTP dan bukti bayar disimpan di penyimpanan privat dengan *signed URL* sementara, dilengkapi pembatasan akses per-peran (*RBAC*) dan pencabutan sesi perangkat lain saat ubah sandi.
                        </p>
                    </div>
                </div>
            </section>

            <!-- 3. Perbandingan Cara Lama vs Kostkus -->
            <section id="perbandingan" class="bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden">
                <div class="px-6 py-5 border-b border-[#E2E8F0]">
                    <h2 class="text-lg font-bold text-[#0F172A]">3. Pengelolaan Manual vs Ekosistem Kostkus</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[12px] font-semibold text-[#475569]">
                                <th class="py-3 px-6">Aspek Operasional</th>
                                <th class="py-3 px-6">Cara Konvensional (Chat + Spreadsheet)</th>
                                <th class="py-3 px-6 text-[#181E4B]">Dengan Kostkus</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E8F0] text-[13px]">
                            <tr>
                                <td class="py-3.5 px-6 font-medium text-[#0F172A]">Bukti Transfer &amp; Kwitansi</td>
                                <td class="py-3.5 px-6 text-[#64748B]">Tenggelam di grup/chat WhatsApp, cek mutasi satu per satu.</td>
                                <td class="py-3.5 px-6 text-[#0F172A]">Terlampir di tagihan masing-masing, verifikasi 1-klik, kwitansi PNG otomatis.</td>
                            </tr>
                            <tr>
                                <td class="py-3.5 px-6 font-medium text-[#0F172A]">Status Kamar Kosong</td>
                                <td class="py-3.5 px-6 text-[#64748B]">Harus tanya penjaga kost atau buka file Excel terpisah.</td>
                                <td class="py-3.5 px-6 text-[#0F172A]">Matriks kamar real-time menampilkan unit terisi, kosong, dan perawatan.</td>
                            </tr>
                            <tr>
                                <td class="py-3.5 px-6 font-medium text-[#0F172A]">Laporan Kerusakan</td>
                                <td class="py-3.5 px-6 text-[#64748B]">Sering terlupa atau tidak jelas sudah ditangani teknisi atau belum.</td>
                                <td class="py-3.5 px-6 text-[#0F172A]">Tiket kendala berfoto dengan jadwal teknisi &amp; bukti penyelesaian.</td>
                            </tr>
                            <tr>
                                <td class="py-3.5 px-6 font-medium text-[#0F172A]">Pembukuan Bulanan</td>
                                <td class="py-3.5 px-6 text-[#64748B]">Rekap akhir bulan memakan waktu dan rawan salah hitung denda.</td>
                                <td class="py-3.5 px-6 text-[#0F172A]">Tagihan massal otomatis, hitungan laba bersih langsung jadi + ekspor CSV.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- 4. Arsitektur & Tech Stack -->
            <section id="stack" class="bg-white rounded-2xl border border-[#E2E8F0] p-6 sm:p-8 space-y-6">
                <div>
                    <h2 class="text-lg font-bold text-[#0F172A]">4. Arsitektur Sistem &amp; Tech Stack</h2>
                    <p class="text-[#64748B] text-[13px] mt-1">Dibangun dengan pemisahan layer yang rapi sehingga satu backend melayani Web maupun aplikasi mobile secara bersamaan.</p>
                </div>

                <!-- Diagram Alir Arsitektur Sederhana -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-stretch">
                    <div class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-4 space-y-2">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#64748B]">Client Layer</p>
                        <p class="font-semibold text-[#0F172A]">Web &amp; Mobile Apps</p>
                        <ul class="text-[12.5px] text-[#475569] space-y-1">
                            <li>• Android Native (Kotlin + Jetpack Compose)</li>
                            <li>• Web Dashboard Pengelola (Desktop SaaS)</li>
                            <li>• Web &amp; iOS PWA Penghuni (1:1 Mobile UI)</li>
                        </ul>
                    </div>
                    <div class="rounded-xl border border-[#181E4B]/20 bg-[#181E4B]/[0.03] p-4 space-y-2">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#181E4B]">Application &amp; API Layer</p>
                        <p class="font-semibold text-[#0F172A]">Laravel 13 + Sanctum</p>
                        <ul class="text-[12.5px] text-[#475569] space-y-1">
                            <li>• REST API <code>/api/v1</code> (Token Bearer)</li>
                            <li>• Session Auth untuk Web &amp; Demo</li>
                            <li>• Middleware RBAC (<code>pengelola</code> / <code>penghuni</code>)</li>
                        </ul>
                    </div>
                    <div class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-4 space-y-2">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#64748B]">Data &amp; Storage Layer</p>
                        <p class="font-semibold text-[#0F172A]">MySQL 8.0 + Private Storage</p>
                        <ul class="text-[12.5px] text-[#475569] space-y-1">
                            <li>• Relasional terindeks (Rooms, Leases, Payments)</li>
                            <li>• File Cache &amp; PHP OPcache + JIT</li>
                            <li>• Signed URL untuk KTP &amp; Bukti Transfer</li>
                        </ul>
                    </div>
                </div>

                <!-- Rincian Teknologi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                    <div class="rounded-xl border border-[#E2E8F0] p-4 space-y-2">
                        <h3 class="font-semibold text-[14px] text-[#0F172A]">Stack Backend &amp; Web</h3>
                        <ul class="text-[12.5px] text-[#475569] space-y-1.5">
                            <li><strong>Framework:</strong> Laravel 13 (PHP 8.4/8.5)</li>
                            <li><strong>Autentikasi API:</strong> Laravel Sanctum v4</li>
                            <li><strong>Database:</strong> MySQL 8.0</li>
                            <li><strong>Frontend Web:</strong> Laravel Blade + Tailwind CSS + Vanilla JS</li>
                            <li><strong>Pengujian &amp; Kualitas:</strong> PHPUnit Feature Tests &amp; Laravel Pint</li>
                        </ul>
                    </div>
                    <div class="rounded-xl border border-[#E2E8F0] p-4 space-y-2">
                        <h3 class="font-semibold text-[14px] text-[#0F172A]">Stack Android Native</h3>
                        <ul class="text-[12.5px] text-[#475569] space-y-1.5">
                            <li><strong>Bahasa &amp; UI:</strong> Kotlin 2.0 + Jetpack Compose BOM + Material 3</li>
                            <li><strong>Jaringan:</strong> Retrofit 2.11 + OkHttp 4.12 (15 MB HTTP Cache)</li>
                            <li><strong>Pemuatan Gambar:</strong> Coil 2.7 (terintegrasi OkHttp Auth)</li>
                            <li><strong>Penyimpanan Lokal:</strong> EncryptedSharedPreferences (RAM-cached)</li>
                            <li><strong>Optimasi Rilis:</strong> R8 Minification &amp; Resource Shrinking (~2.1 MB)</li>
                        </ul>
                    </div>
                </div>
            </section>

            <!-- 5. Modul & Alur Sistem -->
            <section id="modul" class="bg-white rounded-2xl border border-[#E2E8F0] p-6 sm:p-8 space-y-5">
                <div>
                    <h2 class="text-lg font-bold text-[#0F172A]">5. Modul &amp; Alur Operasional Sistem</h2>
                    <p class="text-[#64748B] text-[13px] mt-1">Setiap modul saling terhubung untuk memastikan data kamar, penghuni, dan kas selalu sinkron.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 text-[12.5px]">
                    <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] space-y-1.5">
                        <p class="font-semibold text-[#0F172A]">Kamar &amp; Inventaris</p>
                        <p class="text-[#475569]">Pengelolaan nomor kamar, lantai, tarif bulanan, status (tersedia/terisi/perbaikan), serta daftar fasilitas &amp; log kondisi per unit.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] space-y-1.5">
                        <p class="font-semibold text-[#0F172A]">Penghuni &amp; Kontrak Sewa</p>
                        <p class="text-[#475569]">Registrasi penghuni + foto KTP privat, penetapan kontrak awal, pindah kamar, reset kata sandi, dan check-out dengan cek tunggakan.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] space-y-1.5">
                        <p class="font-semibold text-[#0F172A]">Tagihan &amp; Kwitansi</p>
                        <p class="text-[#475569]">Terbitkan tagihan bulanan massal, terima unggahan bukti bayar, verifikasi/tolak, catat bayar tunai, bebas denda, dan cetak kwitansi.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] space-y-1.5">
                        <p class="font-semibold text-[#0F172A]">Pengeluaran &amp; Laba Bersih</p>
                        <p class="text-[#475569]">Catat beban biaya operasional kost per kategori, hitung selisih pemasukan vs pengeluaran, dan ekspor laporan keuangan CSV.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] space-y-1.5">
                        <p class="font-semibold text-[#0F172A]">Tiket Kendala Kamar</p>
                        <p class="text-[#475569]">Penghuni melapor disertai foto; pengelola menjadwalkan teknisi, memulai pengerjaan, hingga menandai selesai dengan foto hasil.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] space-y-1.5">
                        <p class="font-semibold text-[#0F172A]">Paket, CCTV &amp; Pengumuman</p>
                        <p class="text-[#475569]">Pencatatan paket kurir tiba &amp; serah terima, pengajuan tinjauan rekaman CCTV koridor, serta siaran pengumuman kost.</p>
                    </div>
                </div>
            </section>

            <!-- 6. Keamanan & Optimasi Performa -->
            <section id="keamanan" class="bg-white rounded-2xl border border-[#E2E8F0] p-6 sm:p-8 space-y-4">
                <h2 class="text-lg font-bold text-[#0F172A]">6. Keamanan &amp; Optimasi Performa</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-[13px] text-[#475569]">
                    <ul class="space-y-2 list-disc list-inside">
                        <li><strong>Isolasi Peran &amp; Kepemilikan Data:</strong> Penghuni hanya dapat mengakses tagihan, kendala, paket, dan inventaris milik kontrak aktifnya sendiri.</li>
                        <li><strong>Pencabutan Sesi Otomatis:</strong> Mengubah kata sandi otomatis mencabut seluruh token Sanctum perangkat lain sambil menjaga sesi aktif tetap berjalan.</li>
                        <li><strong>Rate Limiting &amp; Password Guard:</strong> Endpoint login dilindungi <code>throttle:login</code> dan middleware <code>password.changed</code>.</li>
                    </ul>
                    <ul class="space-y-2 list-disc list-inside">
                        <li><strong>Unified Dashboard Payload:</strong> Satu panggilan <code>GET /api/v1/dashboard</code> memuat ringkasan kamar, tagihan, pengumuman, dan hitungan antrean.</li>
                        <li><strong>Query &amp; Cache Efisien:</strong> Ringkasan pembayaran dikonsolidasikan dalam query agregasi SQL tunggal serta caching pengaturan kost.</li>
                        <li><strong>Multi-Worker + OPcache JIT:</strong> Server lokal berjalan dengan 12 worker PHP CLI + Zend OPcache sehingga respons API konsisten cepat.</li>
                    </ul>
                </div>
            </section>

            <!-- 7. Uji Coba & Akun Demo -->
            <section id="demo-akun" class="bg-white rounded-2xl border border-[#E2E8F0] p-6 sm:p-8 space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-[#0F172A]">7. Panduan Uji Coba &amp; Akun Demo</h2>
                        <p class="text-[#64748B] text-[13px] mt-0.5">Gunakan mode Demo Interaktif 1-klik atau login manual dengan kredensial berikut.</p>
                    </div>
                    <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-[12px] font-semibold text-[#0F172A]">Buka Halaman Login</a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-[#0F172A]">Pengelola / Admin</span>
                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded bg-[#181E4B] text-white">role: pengelola</span>
                        </div>
                        <div class="text-[#475569] text-[12.5px]">No. HP: <code>081234567890</code></div>
                        <div class="text-[#475569] text-[12.5px]">Sandi: <code>Password123</code></div>
                        <div class="pt-1 flex flex-wrap gap-2">
                            <a href="{{ route('demo') }}" class="text-[12px] font-semibold text-[#181E4B] hover:underline">Buka Web Pengelola →</a>
                            <a href="{{ route('demo', ['mode' => 'iphone', 'role' => 'pengelola']) }}" class="text-[12px] font-semibold text-[#475569] hover:underline">Buka di iPhone →</a>
                        </div>
                    </div>

                    <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-[#0F172A]">Penghuni (Kamar A-101)</span>
                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded bg-[#ECFDF5] text-[#065F46]">role: penghuni</span>
                        </div>
                        <div class="text-[#475569] text-[12.5px]">No. HP: <code>085711112222</code></div>
                        <div class="text-[#475569] text-[12.5px]">Sandi: <code>Password123</code></div>
                        <div class="pt-1 flex flex-wrap gap-2">
                            <a href="{{ route('demo', ['mode' => 'desktop', 'role' => 'penghuni']) }}" class="text-[12px] font-semibold text-[#181E4B] hover:underline">Buka Web Penghuni →</a>
                            <a href="{{ route('demo', ['mode' => 'iphone', 'role' => 'penghuni']) }}" class="text-[12px] font-semibold text-[#475569] hover:underline">Buka di iPhone →</a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 8. Referensi Lengkap REST API v1 -->
            <section id="api" class="bg-white rounded-2xl border border-[#E2E8F0] p-6 sm:p-8 space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-[#0F172A]">8. Referensi REST API (<code>/api/v1</code>)</h2>
                        <p class="text-[#64748B] text-[13px] mt-0.5">Seluruh endpoint terautentikasi menggunakan header <code>Authorization: Bearer &lt;token&gt;</code> dan <code>Accept: application/json</code>.</p>
                    </div>
                    <div class="flex flex-wrap gap-1.5" id="apiFilters">
                        <button type="button" onclick="filterApi('all')" data-filter="all" class="api-filter px-2.5 py-1 rounded-lg text-[11.5px] font-semibold bg-[#181E4B] text-white cursor-pointer">Semua</button>
                        <button type="button" onclick="filterApi('auth')" data-filter="auth" class="api-filter px-2.5 py-1 rounded-lg text-[11.5px] font-medium bg-[#F1F5F9] text-[#475569] cursor-pointer">Auth &amp; Profil</button>
                        <button type="button" onclick="filterApi('finance')" data-filter="finance" class="api-filter px-2.5 py-1 rounded-lg text-[11.5px] font-medium bg-[#F1F5F9] text-[#475569] cursor-pointer">Keuangan</button>
                        <button type="button" onclick="filterApi('rooms')" data-filter="rooms" class="api-filter px-2.5 py-1 rounded-lg text-[11.5px] font-medium bg-[#F1F5F9] text-[#475569] cursor-pointer">Kamar &amp; Penghuni</button>
                        <button type="button" onclick="filterApi('ops')" data-filter="ops" class="api-filter px-2.5 py-1 rounded-lg text-[11.5px] font-medium bg-[#F1F5F9] text-[#475569] cursor-pointer">Operasional</button>
                    </div>
                </div>

                <div class="overflow-x-auto border border-[#E2E8F0] rounded-xl">
                    <table class="w-full text-left border-collapse text-[12.5px]">
                        <thead>
                            <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11.5px] font-semibold text-[#475569]">
                                <th class="py-2.5 px-4 w-20">Method</th>
                                <th class="py-2.5 px-4">Endpoint</th>
                                <th class="py-2.5 px-4">Keterangan</th>
                                <th class="py-2.5 px-4 w-28">Akses</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E8F0]" id="apiTableBody">
                            <!-- Auth & Dashboard -->
                            <tr data-cat="auth"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#EEF2FF] text-[#3730A3] font-semibold text-[11px]">POST</span></td><td class="py-2.5 px-4"><code>/login</code></td><td class="py-2.5 px-4 text-[#475569]">Autentikasi pengguna &amp; terbitkan token Sanctum</td><td class="py-2.5 px-4 text-[#64748B]">Publik</td></tr>
                            <tr data-cat="auth"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#EEF2FF] text-[#3730A3] font-semibold text-[11px]">POST</span></td><td class="py-2.5 px-4"><code>/logout</code></td><td class="py-2.5 px-4 text-[#475569]">Cabut token sesi saat ini</td><td class="py-2.5 px-4 text-[#64748B]">Semua</td></tr>
                            <tr data-cat="auth"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#ECFDF5] text-[#065F46] font-semibold text-[11px]">GET</span></td><td class="py-2.5 px-4"><code>/me</code></td><td class="py-2.5 px-4 text-[#475569]">Ambil profil user yang sedang masuk</td><td class="py-2.5 px-4 text-[#64748B]">Semua</td></tr>
                            <tr data-cat="auth"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#FFFBEB] text-[#92400E] font-semibold text-[11px]">PATCH</span></td><td class="py-2.5 px-4"><code>/me/password</code></td><td class="py-2.5 px-4 text-[#475569]">Ubah sandi &amp; cabut sesi perangkat lain</td><td class="py-2.5 px-4 text-[#64748B]">Semua</td></tr>
                            <tr data-cat="auth"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#ECFDF5] text-[#065F46] font-semibold text-[11px]">GET</span></td><td class="py-2.5 px-4"><code>/dashboard</code></td><td class="py-2.5 px-4 text-[#475569]">Ringkasan terpadu sesuai peran aktif</td><td class="py-2.5 px-4 text-[#64748B]">Semua</td></tr>
                            <tr data-cat="auth"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#ECFDF5] text-[#065F46] font-semibold text-[11px]">GET</span></td><td class="py-2.5 px-4"><code>/settings</code></td><td class="py-2.5 px-4 text-[#475569]">Baca profil kost, rekening bank, aturan denda</td><td class="py-2.5 px-4 text-[#64748B]">Semua</td></tr>
                            <tr data-cat="auth"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#FFFBEB] text-[#92400E] font-semibold text-[11px]">PATCH</span></td><td class="py-2.5 px-4"><code>/settings</code></td><td class="py-2.5 px-4 text-[#475569]">Perbarui pengaturan kost &amp; rekening</td><td class="py-2.5 px-4 text-[#181E4B] font-medium">Pengelola</td></tr>

                            <!-- Finance -->
                            <tr data-cat="finance"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#ECFDF5] text-[#065F46] font-semibold text-[11px]">GET</span></td><td class="py-2.5 px-4"><code>/payments</code></td><td class="py-2.5 px-4 text-[#475569]">Daftar tagihan (mendukung filter status &amp; <code>?search=</code>)</td><td class="py-2.5 px-4 text-[#64748B]">Semua</td></tr>
                            <tr data-cat="finance"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#ECFDF5] text-[#065F46] font-semibold text-[11px]">GET</span></td><td class="py-2.5 px-4"><code>/payments/summary</code></td><td class="py-2.5 px-4 text-[#475569]">Ringkasan target, terbayar, tunggakan bulanan</td><td class="py-2.5 px-4 text-[#181E4B] font-medium">Pengelola</td></tr>
                            <tr data-cat="finance"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#EEF2FF] text-[#3730A3] font-semibold text-[11px]">POST</span></td><td class="py-2.5 px-4"><code>/payments/generate</code></td><td class="py-2.5 px-4 text-[#475569]">Terbitkan tagihan sewa bulanan massal</td><td class="py-2.5 px-4 text-[#181E4B] font-medium">Pengelola</td></tr>
                            <tr data-cat="finance"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#ECFDF5] text-[#065F46] font-semibold text-[11px]">GET</span></td><td class="py-2.5 px-4"><code>/payments/{id}/receipt</code></td><td class="py-2.5 px-4 text-[#475569]">Data kwitansi resmi pembayaran lunas</td><td class="py-2.5 px-4 text-[#64748B]">Semua</td></tr>
                            <tr data-cat="finance"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#EEF2FF] text-[#3730A3] font-semibold text-[11px]">POST</span></td><td class="py-2.5 px-4"><code>/payments/{id}/proofs</code></td><td class="py-2.5 px-4 text-[#475569]">Unggah foto bukti transfer pembayaran</td><td class="py-2.5 px-4 text-[#065F46] font-medium">Penghuni</td></tr>
                            <tr data-cat="finance"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#EEF2FF] text-[#3730A3] font-semibold text-[11px]">POST</span></td><td class="py-2.5 px-4"><code>/payments/{id}/verify</code></td><td class="py-2.5 px-4 text-[#475569]">Setujui atau tolak bukti transfer penghuni</td><td class="py-2.5 px-4 text-[#181E4B] font-medium">Pengelola</td></tr>
                            <tr data-cat="finance"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#EEF2FF] text-[#3730A3] font-semibold text-[11px]">POST</span></td><td class="py-2.5 px-4"><code>/payments/{id}/cash</code></td><td class="py-2.5 px-4 text-[#475569]">Catat pelunasan pembayaran tunai</td><td class="py-2.5 px-4 text-[#181E4B] font-medium">Pengelola</td></tr>
                            <tr data-cat="finance"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#ECFDF5] text-[#065F46] font-semibold text-[11px]">GET</span></td><td class="py-2.5 px-4"><code>/expenses</code> &amp; <code>/reports/financial</code></td><td class="py-2.5 px-4 text-[#475569]">Daftar beban biaya &amp; kalkulasi laba bersih bulanan</td><td class="py-2.5 px-4 text-[#181E4B] font-medium">Pengelola</td></tr>
                            <tr data-cat="finance"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#ECFDF5] text-[#065F46] font-semibold text-[11px]">GET</span></td><td class="py-2.5 px-4"><code>/reports/financial/export</code></td><td class="py-2.5 px-4 text-[#475569]">Unduh laporan keuangan dalam format CSV</td><td class="py-2.5 px-4 text-[#181E4B] font-medium">Pengelola</td></tr>

                            <!-- Rooms & Residents -->
                            <tr data-cat="rooms"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#ECFDF5] text-[#065F46] font-semibold text-[11px]">GET</span></td><td class="py-2.5 px-4"><code>/rooms</code></td><td class="py-2.5 px-4 text-[#475569]">Daftar unit kamar beserta status hunian</td><td class="py-2.5 px-4 text-[#181E4B] font-medium">Pengelola</td></tr>
                            <tr data-cat="rooms"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#EEF2FF] text-[#3730A3] font-semibold text-[11px]">POST</span></td><td class="py-2.5 px-4"><code>/rooms</code></td><td class="py-2.5 px-4 text-[#475569]">Tambah unit kamar &amp; harga sewa baru</td><td class="py-2.5 px-4 text-[#181E4B] font-medium">Pengelola</td></tr>
                            <tr data-cat="rooms"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#ECFDF5] text-[#065F46] font-semibold text-[11px]">GET</span></td><td class="py-2.5 px-4"><code>/rooms/{id}/inventories</code></td><td class="py-2.5 px-4 text-[#475569]">Daftar inventaris &amp; kondisi fasilitas kamar</td><td class="py-2.5 px-4 text-[#64748B]">Semua</td></tr>
                            <tr data-cat="rooms"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#ECFDF5] text-[#065F46] font-semibold text-[11px]">GET</span></td><td class="py-2.5 px-4"><code>/residents</code></td><td class="py-2.5 px-4 text-[#475569]">Daftar penghuni aktif &amp; riwayat checkout</td><td class="py-2.5 px-4 text-[#181E4B] font-medium">Pengelola</td></tr>
                            <tr data-cat="rooms"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#EEF2FF] text-[#3730A3] font-semibold text-[11px]">POST</span></td><td class="py-2.5 px-4"><code>/residents</code> &amp; <code>/residents/{id}/ktp</code></td><td class="py-2.5 px-4 text-[#475569]">Registrasi penghuni baru &amp; unggah foto KTP privat</td><td class="py-2.5 px-4 text-[#181E4B] font-medium">Pengelola</td></tr>
                            <tr data-cat="rooms"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#EEF2FF] text-[#3730A3] font-semibold text-[11px]">POST</span></td><td class="py-2.5 px-4"><code>/leases</code> &amp; <code>/leases/{id}/move</code></td><td class="py-2.5 px-4 text-[#475569]">Buat kontrak sewa baru &amp; pindah kamar</td><td class="py-2.5 px-4 text-[#181E4B] font-medium">Pengelola</td></tr>
                            <tr data-cat="rooms"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#EEF2FF] text-[#3730A3] font-semibold text-[11px]">POST</span></td><td class="py-2.5 px-4"><code>/leases/{id}/checkout</code></td><td class="py-2.5 px-4 text-[#475569]">Selesaikan kontrak sewa (validasi tunggakan)</td><td class="py-2.5 px-4 text-[#181E4B] font-medium">Pengelola</td></tr>

                            <!-- Operations -->
                            <tr data-cat="ops"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#ECFDF5] text-[#065F46] font-semibold text-[11px]">GET</span></td><td class="py-2.5 px-4"><code>/complaints</code></td><td class="py-2.5 px-4 text-[#475569]">Daftar laporan kendala kamar</td><td class="py-2.5 px-4 text-[#64748B]">Semua</td></tr>
                            <tr data-cat="ops"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#EEF2FF] text-[#3730A3] font-semibold text-[11px]">POST</span></td><td class="py-2.5 px-4"><code>/complaints</code></td><td class="py-2.5 px-4 text-[#475569]">Kirim laporan kerusakan fasilitas kamar</td><td class="py-2.5 px-4 text-[#065F46] font-medium">Penghuni</td></tr>
                            <tr data-cat="ops"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#FFFBEB] text-[#92400E] font-semibold text-[11px]">PATCH</span></td><td class="py-2.5 px-4"><code>/complaints/{id}/schedule</code> &amp; <code>/resolve</code></td><td class="py-2.5 px-4 text-[#475569]">Jadwalkan teknisi, kerjakan, &amp; selesaikan tiket</td><td class="py-2.5 px-4 text-[#181E4B] font-medium">Pengelola</td></tr>
                            <tr data-cat="ops"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#ECFDF5] text-[#065F46] font-semibold text-[11px]">GET</span></td><td class="py-2.5 px-4"><code>/packages</code> &amp; <code>/packages/{id}/pickup</code></td><td class="py-2.5 px-4 text-[#475569]">Catat paket kurir tiba &amp; konfirmasi diambil</td><td class="py-2.5 px-4 text-[#64748B]">Semua / Pengelola</td></tr>
                            <tr data-cat="ops"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#ECFDF5] text-[#065F46] font-semibold text-[11px]">GET</span></td><td class="py-2.5 px-4"><code>/cctv-requests</code></td><td class="py-2.5 px-4 text-[#475569]">Pengajuan &amp; pemrosesan cek rekaman CCTV</td><td class="py-2.5 px-4 text-[#64748B]">Semua</td></tr>
                            <tr data-cat="ops"><td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-[#ECFDF5] text-[#065F46] font-semibold text-[11px]">GET</span></td><td class="py-2.5 px-4"><code>/announcements</code> &amp; <code>/notifications</code></td><td class="py-2.5 px-4 text-[#475569]">Siaran pengumuman kost &amp; kotak masuk notifikasi</td><td class="py-2.5 px-4 text-[#64748B]">Semua</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>

        </main>
    </div>

    <footer class="border-t border-[#E2E8F0] bg-white py-6 text-center text-[12px] text-[#64748B]">
        Kostkus Documentation — Sistem Informasi Manajemen Kost Web, Android &amp; iOS PWA
    </footer>

<script>
function filterApi(cat) {
    document.querySelectorAll('.api-filter').forEach(btn => {
        const active = btn.dataset.filter === cat;
        btn.className = active
            ? 'api-filter px-2.5 py-1 rounded-lg text-[11.5px] font-semibold bg-[#181E4B] text-white cursor-pointer'
            : 'api-filter px-2.5 py-1 rounded-lg text-[11.5px] font-medium bg-[#F1F5F9] text-[#475569] cursor-pointer';
    });
    document.querySelectorAll('#apiTableBody tr').forEach(row => {
        row.classList.toggle('hidden', cat !== 'all' && row.dataset.cat !== cat);
    });
}
</script>
</body>
</html>
