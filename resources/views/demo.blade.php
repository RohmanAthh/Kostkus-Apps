<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kostkus — Live Demo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif; background: #FAFAFA; color: #0F172A; -webkit-font-smoothing: antialiased; }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    <header class="bg-white border-b border-[#E2E8F0] sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-2.5 sm:py-0 sm:h-14 flex flex-wrap items-center justify-between gap-2.5 sm:gap-4">
            <div class="flex items-center gap-2.5 shrink-0">
                <a href="{{ route('landing') }}" class="flex items-center gap-2 hover:opacity-80 transition">
                    <div class="w-7 h-7 rounded-lg bg-[#181E4B] text-white flex items-center justify-center font-bold text-xs">K</div>
                    <span class="font-semibold text-[14px] tracking-tight">Kostkus</span>
                </a>
                <span class="hidden sm:inline text-[#CBD5E1]">/</span>
                <span class="hidden sm:inline text-[13px] text-[#64748B]">Interactive Demo</span>
            </div>

            <div class="flex items-center gap-2 order-3 lg:order-2 w-full lg:w-auto overflow-x-auto">
                <div class="bg-[#F1F5F9] p-1 rounded-lg flex gap-1 w-full lg:w-auto">
                    <button onclick="switchDemo('pengelola', 'desktop')" id="btnDeskPengelola" class="flex-1 lg:flex-none whitespace-nowrap px-3 py-1.5 rounded-md text-[12px] font-medium bg-white text-[#0F172A] shadow-xs cursor-pointer">
                        Web Pengelola
                    </button>
                    <button onclick="switchDemo('penghuni', 'desktop')" id="btnDeskPenghuni" class="flex-1 lg:flex-none whitespace-nowrap px-3 py-1.5 rounded-md text-[12px] font-medium text-[#64748B] hover:text-[#0F172A] cursor-pointer">
                        Web Penghuni
                    </button>
                    <button onclick="switchDemo('pengelola', 'iphone')" id="btnPhonePengelola" class="flex-1 lg:flex-none whitespace-nowrap px-3 py-1.5 rounded-md text-[12px] font-medium text-[#64748B] hover:text-[#0F172A] cursor-pointer">
                        iPhone: Pengelola
                    </button>
                    <button onclick="switchDemo('penghuni', 'iphone')" id="btnPhonePenghuni" class="flex-1 lg:flex-none whitespace-nowrap px-3 py-1.5 rounded-md text-[12px] font-medium text-[#64748B] hover:text-[#0F172A] cursor-pointer">
                        iPhone: Penghuni
                    </button>
                </div>
            </div>

            <div class="flex items-center gap-2 order-2 lg:order-3 shrink-0">
                <a href="{{ route('docs') }}" class="inline-flex px-3 py-1.5 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-[12px] font-medium text-[#475569]">Lihat Docs</a>
                <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-[12px] font-medium text-[#0F172A]">Login Manual</a>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-6 py-6 flex flex-col items-center justify-center">
        <div id="deskWrap" class="w-full h-[780px] bg-white rounded-2xl border border-[#E2E8F0] shadow-[0_4px_24px_rgba(15,23,42,0.06)] overflow-hidden">
            <iframe id="demoFrame" src="{{ route('demo.enter', ['role' => 'pengelola']) }}" class="w-full h-full border-0"></iframe>
        </div>

        <!-- Realistic iPhone 15 Pro Titanium Mockup -->
        <div id="phoneWrap" class="hidden py-2">
            <div class="relative mx-auto w-[393px] h-[812px] rounded-[55px] bg-gradient-to-b from-[#71717A] via-[#3F3F46] to-[#52525B] p-[2.5px] shadow-[0_32px_70px_-15px_rgba(15,23,42,0.35),0_0_0_1px_rgba(255,255,255,0.25)_inset]">
                <!-- Side Hardware Buttons -->
                <div class="absolute -left-[3px] top-[115px] w-[3px] h-[28px] bg-gradient-to-b from-[#71717A] to-[#3F3F46] rounded-l-[2px]"></div>
                <div class="absolute -left-[3px] top-[160px] w-[3px] h-[52px] bg-gradient-to-b from-[#71717A] to-[#3F3F46] rounded-l-[2px]"></div>
                <div class="absolute -left-[3px] top-[224px] w-[3px] h-[52px] bg-gradient-to-b from-[#71717A] to-[#3F3F46] rounded-l-[2px]"></div>
                <div class="absolute -right-[3px] top-[175px] w-[3px] h-[76px] bg-gradient-to-b from-[#71717A] to-[#3F3F46] rounded-r-[2px]"></div>

                <!-- Inner Black Bezel -->
                <div class="w-full h-full rounded-[52.5px] bg-[#050507] p-[10px] shadow-[inset_0_0_2px_rgba(255,255,255,0.14)] flex flex-col">
                    <!-- Screen -->
                    <div class="w-full h-full rounded-[42.5px] bg-[#F8F9FB] overflow-hidden flex flex-col relative">
                        <!-- iOS Status Bar + True-Scale Dynamic Island -->
                        <div class="h-[46px] bg-[#F8F9FB] px-7 flex items-center justify-between shrink-0 select-none relative">
                            <span class="w-[60px] text-[13.5px] font-semibold tracking-[-0.02em] text-[#111524]">9:41</span>
                            <!-- True-to-Hardware Dynamic Island (96x27px at 393px scale) -->
                            <div class="absolute left-1/2 -translate-x-1/2 top-[10px] w-[96px] h-[27px] bg-black rounded-full shadow-[inset_0_0_0_0.5px_rgba(255,255,255,0.08)] flex items-center justify-between px-3">
                                <span class="w-[6.5px] h-[6.5px] rounded-full bg-[#090B10]"></span>
                                <span class="relative flex w-[9px] h-[9px] items-center justify-center rounded-full bg-[#0B0F1C] ring-[0.5px] ring-[#1E293B]/60">
                                    <span class="w-[2.5px] h-[2.5px] -translate-x-[1px] -translate-y-[1px] rounded-full bg-[#38BDF8]/45"></span>
                                </span>
                            </div>
                            <!-- Signal, Wi-Fi, Battery -->
                            <div class="w-[60px] flex items-center justify-end gap-[5px] text-[#111524]">
                                <svg class="h-[10.5px] w-[15px]" viewBox="0 0 18 12" fill="currentColor">
                                    <rect x="0.5" y="8" width="2.8" height="3.5" rx="0.9"/>
                                    <rect x="4.8" y="5.8" width="2.8" height="5.7" rx="0.9"/>
                                    <rect x="9.1" y="3.2" width="2.8" height="8.3" rx="0.9"/>
                                    <rect x="13.4" y="0.5" width="2.8" height="11" rx="0.9"/>
                                </svg>
                                <svg class="h-[11.5px] w-[14px]" viewBox="0 0 24 18" fill="currentColor">
                                    <path d="M12 14.2a2.1 2.1 0 100 4.2 2.1 2.1 0 000-4.2zm-5.2-2.6l1.7 1.7a5 5 0 017 0l1.7-1.7a7.4 7.4 0 00-10.4 0zm-3.6-3.6l1.7 1.7a10.1 10.1 0 0114.2 0l1.7-1.7a12.5 12.5 0 00-17.6 0z"/>
                                </svg>
                                <div class="flex items-center">
                                    <div class="w-[21px] h-[11px] rounded-[3.5px] border border-[#111524]/45 p-[1.5px] flex items-center">
                                        <div class="w-full h-full bg-[#111524] rounded-[1.5px]"></div>
                                    </div>
                                    <div class="ml-[1px] w-[1.5px] h-[4px] rounded-r-[1px] bg-[#111524]/45"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Live App Iframe -->
                        <iframe id="phoneFrame" src="about:blank" class="w-full flex-1 border-0"></iframe>

                        <!-- iOS Home Indicator -->
                        <div class="h-5 bg-white flex items-center justify-center shrink-0">
                            <div class="w-32 h-1 rounded-full bg-[#0F172A]/25"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

<script>
function switchDemo(role, mode) {
    const deskWrap = document.getElementById('deskWrap');
    const phoneWrap = document.getElementById('phoneWrap');
    const btnDeskPengelola = document.getElementById('btnDeskPengelola');
    const btnDeskPenghuni = document.getElementById('btnDeskPenghuni');
    const btnPhonePengelola = document.getElementById('btnPhonePengelola');
    const btnPhonePenghuni = document.getElementById('btnPhonePenghuni');
    const active = "flex-1 lg:flex-none whitespace-nowrap px-3 py-1.5 rounded-md text-[12px] font-medium bg-white text-[#0F172A] shadow-xs cursor-pointer";
    const idle = "flex-1 lg:flex-none whitespace-nowrap px-3 py-1.5 rounded-md text-[12px] font-medium text-[#64748B] hover:text-[#0F172A] cursor-pointer";

    btnDeskPengelola.className = (mode === 'desktop' && role === 'pengelola') ? active : idle;
    btnDeskPenghuni.className = (mode === 'desktop' && role === 'penghuni') ? active : idle;
    btnPhonePengelola.className = (mode === 'iphone' && role === 'pengelola') ? active : idle;
    btnPhonePenghuni.className = (mode === 'iphone' && role === 'penghuni') ? active : idle;

    if (mode === 'desktop') {
        deskWrap.classList.remove('hidden');
        phoneWrap.classList.add('hidden');
        document.getElementById('demoFrame').src = `/demo/enter/${role}?t=${Date.now()}`;
    } else {
        deskWrap.classList.add('hidden');
        phoneWrap.classList.remove('hidden');
        document.getElementById('phoneFrame').src = `/demo/enter/${role}?t=${Date.now()}`;
    }
}
const initParams = new URLSearchParams(window.location.search);
const initMode = initParams.get('mode');
const initRole = initParams.get('role') || (initMode === 'iphone' ? 'penghuni' : 'pengelola');
if (initMode === 'iphone' || initMode === 'desktop') {
    switchDemo(initRole, initMode);
}
</script>
</body>
</html>
