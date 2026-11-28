<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="theme-color" content="#111524">
    <link rel="manifest" href="/manifest.webmanifest">
    <title>Kostkus — Penghuni</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif; background: #F8F9FB; color: #111524; -webkit-font-smoothing: antialiased; }
        .tnum { font-variant-numeric: tabular-nums; }
    </style>
</head>
<body class="min-h-screen text-[13px] pb-24 md:pb-8">
    <!-- Mobile 1:1 App Header (<768px) -->
    <header class="md:hidden sticky top-0 z-30 bg-[#F8F9FB]/95 backdrop-blur px-5 pt-3 pb-2 flex items-center justify-between gap-3">
        <div class="min-w-0">
            <div id="mobSub" class="text-[12px] font-medium text-[#555B6E] truncate">Penghuni</div>
            <h1 id="mobTitle" class="text-[20px] font-semibold tracking-tight text-[#111524] truncate">{{ $user->name }}</h1>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button onclick="openNotifications()" class="relative w-10 h-10 rounded-full bg-white border border-[#E7E9EF] shadow-2xs flex items-center justify-center text-[#111524]" aria-label="Pemberitahuan">
                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/></svg>
                <span id="notifBadgeMob" class="hidden absolute -top-1 -right-1 px-1.5 py-0.5 rounded-full bg-[#111524] text-white text-[10px] font-semibold">0</span>
            </button>
            <button onclick="openProfile()" class="w-10 h-10 rounded-full bg-white border border-[#E7E9EF] shadow-2xs flex items-center justify-center text-[#111524]" aria-label="Profil">
                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
            </button>
        </div>
    </header>

    <!-- Desktop SaaS Header (>=768px) -->
    <header class="hidden md:block bg-white border-b border-[#E2E8F0] sticky top-0 z-30">
        <div class="max-w-4xl mx-auto px-5 h-14 flex items-center justify-between gap-3">
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-[#111524] text-white flex items-center justify-center font-bold text-xs">K</div>
                    <span id="deskSub" class="text-[12px] font-medium text-[#64748B]">Penghuni</span>
                </div>
                <nav class="flex items-center gap-1">
                    <button data-tab="beranda" class="nav-btn px-3 py-1.5 rounded-lg text-[13px] font-medium bg-[#F1F5F9] text-[#111524]">Beranda</button>
                    <button data-tab="tagihan" class="nav-btn px-3 py-1.5 rounded-lg text-[13px] font-medium text-[#64748B] hover:text-[#111524]">Tagihan</button>
                    <button data-tab="kendala" class="nav-btn px-3 py-1.5 rounded-lg text-[13px] font-medium text-[#64748B] hover:text-[#111524]">Kendala</button>
                    <button data-tab="layanan" class="nav-btn px-3 py-1.5 rounded-lg text-[13px] font-medium text-[#64748B] hover:text-[#111524]">Layanan</button>
                </nav>
            </div>
            <div class="flex items-center gap-2">
                <button onclick="openNotifications()" class="px-2.5 py-1.5 rounded-lg border border-[#E2E8F0] hover:bg-[#F8FAFC] text-[12px] font-medium">
                    Notifikasi <span id="notifBadgeDesk" class="hidden ml-1 px-1.5 rounded bg-[#111524] text-white text-[10px]">0</span>
                </button>
                <button onclick="openProfile()" class="px-2.5 py-1.5 rounded-lg border border-[#E2E8F0] hover:bg-[#F8FAFC] text-[12px] font-medium">Profil</button>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-5 pt-2 md:py-7">
        <div id="toast" class="hidden fixed top-16 left-1/2 -translate-x-1/2 z-50 bg-[#111524] text-white px-4 py-2 rounded-full shadow-lg text-[12px] font-medium"></div>
        <div id="appContent">Memuat data...</div>
    </main>

    <!-- Mobile 1:1 Floating Pill Bottom Dock (KostkusBottomBar) -->
    <nav class="md:hidden fixed bottom-3 inset-x-0 z-30 px-4 pointer-events-none">
        <div class="bg-white border border-[#E7E9EF] rounded-full shadow-[0_8px_24px_rgba(17,21,36,0.10)] p-1 grid grid-cols-4 gap-1 pointer-events-auto">
            <button data-tab="beranda" class="mob-nav py-2.5 rounded-full text-[12px] font-semibold bg-[#111524] text-white">Beranda</button>
            <button data-tab="tagihan" class="mob-nav py-2.5 rounded-full text-[12px] font-medium text-[#555B6E]">Tagihan</button>
            <button data-tab="kendala" class="mob-nav py-2.5 rounded-full text-[12px] font-medium text-[#555B6E]">Kendala</button>
            <button data-tab="layanan" class="mob-nav py-2.5 rounded-full text-[12px] font-medium text-[#555B6E]">Layanan</button>
        </div>
    </nav>

    <!-- Bottom Sheet (Mobile) / Right Drawer (Desktop) -->
    <div id="modalBackdrop" class="hidden fixed inset-0 z-40 bg-slate-900/35 backdrop-blur-[1px] flex items-end md:items-stretch md:justify-end">
        <div class="bg-white w-full md:max-w-md rounded-t-[26px] md:rounded-none md:h-full md:border-l border-[#E7E9EF] shadow-2xl flex flex-col max-h-[86vh] md:max-h-full">
            <div class="px-6 py-4 border-b border-[#EDEFF5] flex items-center justify-between">
                <h3 id="modalTitle" class="text-[16px] font-semibold text-[#111524]"></h3>
                <button onclick="closeModal()" class="text-[12px] font-medium text-[#555B6E] px-2 py-1">Tutup</button>
            </div>
            <div id="modalBody" class="p-6 overflow-y-auto flex-1 space-y-4"></div>
        </div>
    </div>

<script>
const API_BASE = '/api/v1';
const TOKEN = @json($apiToken);
let currentTab = 'beranda';

const rp = (n) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(n || 0);
const badge = (s, overdue = false) => {
    const k = overdue ? 'terlambat' : (s || '').toLowerCase();
    const cls = ['lunas','tersedia','selesai','disetujui','sudah_diambil','baik','aktif'].includes(k)
        ? 'bg-[#EAF6EF] text-[#0E6435]'
        : ['ditolak','terlambat','rusak','perbaikan','dibatalkan'].includes(k)
        ? 'bg-[#FDF0F0] text-[#B3261E]'
        : 'bg-[#FFF7E6] text-[#8A5300]';
    return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold ${cls}">${k.replaceAll('_',' ')}</span>`;
};
const inp = "w-full rounded-xl border border-[#D8DCE6] bg-white px-3.5 py-2.5 text-[13px] focus:outline-none focus:border-[#111524]";
const btnPrimary = "rounded-full bg-[#111524] hover:bg-[#1E2540] text-white px-5 py-2.5 text-[12px] font-semibold cursor-pointer";

function toast(msg) {
    const el = document.getElementById('toast');
    el.textContent = msg;
    el.classList.remove('hidden');
    setTimeout(() => el.classList.add('hidden'), 2400);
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

document.querySelectorAll('.nav-btn, .mob-nav').forEach(btn => btn.addEventListener('click', () => switchTab(btn.dataset.tab)));

function switchTab(tab) {
    currentTab = tab;
    document.querySelectorAll('.nav-btn').forEach(b => {
        const active = b.dataset.tab === tab;
        b.className = `nav-btn px-3 py-1.5 rounded-lg text-[13px] font-medium ${active ? 'bg-[#F1F5F9] text-[#111524]' : 'text-[#64748B] hover:text-[#111524]'}`;
    });
    document.querySelectorAll('.mob-nav').forEach(b => {
        const active = b.dataset.tab === tab;
        b.className = `mob-nav py-2.5 rounded-full text-[12px] ${active ? 'font-semibold bg-[#111524] text-white' : 'font-medium text-[#555B6E]'}`;
    });
    const titles = { beranda: @json($user->name), tagihan: 'Tagihan Sewa', kendala: 'Kendala Kamar', layanan: 'Paket & CCTV' };
    document.getElementById('mobTitle').textContent = titles[tab];
    loadTab();
}

async function loadTab() {
    const root = document.getElementById('appContent');
    root.innerHTML = '<div class="text-[#555B6E] py-8">Memuat...</div>';
    try {
        if (currentTab === 'beranda') await renderBeranda(root);
        else if (currentTab === 'tagihan') await renderTagihan(root);
        else if (currentTab === 'kendala') await renderKendala(root);
        else if (currentTab === 'layanan') await renderLayanan(root);
    } catch (e) {
        root.innerHTML = `<div class="bg-[#FDF0F0] border border-[#FECACA] text-[#B3261E] p-4 rounded-2xl">${e.message}</div>`;
    }
}

async function renderBeranda(root) {
    const res = await api('/dashboard');
    const d = res.data;
    const lease = d.active_lease;
    const pay = d.current_payment;
    const bank = d.settings?.bank_accounts?.[0];
    const unread = d.counts?.unread_notifications || 0;

    if (lease?.room) {
        const cap = `Kamar ${lease.room.room_number}, Lantai ${lease.room.floor}`;
        document.getElementById('mobSub').textContent = cap;
        document.getElementById('deskSub').textContent = cap;
    }
    ['notifBadgeMob', 'notifBadgeDesk'].forEach(id => {
        const el = document.getElementById(id);
        if (unread > 0) { el.textContent = unread > 9 ? '9+' : unread; el.classList.remove('hidden'); }
        else el.classList.add('hidden');
    });

    const cta = pay?.status === 'lunas' ? 'Lihat Kwitansi Pembayaran'
        : pay?.status === 'menunggu_verifikasi' ? 'Cek Status Verifikasi' : 'Unggah Bukti Bayar';

    root.innerHTML = `
        <div class="space-y-3.5">
            <!-- NavyHeroCard (1:1 Android) -->
            <div class="bg-[#111524] text-white rounded-[24px] p-5 space-y-3.5 shadow-sm">
                <div class="flex justify-between text-[12px] text-[#C7CCDC]">
                    <span>${pay ? `Tagihan ${pay.billing_month}/${pay.billing_year}` : 'Biaya Sewa Bulanan'}</span>
                    <span>${pay?.due_date ? `Jatuh tempo ${pay.due_date}` : ''}</span>
                </div>
                <div>
                    <div class="text-[28px] leading-tight font-semibold tnum">${rp(pay?.total ?? lease?.monthly_price ?? 0)}</div>
                    <div class="text-[12px] text-[#C7CCDC] mt-0.5">${pay ? pay.status.replaceAll('_',' ') : 'Hunian aktif'}</div>
                </div>
                ${bank ? `<div class="pt-3 border-t border-white/15 flex justify-between items-center text-[12px]"><span class="text-[#C7CCDC] truncate">${bank.bank} ${bank.number} (${bank.holder})</span><button onclick="navigator.clipboard?.writeText('${bank.number}');toast('Nomor rekening disalin')" class="underline font-semibold ml-2 shrink-0">Salin</button></div>` : ''}
                <button onclick="switchTab('tagihan')" class="w-full rounded-full bg-white text-[#111524] font-semibold py-2 px-4 pr-2 text-[13px] flex items-center justify-between">
                    <span>${cta}</span>
                    <span class="w-8 h-8 rounded-full bg-[#111524] text-white flex items-center justify-center text-sm">→</span>
                </button>
            </div>

            ${(d.announcements||[]).length ? `
            <div class="bg-white rounded-[20px] border border-[#E7E9EF] p-4 space-y-2.5">
                <div class="font-semibold text-[14px]">Pengumuman Kost</div>
                ${d.announcements.map((a,i) => `<div class="${i>0?'pt-2.5 border-t border-[#EDEFF5]':''}"><div class="font-semibold text-[13px]">${a.title}</div><div class="text-[12px] text-[#555B6E] mt-0.5">${a.body}</div></div>`).join('')}
            </div>` : ''}

            ${d.counts?.uncollected_packages > 0 ? `
            <div class="bg-white rounded-[20px] border border-[#E7E9EF] p-3.5 flex items-center justify-between gap-3">
                <div><div class="font-semibold text-[14px]">${d.counts.uncollected_packages} Paket di Pos Jaga</div><div class="text-[12px] text-[#555B6E]">Menunggu diambil penghuni</div></div>
                <button onclick="switchTab('layanan')" class="px-3.5 py-1.5 rounded-full border border-[#111524] text-[12px] font-semibold">Lihat</button>
            </div>` : ''}

            <!-- GroupedActionRow Card -->
            <div class="bg-white rounded-[20px] border border-[#E7E9EF] divide-y divide-[#EDEFF5] overflow-hidden">
                <button onclick="switchTab('kendala')" class="w-full px-4 py-3.5 text-left flex items-center justify-between hover:bg-[#F8F9FB]">
                    <div><div class="font-semibold text-[14px]">Lapor Kendala Kamar</div><div class="text-[12px] text-[#555B6E]">${d.counts?.active_complaints || 0} laporan aktif</div></div>
                    <span class="text-[#94A3B8] text-lg">›</span>
                </button>
                <button onclick="switchTab('layanan')" class="w-full px-4 py-3.5 text-left flex items-center justify-between hover:bg-[#F8F9FB]">
                    <div><div class="font-semibold text-[14px]">Permintaan Cek CCTV</div><div class="text-[12px] text-[#555B6E]">Area koridor dan parkiran</div></div>
                    <span class="text-[#94A3B8] text-lg">›</span>
                </button>
                ${lease?.room ? `
                <button onclick="openInventories(${lease.room.id},'${lease.room.room_number}')" class="w-full px-4 py-3.5 text-left flex items-center justify-between hover:bg-[#F8F9FB]">
                    <div><div class="font-semibold text-[14px]">Inventaris Kamar</div><div class="text-[12px] text-[#555B6E]">Daftar fasilitas Kamar ${lease.room.room_number}</div></div>
                    <span class="text-[#94A3B8] text-lg">›</span>
                </button>` : ''}
            </div>
        </div>
    `;
}

async function openInventories(roomId, roomNo) {
    const res = await api(`/rooms/${roomId}/inventories`);
    openModal(`Inventaris Kamar ${roomNo}`, (res.data||[]).map(i => `
        <div class="p-3.5 rounded-[14px] bg-[#F8F9FB] border border-[#E7E9EF] flex justify-between items-center">
            <div><div class="font-semibold">${i.item_name} (${i.quantity}x)</div><div class="text-[12px] text-[#555B6E]">${i.brand_or_code || 'Fasilitas kamar'}</div></div>
            ${badge(i.condition)}
        </div>
    `).join('') || '<p class="text-[#555B6E]">Belum ada data.</p>');
}

async function renderTagihan(root) {
    const res = await api('/payments');
    const list = res.data || [];
    root.innerHTML = `<div class="space-y-3">${list.map(p => `
        <div onclick="openPayModal(${p.id})" class="bg-white rounded-[20px] border border-[#E7E9EF] p-4 space-y-2.5 cursor-pointer">
            <div class="flex justify-between items-start">
                <div><div class="font-semibold text-[14px]">Periode ${p.billing_month}/${p.billing_year}</div><div class="text-[12px] text-[#555B6E]">Jatuh tempo ${p.due_date || '-'}</div></div>
                ${badge(p.status, p.is_overdue)}
            </div>
            <div class="pt-2.5 border-t border-[#EDEFF5] flex justify-between items-center">
                <strong class="text-[16px] tnum">${rp(p.total)}</strong>
                <span class="text-[12px] font-semibold text-[#555B6E]">${p.status==='lunas'?'Kwitansi ›':'Rincian & Bayar ›'}</span>
            </div>
        </div>
    `).join('') || '<p class="text-[#555B6E] py-8 text-center">Belum ada tagihan.</p>'}</div>`;
}

async function openPayModal(id) {
    const res = await api(`/payments/${id}`);
    const p = res.data;
    openModal(p.invoice_number || 'Rincian Tagihan', `
        <div class="rounded-[14px] bg-[#F8F9FB] border border-[#E7E9EF] divide-y divide-[#EDEFF5]">
            <div class="px-4 py-2.5 flex justify-between"><span class="text-[#555B6E]">Sewa Pokok</span><strong class="tnum">${rp(p.amount)}</strong></div>
            ${p.late_fee > 0 ? `<div class="px-4 py-2.5 flex justify-between text-[#B3261E]"><span>Denda</span><strong class="tnum">${rp(p.late_fee)}</strong></div>` : ''}
            <div class="px-4 py-2.5 flex justify-between"><strong>Total</strong><strong class="tnum">${rp(p.total)}</strong></div>
        </div>
        ${['belum_dibayar','ditolak'].includes(p.status) ? `
        <form onsubmit="uploadProof(event, ${p.id})" class="space-y-3">
            <label class="block text-[12px] font-medium">Unggah Bukti Transfer</label>
            <input id="proofFile" type="file" accept="image/*" required class="w-full text-[12px]">
            <input id="proofNote" placeholder="Catatan (opsional)" class="${inp}">
            <button type="submit" class="${btnPrimary} w-full">Kirim Bukti Pembayaran</button>
        </form>` : ''}
    `);
}
async function uploadProof(e, id) {
    e.preventDefault();
    const fd = new FormData();
    fd.append('image', proofFile.files[0]);
    if (proofNote.value.trim()) fd.append('note', proofNote.value.trim());
    await api(`/payments/${id}/proofs`, { method: 'POST', body: fd });
    closeModal(); toast('Bukti diunggah'); loadTab();
}

async function renderKendala(root) {
    const res = await api('/complaints');
    root.innerHTML = `
        <button onclick="openComplaintModal()" class="${btnPrimary} w-full mb-3">+ Lapor Kendala Baru</button>
        <div class="space-y-3">${(res.data||[]).map(c => `
            <div class="bg-white rounded-[20px] border border-[#E7E9EF] p-4 space-y-2">
                <div class="flex justify-between gap-2"><strong class="text-[14px]">${c.title}</strong>${badge(c.status)}</div>
                <p class="text-[12px] text-[#555B6E]">${c.description}</p>
                ${c.status === 'dilaporkan' ? `<button onclick="cancelComplaint(${c.id})" class="text-[12px] text-[#B3261E] font-semibold">Batalkan Laporan</button>` : ''}
            </div>
        `).join('') || '<p class="text-[#555B6E] text-center py-6">Belum ada laporan.</p>'}</div>
    `;
}
function openComplaintModal() {
    openModal('Lapor Kendala Kamar', `
        <form onsubmit="submitComplaint(event)" class="space-y-3">
            <select id="cpCat" class="${inp}"><option value="air">Air</option><option value="listrik">Listrik</option><option value="ac">AC</option><option value="wifi">Wi-Fi</option><option value="lainnya">Lainnya</option></select>
            <input id="cpTitle" required placeholder="Judul kendala" class="${inp}">
            <textarea id="cpDesc" required rows="3" placeholder="Penjelasan singkat" class="${inp}"></textarea>
            <input id="cpPhoto" type="file" accept="image/*" class="w-full text-[12px]">
            <button type="submit" class="${btnPrimary} w-full">Kirim Laporan</button>
        </form>
    `);
}
async function submitComplaint(e) {
    e.preventDefault();
    const fd = new FormData();
    fd.append('category', cpCat.value); fd.append('title', cpTitle.value); fd.append('description', cpDesc.value);
    if (cpPhoto.files[0]) fd.append('photo', cpPhoto.files[0]);
    await api('/complaints', { method: 'POST', body: fd });
    closeModal(); toast('Laporan dikirim'); loadTab();
}
async function cancelComplaint(id) { await api(`/complaints/${id}/cancel`, { method: 'PATCH' }); toast('Dibatalkan'); loadTab(); }

async function renderLayanan(root) {
    const [pkgs, cctv] = await Promise.all([api('/packages'), api('/cctv-requests')]);
    root.innerHTML = `
        <div class="space-y-4">
            <button onclick="openCctvModal()" class="${btnPrimary} w-full">+ Ajukan Cek CCTV</button>
            <div class="bg-white rounded-[20px] border border-[#E7E9EF] p-4 space-y-2.5">
                <h2 class="font-semibold text-[14px]">Paket Masuk (${pkgs.data.length})</h2>
                ${pkgs.data.map(p => `<div class="p-3 rounded-[14px] bg-[#F8F9FB] flex justify-between items-center"><div><div class="font-semibold">${p.courier_name}</div><div class="text-[12px] text-[#555B6E]">${p.tracking_number || '-'}</div></div>${badge(p.status)}</div>`).join('') || '<p class="text-[#555B6E]">Kosong</p>'}
            </div>
            <div class="bg-white rounded-[20px] border border-[#E7E9EF] p-4 space-y-2.5">
                <h2 class="font-semibold text-[14px]">Permintaan CCTV (${cctv.data.length})</h2>
                ${cctv.data.map(c => `<div class="p-3 rounded-[14px] bg-[#F8F9FB] flex justify-between items-center"><div><div class="font-semibold">${c.camera_area}</div><div class="text-[12px] text-[#555B6E]">${c.incident_date || '-'} (${c.time_range_start}–${c.time_range_end})</div></div>${badge(c.status)}</div>`).join('') || '<p class="text-[#555B6E]">Kosong</p>'}
            </div>
        </div>
    `;
}
function openCctvModal() {
    openModal('Ajukan Cek CCTV', `
        <form onsubmit="submitCctv(event)" class="space-y-3">
            <input id="cvDate" type="date" value="${new Date().toISOString().slice(0,10)}" required class="${inp}">
            <div class="grid grid-cols-2 gap-3"><input id="cvStart" type="time" value="10:00" required class="${inp}"><input id="cvEnd" type="time" value="10:30" required class="${inp}"></div>
            <input id="cvArea" required placeholder="Area Kamera" class="${inp}">
            <textarea id="cvReason" required rows="2" placeholder="Kronologi singkat" class="${inp}"></textarea>
            <button type="submit" class="${btnPrimary} w-full">Kirim Permohonan</button>
        </form>
    `);
}
async function submitCctv(e) {
    e.preventDefault();
    await api('/cctv-requests', { method: 'POST', body: JSON.stringify({ incident_date: cvDate.value, time_range_start: cvStart.value, time_range_end: cvEnd.value, camera_area: cvArea.value, reason: cvReason.value }) });
    closeModal(); toast('Permohonan dikirim'); loadTab();
}

async function openNotifications() {
    const res = await api('/notifications');
    const items = res.data || [];
    openModal('Pemberitahuan', items.map(n => `<div class="p-3 rounded-[14px] border ${n.read_at?'bg-[#F8F9FB] border-[#E7E9EF]':'border-[#111524]'}"><div class="font-semibold">${n.data?.title||'Info'}</div><div class="text-[12px] text-[#555B6E] mt-0.5">${n.data?.body||''}</div></div>`).join('') + (items.length ? `<button onclick="markAllRead()" class="${btnPrimary} w-full">Tandai Semua Dibaca</button>` : '<p class="text-[#555B6E]">Kosong</p>'));
}
async function markAllRead() { await api('/notifications/read-all', { method: 'PATCH' }); closeModal(); toast('Semua dibaca'); loadTab(); }

async function openProfile() {
    const res = await api('/me');
    const m = res.data;
    openModal('Profil & Keamanan', `
        <div class="rounded-[14px] bg-[#F8F9FB] border border-[#E7E9EF] divide-y divide-[#EDEFF5]">
            <div class="px-4 py-2.5 flex justify-between"><span class="text-[#555B6E]">Nama</span><strong>${m.name}</strong></div>
            <div class="px-4 py-2.5 flex justify-between"><span class="text-[#555B6E]">Nomor HP</span><strong>${m.phone}</strong></div>
            ${m.active_lease ? `<div class="px-4 py-2.5 flex justify-between"><span class="text-[#555B6E]">Kamar</span><strong>${m.active_lease.room?.room_number||'-'}</strong></div>` : ''}
        </div>
        <form onsubmit="changePass(event)" class="space-y-3">
            <input id="pwCur" type="password" required placeholder="Kata sandi saat ini" class="${inp}">
            <input id="pwNew" type="password" required minlength="8" placeholder="Kata sandi baru (min. 8 karakter)" class="${inp}">
            <input id="pwConf" type="password" required minlength="8" placeholder="Konfirmasi kata sandi baru" class="${inp}">
            <button type="submit" class="${btnPrimary} w-full">Ganti Kata Sandi</button>
        </form>
        <form method="POST" action="{{ route('penghuni.logout') }}">@csrf<button type="submit" class="w-full rounded-full border border-[#FECACA] text-[#B3261E] py-2.5 text-[12px] font-semibold">Keluar Akun</button></form>
    `);
}
async function changePass(e) {
    e.preventDefault();
    await api('/me/password', { method: 'PATCH', body: JSON.stringify({ current_password: pwCur.value, password: pwNew.value, password_confirmation: pwConf.value }) });
    closeModal(); toast('Kata sandi diperbarui');
}

loadTab();
</script>
</body>
</html>
