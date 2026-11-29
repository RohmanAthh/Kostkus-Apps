<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengelola — Kostkus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif; background: #FAFAFA; color: #0F172A; -webkit-font-smoothing: antialiased; }
        .tnum { font-variant-numeric: tabular-nums; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="min-h-screen text-[13px]">
    <!-- Top SaaS Navbar (Responsive for Desktop & iPhone Frame) -->
    <header class="bg-white border-b border-[#E2E8F0] sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 md:px-6 py-2.5 md:py-0 md:h-14 flex flex-col md:flex-row md:items-center md:justify-between gap-2 md:gap-4">
            <div class="flex items-center justify-between md:justify-start gap-4">
                <div class="flex items-center gap-2 shrink-0">
                    <div class="w-7 h-7 rounded-lg bg-[#0F172A] text-white flex items-center justify-center font-bold text-xs">K</div>
                    <span id="kostTitle" class="font-semibold text-[14px] tracking-tight">Kostkus</span>
                </div>
                <div class="flex md:hidden items-center gap-2 shrink-0">
                    <span class="text-[11px] text-[#64748B] truncate max-w-[110px]">{{ $user->name }}</span>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="px-2.5 py-1 rounded-lg border border-[#E2E8F0] hover:bg-[#F8FAFC] text-[11px] font-medium text-[#475569] cursor-pointer">Keluar</button>
                    </form>
                </div>
            </div>

            <nav class="flex items-center gap-1 overflow-x-auto no-scrollbar pb-0.5 md:pb-0 md:flex-1" id="navTabs">
                <button data-tab="ringkasan" class="tab-btn px-3 py-1.5 rounded-lg text-[12px] md:text-[13px] font-medium bg-[#F1F5F9] text-[#0F172A] shrink-0">Ringkasan</button>
                <button data-tab="kamar" class="tab-btn px-3 py-1.5 rounded-lg text-[12px] md:text-[13px] font-medium text-[#64748B] hover:text-[#0F172A] shrink-0">Kamar</button>
                <button data-tab="penghuni" class="tab-btn px-3 py-1.5 rounded-lg text-[12px] md:text-[13px] font-medium text-[#64748B] hover:text-[#0F172A] shrink-0">Penghuni</button>
                <button data-tab="keuangan" class="tab-btn px-3 py-1.5 rounded-lg text-[12px] md:text-[13px] font-medium text-[#64748B] hover:text-[#0F172A] shrink-0">Kas &amp; Laporan</button>
                <button data-tab="operasional" class="tab-btn px-3 py-1.5 rounded-lg text-[12px] md:text-[13px] font-medium text-[#64748B] hover:text-[#0F172A] shrink-0">Operasional</button>
                <button data-tab="pengaturan" class="tab-btn px-3 py-1.5 rounded-lg text-[12px] md:text-[13px] font-medium text-[#64748B] hover:text-[#0F172A] shrink-0">Pengaturan</button>
            </nav>

            <div class="hidden md:flex items-center gap-3 shrink-0">
                <span class="text-[12px] text-[#64748B]">{{ $user->name }}</span>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-[#E2E8F0] hover:bg-[#F8FAFC] text-[12px] font-medium text-[#475569] cursor-pointer">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <!-- Spacious SaaS Content -->
    <main class="max-w-6xl mx-auto px-6 py-8">
        <div id="toast" class="hidden fixed bottom-5 right-5 z-50 bg-[#0F172A] text-white px-4 py-2.5 rounded-lg shadow-lg text-[12px] font-medium"></div>
        <div id="appContent">Memuat data...</div>
    </main>

    <!-- Clean Right Drawer / Modal -->
    <div id="modalBackdrop" class="hidden fixed inset-0 z-40 bg-slate-900/30 backdrop-blur-[1px] flex justify-end">
        <div class="bg-white w-full max-w-md h-full border-l border-[#E2E8F0] shadow-2xl flex flex-col">
            <div class="px-6 py-4 border-b border-[#E2E8F0] flex items-center justify-between">
                <h3 id="modalTitle" class="text-[15px] font-semibold"></h3>
                <button onclick="closeModal()" class="text-[12px] font-medium text-[#64748B] hover:text-[#0F172A] px-2 py-1">Tutup</button>
            </div>
            <div id="modalBody" class="p-6 overflow-y-auto flex-1 space-y-4"></div>
        </div>
    </div>

<script>
const API_BASE = '/api/v1';
const TOKEN = @json($apiToken);
let currentTab = 'ringkasan';
let state = {};

const rp = (n) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(n || 0);
const badge = (s, overdue = false) => {
    const k = overdue ? 'terlambat' : (s || '').toLowerCase();
    const cls = ['lunas','tersedia','selesai','disetujui','sudah_diambil','baik','aktif'].includes(k)
        ? 'bg-[#ECFDF5] text-[#065F46]'
        : ['ditolak','terlambat','rusak','perbaikan','dibatalkan'].includes(k)
        ? 'bg-[#FEF2F2] text-[#991B1B]'
        : 'bg-[#FFFBEB] text-[#92400E]';
    return `<span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-medium ${cls}">${k.replaceAll('_',' ')}</span>`;
};
const inp = "w-full rounded-lg border border-[#CBD5E1] bg-white px-3.5 py-2 text-[13px] focus:outline-none focus:border-[#0F172A]";
const btnPrimary = "rounded-lg bg-[#0F172A] hover:bg-[#1E293B] text-white px-4 py-2 text-[12px] font-medium cursor-pointer";
const btnOutline = "rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-[#0F172A] px-3.5 py-2 text-[12px] font-medium cursor-pointer";

const pager = (meta, fnCall) => {
    if (!meta || meta.last_page <= 1) return '';
    return `<div class="px-5 py-3 border-t border-[#E2E8F0] bg-[#F8FAFC] flex items-center justify-between text-[12px] text-[#64748B]">
        <span>Halaman ${meta.current_page} dari ${meta.last_page} (${meta.total} data)</span>
        <div class="flex gap-2">
            <button ${meta.current_page<=1?'disabled':''} onclick="${fnCall}(${meta.current_page-1})" class="px-3 py-1 rounded border border-[#E2E8F0] bg-white disabled:opacity-40">Sebelumnya</button>
            <button ${meta.current_page>=meta.last_page?'disabled':''} onclick="${fnCall}(${meta.current_page+1})" class="px-3 py-1 rounded border border-[#E2E8F0] bg-white disabled:opacity-40">Berikutnya</button>
        </div>
    </div>`;
};

function toast(msg) {
    const el = document.getElementById('toast');
    el.textContent = msg;
    el.classList.remove('hidden');
    setTimeout(() => el.classList.add('hidden'), 2500);
}
function openModal(title, html) {
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('modalBody').innerHTML = html;
    document.getElementById('modalBackdrop').classList.remove('hidden');
}
function closeModal() { document.getElementById('modalBackdrop').classList.add('hidden'); }

async function api(path, opts = {}) {
    const res = await fetch(API_BASE + path, {
        ...opts,
        headers: {
            'Accept': 'application/json',
            'Authorization': 'Bearer ' + TOKEN,
            ...(opts.body && !(opts.body instanceof FormData) ? { 'Content-Type': 'application/json' } : {}),
            ...(opts.headers || {}),
        },
    });
    if (res.status === 401) { window.location.href = '/login'; return null; }
    const json = await res.json().catch(() => ({}));
    if (!res.ok) throw new Error(json.message || Object.values(json.errors || {}).flat()[0] || 'Permintaan gagal');
    return json;
}

document.querySelectorAll('.tab-btn').forEach(btn => btn.addEventListener('click', () => switchTab(btn.dataset.tab)));

function switchTab(tab) {
    currentTab = tab;
    document.querySelectorAll('.tab-btn').forEach(b => {
        const active = b.dataset.tab === tab;
        b.className = `tab-btn px-3 py-1.5 rounded-lg text-[13px] font-medium shrink-0 ${active ? 'bg-[#F1F5F9] text-[#0F172A]' : 'text-[#64748B] hover:text-[#0F172A]'}`;
    });
    loadTab();
}

async function loadTab() {
    const root = document.getElementById('appContent');
    root.innerHTML = '<div class="text-[#64748B] py-8">Memuat data...</div>';
    try {
        if (currentTab === 'ringkasan') await renderDashboard(root);
        else if (currentTab === 'kamar') await renderRooms(root);
        else if (currentTab === 'penghuni') await renderResidents(root);
        else if (currentTab === 'keuangan') await renderFinance(root);
        else if (currentTab === 'operasional') await renderOps(root);
        else if (currentTab === 'pengaturan') await renderSettings(root);
    } catch (e) {
        root.innerHTML = `<div class="bg-[#FEF2F2] border border-[#FECACA] text-[#991B1B] p-4 rounded-xl">${e.message}</div>`;
    }
}

async function renderDashboard(root) {
    const res = await api('/dashboard');
    const d = res.data;
    if (d.kost_name) document.getElementById('kostTitle').textContent = d.kost_name;
    const sum = d.payment_summary || {};
    const rooms = d.room_list || [];
    root.innerHTML = `
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-[22px] font-semibold tracking-tight">Ringkasan Operasional</h1>
                <p class="text-[#64748B] mt-0.5">Pantau okupansi kamar, penerimaan, dan antrean harian.</p>
            </div>
            <button onclick="openAnnModal()" class="${btnPrimary}">+ Kirim Pengumuman</button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-xl border border-[#E2E8F0] p-5">
                <div class="text-[12px] text-[#64748B]">Penerimaan Bulan Ini</div>
                <div class="text-2xl font-semibold mt-1.5 tnum">${rp(sum.total_paid)}</div>
                <div class="text-[11px] text-[#64748B] mt-1">Target ${rp(sum.total_billed)}</div>
            </div>
            <div class="bg-white rounded-xl border border-[#E2E8F0] p-5">
                <div class="text-[12px] text-[#64748B]">Okupansi Kamar</div>
                <div class="text-2xl font-semibold mt-1.5 tnum">${d.rooms.terisi} / ${d.rooms.total}</div>
                <div class="text-[11px] text-[#64748B] mt-1">${d.rooms.tersedia} kamar kosong</div>
            </div>
            <div class="bg-white rounded-xl border border-[#E2E8F0] p-5">
                <div class="text-[12px] text-[#64748B]">Perlu Verifikasi</div>
                <div class="text-2xl font-semibold mt-1.5 tnum">${d.finance.pending_verification_count}</div>
                <div class="text-[11px] text-[#991B1B] mt-1">${d.finance.overdue_count} lewat jatuh tempo</div>
            </div>
            <div class="bg-white rounded-xl border border-[#E2E8F0] p-5">
                <div class="text-[12px] text-[#64748B]">Antrean Layanan</div>
                <div class="text-2xl font-semibold mt-1.5 tnum">${d.queues.active_complaints_count + d.queues.uncollected_packages_count + d.queues.pending_cctv_requests_count}</div>
                <div class="text-[11px] text-[#64748B] mt-1">${d.queues.active_complaints_count} kendala • ${d.queues.uncollected_packages_count} paket</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white rounded-xl border border-[#E2E8F0] p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-semibold text-[15px]">Matriks Kamar</h2>
                    <button onclick="switchTab('kamar')" class="text-[12px] font-medium text-[#64748B] hover:text-[#0F172A]">Kelola Kamar →</button>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                    ${rooms.map(r => `
                        <div class="p-3 rounded-lg border ${r.status==='tersedia'?'border-dashed border-[#CBD5E1] bg-[#F8FAFC]':'border-[#E2E8F0] bg-white'}">
                            <div class="flex items-center justify-between"><strong class="text-[13px]">${r.room_number}</strong>${badge(r.status)}</div>
                            <div class="text-[12px] text-[#64748B] mt-1 truncate">${r.status==='tersedia'?'Tersedia':(r.active_lease?.resident?.name||r.status)}</div>
                        </div>
                    `).join('')}
                </div>
            </div>

            <div class="bg-white rounded-xl border border-[#E2E8F0] p-6">
                <h2 class="font-semibold text-[15px] mb-4">Pengumuman Kost</h2>
                <div class="space-y-3">
                    ${(d.announcements||[]).map(a => `
                        <div class="p-3.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] flex justify-between gap-3">
                            <div><div class="font-medium text-[13px]">${a.title}</div><div class="text-[12px] text-[#64748B] mt-0.5">${a.body}</div></div>
                            <button onclick="deleteAnn(${a.id})" class="text-[11px] text-[#B91C1C] font-medium shrink-0">Hapus</button>
                        </div>
                    `).join('') || '<p class="text-[#64748B]">Belum ada pengumuman.</p>'}
                </div>
            </div>
        </div>
    `;
}

function openAnnModal() {
    openModal('Kirim Pengumuman Kost', `
        <form onsubmit="submitAnn(event)" class="space-y-4">
            <div><label class="block text-[12px] font-medium text-[#334155] mb-1">Judul</label><input id="annTitle" required class="${inp}"></div>
            <div><label class="block text-[12px] font-medium text-[#334155] mb-1">Isi Pengumuman</label><textarea id="annBody" required rows="4" class="${inp}"></textarea></div>
            <button type="submit" class="${btnPrimary} w-full">Kirim ke Semua Penghuni</button>
        </form>
    `);
}
async function submitAnn(e) {
    e.preventDefault();
    await api('/announcements', { method: 'POST', body: JSON.stringify({ title: annTitle.value, body: annBody.value }) });
    closeModal(); toast('Pengumuman dikirim'); loadTab();
}
async function deleteAnn(id) {
    await api(`/announcements/${id}`, { method: 'DELETE' });
    toast('Pengumuman dihapus'); loadTab();
}

async function renderRooms(root, q = '', page = 1) {
    const res = await api(`/rooms?per_page=10&page=${page}` + (q ? '&search=' + encodeURIComponent(q) : ''));
    state.rooms = res.data;
    state.roomQuery = q;
    root.innerHTML = `
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div><h1 class="text-[22px] font-semibold tracking-tight">Manajemen Kamar</h1><p class="text-[#64748B]">${state.rooms.length} unit terdaftar</p></div>
            <div class="flex gap-2">
                <input value="${q}" placeholder="Cari kamar..." onkeydown="if(event.key==='Enter')renderRooms(document.getElementById('appContent'),this.value)" class="rounded-lg border border-[#CBD5E1] bg-white px-3.5 py-2 text-[13px] w-52">
                <button onclick="openRoomModal()" class="${btnPrimary}">+ Tambah Kamar</button>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-[#E2E8F0] overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] uppercase tracking-wider text-[#64748B]">
                    <tr><th class="px-5 py-3">Kamar</th><th class="px-5 py-3">Tipe &amp; Lantai</th><th class="px-5 py-3">Harga / Bln</th><th class="px-5 py-3">Penghuni</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-[#F1F5F9]">
                    ${state.rooms.map(r => `
                        <tr class="hover:bg-[#F8FAFC]">
                            <td class="px-5 py-3.5 font-semibold">${r.room_number}</td>
                            <td class="px-5 py-3.5 text-[#475569]">Lt. ${r.floor} • ${r.type}</td>
                            <td class="px-5 py-3.5 tnum">${rp(r.monthly_price)}</td>
                            <td class="px-5 py-3.5">${r.active_lease?.resident?.name || '-'}</td>
                            <td class="px-5 py-3.5">${badge(r.status)}</td>
                            <td class="px-5 py-3.5 text-right">${r.status !== 'terisi' ? `<button onclick="deleteRoom(${r.id})" class="text-[12px] text-[#B91C1C] font-medium">Hapus</button>` : '<span class="text-[#94A3B8]">—</span>'}</td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
            ${pager(res.meta, 'goResidentsPage')}
        </div>
    `;
}
function goResidentsPage(p) { renderResidents(document.getElementById('appContent'), state.resActive ?? true, p); }
function openRoomModal() {
    openModal('Tambah Unit Kamar', `
        <form onsubmit="submitRoom(event)" class="space-y-4">
            <div><label class="block text-[12px] font-medium mb-1">Nomor Kamar</label><input id="rmNo" required placeholder="A-105" class="${inp}"></div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="block text-[12px] font-medium mb-1">Lantai</label><input id="rmFloor" type="number" value="1" required class="${inp}"></div>
                <div><label class="block text-[12px] font-medium mb-1">Tipe</label><input id="rmType" value="AC" required class="${inp}"></div>
            </div>
            <div><label class="block text-[12px] font-medium mb-1">Harga Sewa (Rp)</label><input id="rmPrice" type="number" value="1500000" required class="${inp}"></div>
            <div><label class="block text-[12px] font-medium mb-1">Fasilitas</label><input id="rmFac" value="AC, Kasur, Lemari, KM Dalam" class="${inp}"></div>
            <button type="submit" class="${btnPrimary} w-full">Simpan Kamar</button>
        </form>
    `);
}
async function submitRoom(e) {
    e.preventDefault();
    await api('/rooms', { method: 'POST', body: JSON.stringify({ room_number: rmNo.value, floor: +rmFloor.value, type: rmType.value, monthly_price: +rmPrice.value, facilities: rmFac.value }) });
    closeModal(); toast('Kamar ditambahkan'); loadTab();
}
async function deleteRoom(id) {
    if (!confirm('Hapus kamar ini?')) return;
    await api(`/rooms/${id}`, { method: 'DELETE' });
    toast('Kamar dihapus'); loadTab();
}

async function renderResidents(root, active = true, page = 1) {
    const [res, rooms] = await Promise.all([api(`/residents?is_active=${active ? 1 : 0}&per_page=10&page=${page}`), api('/rooms?status=tersedia&per_page=50')]);
    state.residents = res.data;
    state.resActive = active;
    state.availableRooms = rooms.data;
    root.innerHTML = `
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div><h1 class="text-[22px] font-semibold tracking-tight">Penghuni &amp; Kontrak</h1><p class="text-[#64748B]">Kelola akun penghuni, sandi, dan checkout.</p></div>
            <div class="flex gap-2">
                <button onclick="renderResidents(document.getElementById('appContent'), true)" class="${active?btnPrimary:btnOutline}">Aktif</button>
                <button onclick="renderResidents(document.getElementById('appContent'), false)" class="${!active?btnPrimary:btnOutline}">Riwayat Checkout</button>
                <button onclick="openOnboardModal()" class="${btnPrimary}">+ Penghuni Baru</button>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-[#E2E8F0] overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] uppercase tracking-wider text-[#64748B]">
                    <tr><th class="px-5 py-3">Nama</th><th class="px-5 py-3">WhatsApp</th><th class="px-5 py-3">Kamar</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-[#F1F5F9]">
                    ${state.residents.map(u => `
                        <tr class="hover:bg-[#F8FAFC]">
                            <td class="px-5 py-3.5 font-semibold">${u.name}</td>
                            <td class="px-5 py-3.5 text-[#475569]">${u.phone}</td>
                            <td class="px-5 py-3.5">${u.active_lease?.room?.room_number || '-'}</td>
                            <td class="px-5 py-3.5">${badge(u.is_active ? 'aktif' : 'selesai')}</td>
                            <td class="px-5 py-3.5 text-right space-x-3">
                                <button onclick="resetResPass(${u.id})" class="text-[12px] font-medium text-[#0F172A] hover:underline">Reset Sandi</button>
                                ${u.active_lease ? `<button onclick="openCheckoutModal(${u.active_lease.id}, ${u.active_lease.deposit_amount})" class="text-[12px] font-medium text-[#B91C1C] hover:underline">Checkout</button>` : ''}
                            </td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
            ${pager(res.meta, 'goResidentsPage')}
        </div>
    `;
}
function goResidentsPage(p) { renderResidents(document.getElementById('appContent'), state.resActive ?? true, p); }
function openOnboardModal() {
    const opts = (state.availableRooms || []).map(r => `<option value="${r.id}">${r.room_number} (${rp(r.monthly_price)})</option>`).join('');
    openModal('Registrasi Penghuni Baru', opts ? `
        <form onsubmit="submitOnboard(event)" class="space-y-4">
            <div><label class="block text-[12px] font-medium mb-1">Pilih Kamar</label><select id="obRoom" class="${inp}">${opts}</select></div>
            <div><label class="block text-[12px] font-medium mb-1">Nama Lengkap</label><input id="obName" required class="${inp}"></div>
            <div><label class="block text-[12px] font-medium mb-1">Nomor WhatsApp</label><input id="obPhone" required placeholder="08..." class="${inp}"></div>
            <div><label class="block text-[12px] font-medium mb-1">Tanggal Mulai Sewa</label><input id="obDate" type="date" value="${new Date().toISOString().slice(0,10)}" required class="${inp}"></div>
            <button type="submit" class="${btnPrimary} w-full">Aktifkan Kontrak</button>
        </form>
    ` : '<p class="text-[#64748B]">Tidak ada kamar berstatus Tersedia.</p>');
}
async function submitOnboard(e) {
    e.preventDefault();
    const res = await api('/residents', { method: 'POST', body: JSON.stringify({ room_id: +obRoom.value, name: obName.value, phone: obPhone.value, start_date: obDate.value }) });
    closeModal(); alert(`Akun aktif!\nNomor: ${res.data.resident.phone}\nSandi Awal: ${res.data.initial_password}`); loadTab();
}
async function resetResPass(id) {
    const res = await api(`/residents/${id}/reset-password`, { method: 'POST', body: JSON.stringify({ must_change_password: true }) });
    alert(`Sandi sementara baru: ${res.data.temporary_password}`);
}
function openCheckoutModal(leaseId, dep) {
    openModal('Checkout Penghuni', `
        <form onsubmit="submitCheckout(event, ${leaseId})" class="space-y-4">
            <div><label class="block text-[12px] font-medium mb-1">Deposit Dikembalikan (Rp)</label><input id="coDep" type="number" value="${dep || 0}" required class="${inp}"></div>
            <label class="flex items-center gap-2 text-[13px]"><input id="coForce" type="checkbox"> Checkout paksa (abaikan tunggakan)</label>
            <button type="submit" class="w-full rounded-lg bg-[#B91C1C] text-white py-2.5 text-[12px] font-medium cursor-pointer">Konfirmasi Checkout</button>
        </form>
    `);
}
async function submitCheckout(e, leaseId) {
    e.preventDefault();
    await api(`/leases/${leaseId}/checkout`, { method: 'POST', body: JSON.stringify({ end_date: new Date().toISOString().slice(0,10), deposit_returned_amount: +coDep.value, force: coForce.checked }) });
    closeModal(); toast('Checkout berhasil'); loadTab();
}

async function renderFinance(root, page = 1) {
    const now = new Date();
    const m = now.getMonth() + 1, y = now.getFullYear();
    const [pays, rep] = await Promise.all([api(`/payments?per_page=10&page=${page}`), api(`/reports/financial?month=${m}&year=${y}`)]);
    const r = rep.data;
    root.innerHTML = `
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div><h1 class="text-[22px] font-semibold tracking-tight">Kas &amp; Laporan</h1><p class="text-[#64748B]">Verifikasi pembayaran, pengeluaran, dan ekspor CSV.</p></div>
            <div class="flex gap-2">
                <button onclick="openExpenseModal()" class="${btnOutline}">+ Catat Pengeluaran</button>
                <a href="/api/v1/reports/financial/export?month=${m}&year=${y}" target="_blank" class="${btnPrimary}">Unduh CSV</a>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-xl border border-[#E2E8F0] p-5"><div class="text-[12px] text-[#64748B]">Laba Bersih</div><div class="text-2xl font-semibold mt-1 tnum">${rp(r.net_income)}</div></div>
            <div class="bg-white rounded-xl border border-[#E2E8F0] p-5"><div class="text-[12px] text-[#64748B]">Pemasukan Lunas</div><div class="text-2xl font-semibold mt-1 tnum text-[#065F46]">${rp(r.total_income)}</div></div>
            <div class="bg-white rounded-xl border border-[#E2E8F0] p-5"><div class="text-[12px] text-[#64748B]">Pengeluaran</div><div class="text-2xl font-semibold mt-1 tnum text-[#B91C1C]">${rp(r.total_expenses)}</div></div>
        </div>
        <div class="bg-white rounded-xl border border-[#E2E8F0] overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] uppercase tracking-wider text-[#64748B]">
                    <tr><th class="px-5 py-3">Penghuni</th><th class="px-5 py-3">Periode</th><th class="px-5 py-3">Total</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-[#F1F5F9]">
                    ${pays.data.map(p => `
                        <tr class="hover:bg-[#F8FAFC]">
                            <td class="px-5 py-3.5 font-semibold">${p.resident?.name || '-'} <span class="text-[#64748B] font-normal">(${p.room?.room_number || '-'})</span></td>
                            <td class="px-5 py-3.5">${p.billing_month}/${p.billing_year}</td>
                            <td class="px-5 py-3.5 tnum font-medium">${rp(p.total)}</td>
                            <td class="px-5 py-3.5">${badge(p.status, p.is_overdue)}</td>
                            <td class="px-5 py-3.5 text-right space-x-3">
                                ${p.status === 'menunggu_verifikasi' ? `<button onclick="verifyPay(${p.id},'approve')" class="text-[12px] font-medium text-[#065F46] hover:underline">Setujui</button><button onclick="verifyPay(${p.id},'reject')" class="text-[12px] font-medium text-[#B91C1C] hover:underline">Tolak</button>` : ''}
                                ${p.status !== 'lunas' ? `<button onclick="cashPay(${p.id})" class="text-[12px] font-medium text-[#0F172A] hover:underline">Catat Tunai</button>` : '<span class="text-[#94A3B8]">—</span>'}
                            </td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
            ${pager(res.meta, 'goResidentsPage')}
        </div>
    `;
}
function goResidentsPage(p) { renderResidents(document.getElementById('appContent'), state.resActive ?? true, p); }
async function verifyPay(id, action) {
    const rejection_reason = action === 'reject' ? prompt('Alasan penolakan:') : null;
    if (action === 'reject' && !rejection_reason) return;
    await api(`/payments/${id}/verify`, { method: 'POST', body: JSON.stringify({ action, rejection_reason }) });
    toast('Status pembayaran diperbarui'); loadTab();
}
async function cashPay(id) {
    if (!confirm('Catat tagihan ini lunas tunai?')) return;
    await api(`/payments/${id}/cash`, { method: 'POST', body: '{}' });
    toast('Pembayaran tunai dicatat'); loadTab();
}
function openExpenseModal() {
    openModal('Catat Pengeluaran', `
        <form onsubmit="submitExpense(event)" class="space-y-4">
            <div><label class="block text-[12px] font-medium mb-1">Kategori</label><select id="exCat" class="${inp}"><option value="listrik">Listrik</option><option value="air">Air</option><option value="perbaikan">Perbaikan</option><option value="gaji">Gaji</option><option value="lainnya">Lainnya</option></select></div>
            <div><label class="block text-[12px] font-medium mb-1">Nominal (Rp)</label><input id="exAmt" type="number" required class="${inp}"></div>
            <div><label class="block text-[12px] font-medium mb-1">Tanggal</label><input id="exDate" type="date" value="${new Date().toISOString().slice(0,10)}" required class="${inp}"></div>
            <div><label class="block text-[12px] font-medium mb-1">Keterangan</label><input id="exDesc" required class="${inp}"></div>
            <button type="submit" class="${btnPrimary} w-full">Simpan Pengeluaran</button>
        </form>
    `);
}
async function submitExpense(e) {
    e.preventDefault();
    await api('/expenses', { method: 'POST', body: JSON.stringify({ category: exCat.value, amount: +exAmt.value, spent_at: exDate.value, description: exDesc.value }) });
    closeModal(); toast('Pengeluaran dicatat'); loadTab();
}

async function renderOps(root) {
    const [c, p, cctv] = await Promise.all([api('/complaints'), api('/packages'), api('/cctv-requests')]);
    root.innerHTML = `
        <div class="mb-6"><h1 class="text-[22px] font-semibold tracking-tight">Operasional Harian</h1><p class="text-[#64748B]">Kendala kamar, paket masuk, dan permintaan CCTV.</p></div>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 space-y-3">
                <h2 class="font-semibold text-[14px]">Kendala Kamar (${c.data.length})</h2>
                ${c.data.map(x => `<div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]"><div class="flex justify-between gap-2"><strong class="text-[13px]">${x.title}</strong>${badge(x.status)}</div><div class="text-[12px] text-[#64748B] mt-1">Kamar ${x.room?.room_number || '-'}</div></div>`).join('') || '<p class="text-[#64748B]">Kosong</p>'}
            </div>
            <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 space-y-3">
                <h2 class="font-semibold text-[14px]">Paket Masuk (${p.data.length})</h2>
                ${p.data.map(x => `<div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]"><div class="flex justify-between gap-2"><strong class="text-[13px]">${x.courier_name}</strong>${badge(x.status)}</div><div class="text-[12px] text-[#64748B] mt-1">${x.resident?.name || '-'} (${x.room?.room_number || '-'})</div></div>`).join('') || '<p class="text-[#64748B]">Kosong</p>'}
            </div>
            <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 space-y-3">
                <h2 class="font-semibold text-[14px]">Permintaan CCTV (${cctv.data.length})</h2>
                ${cctv.data.map(x => `<div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]"><div class="flex justify-between gap-2"><strong class="text-[13px]">${x.camera_area}</strong>${badge(x.status)}</div><div class="text-[12px] text-[#64748B] mt-1">${x.incident_date || '-'} • ${x.resident?.name || '-'}</div></div>`).join('') || '<p class="text-[#64748B]">Kosong</p>'}
            </div>
        </div>
    `;
}

async function renderSettings(root) {
    const res = await api('/settings');
    const s = res.data;
    const b = (s.bank_accounts && s.bank_accounts[0]) || { bank: '', number: '', holder: '' };
    root.innerHTML = `
        <div class="mb-6"><h1 class="text-[22px] font-semibold tracking-tight">Pengaturan Kost</h1><p class="text-[#64748B]">Identitas kost dan rekening pembayaran.</p></div>
        <form onsubmit="submitSettings(event)" class="bg-white rounded-xl border border-[#E2E8F0] p-6 max-w-xl space-y-4">
            <div><label class="block text-[12px] font-medium mb-1">Nama Kost</label><input id="stName" value="${s.kost_name || ''}" class="${inp}"></div>
            <div><label class="block text-[12px] font-medium mb-1">Alamat Kost</label><input id="stAddr" value="${s.kost_address || ''}" class="${inp}"></div>
            <div class="grid grid-cols-3 gap-3">
                <div><label class="block text-[12px] font-medium mb-1">Bank</label><input id="stBank" value="${b.bank || ''}" class="${inp}"></div>
                <div class="col-span-2"><label class="block text-[12px] font-medium mb-1">No. Rekening</label><input id="stAcc" value="${b.number || ''}" class="${inp}"></div>
            </div>
            <div><label class="block text-[12px] font-medium mb-1">Atas Nama</label><input id="stHolder" value="${b.holder || ''}" class="${inp}"></div>
            <button type="submit" class="${btnPrimary}">Simpan Perubahan</button>
        </form>
    `;
}
async function submitSettings(e) {
    e.preventDefault();
    await api('/settings', { method: 'PATCH', body: JSON.stringify({ kost_name: stName.value, kost_address: stAddr.value, bank_accounts: [{ bank: stBank.value, number: stAcc.value, holder: stHolder.value }] }) });
    toast('Pengaturan disimpan'); loadTab();
}

loadTab();
</script>
</body>
</html>
