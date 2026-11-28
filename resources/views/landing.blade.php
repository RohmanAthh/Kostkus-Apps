<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kostkus — Ekosistem Web &amp; Aplikasi Manajemen Kost Modern</title>
    <meta name="description" content="Kelola operasional kamar, kontrak sewa, verifikasi tagihan bulanan, laporan kendala, dan informasi penghuni melalui Dashboard Web Pengelola serta Aplikasi Android &amp; iPhone.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@600&amp;family=Plus+Jakarta+Sans:wght@500;600;700&amp;family=Poppins:wght@400;500;600;700&amp;family=Volkhov:wght@700&amp;display=swap" rel="stylesheet">
    <style>
        :root {
            --navy-hero: #181E4B;
            --navy-heading: #14183E;
            --navy-card: #1E1D4C;
            --slate-body: #5E6282;
            --slate-muted: #84829A;
            --coral: #DF6951;
            --amber: #F1A501;
            --cream: #FFF1DA;
            --lavender: #DFD7F9;
            --purple-bar: #8A79DF;
        }

        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--slate-body);
            background-color: #FFFFFF;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        .font-volkhov {
            font-family: 'Volkhov', Georgia, serif;
        }

        .font-jakarta {
            font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
        }

        .font-opensans {
            font-family: 'Open Sans', 'Poppins', sans-serif;
        }

        /* Exact 6-layer ambient elevation from Figma reference 108:84 */
        .jadoo-shadow {
            box-shadow:
                0px 100px 80px 0px rgba(0, 0, 0, 0.02),
                0px 64.815px 46.852px 0px rgba(0, 0, 0, 0.016),
                0px 38.519px 25.481px 0px rgba(0, 0, 0, 0.012),
                0px 20px 13px 0px rgba(0, 0, 0, 0.01),
                0px 8.148px 6.519px 0px rgba(0, 0, 0, 0.008),
                0px 1.852px 3.148px 0px rgba(0, 0, 0, 0.004);
        }

        .jadoo-shadow-hover {
            transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.32s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.25s ease;
        }

        .jadoo-shadow-hover:hover {
            background-color: #FFFFFF;
            transform: translateY(-6px);
            box-shadow:
                0px 100px 80px 0px rgba(0, 0, 0, 0.025),
                0px 64.815px 46.852px 0px rgba(0, 0, 0, 0.02),
                0px 38.519px 25.481px 0px rgba(0, 0, 0, 0.014),
                0px 20px 13px 0px rgba(0, 0, 0, 0.01),
                0px 8.148px 6.519px 0px rgba(0, 0, 0, 0.008);
        }

        .cta-amber-shadow {
            box-shadow: 0px 20px 35px 0px rgba(241, 165, 1, 0.18);
        }

        .play-coral-shadow {
            box-shadow: 0px 15px 30px 0px rgba(223, 105, 81, 0.32);
        }

        .float-gentle {
            animation: floatGentle 6s ease-in-out infinite;
        }

        .float-gentle-delayed {
            animation: floatGentle 6s ease-in-out 2.4s infinite;
        }

        @keyframes floatGentle {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }

        /* Explicit iPhone 15 Pro Video-Reel Track & Story Progress CSS (Tailwind-version independent) */
        .reel-viewport {
            position: relative;
            flex: 1 1 0%;
            width: 100%;
            overflow: hidden;
        }

        .reel-track {
            display: flex;
            width: 500%;
            height: 100%;
            transform: translate3d(0%, 0, 0);
            transition: transform 520ms cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .reel-slide {
            width: 20%;
            min-width: 20%;
            flex: 0 0 20%;
            height: 100%;
        }

        .reel-bar-bg {
            height: 4px;
            border-radius: 9999px;
            background-color: rgba(17, 21, 36, 0.14);
            overflow: hidden;
        }

        .reel-bar-fill {
            height: 100%;
            width: 0%;
            border-radius: 9999px;
            background-color: #DF6951;
        }

        @media (prefers-reduced-motion: reduce) {
            .float-gentle, .float-gentle-delayed {
                animation: none !important;
            }
        }
    </style>
</head>
<body class="relative selection:bg-[#FFF1DA] selection:text-[#181E4B]">

    <!-- Top-Left Soft Orchid Ambient Glow (Reference Ellipse 19: #D5AEE4) -->
    <div aria-hidden="true" class="pointer-events-none absolute -left-56 -top-24 h-[480px] w-[480px] rounded-full bg-[#D5AEE4]/30 blur-[120px] -z-10"></div>

    <!-- Top-Right Organic Cream Wave SVG (Reference Decore #FFF1DA) -->
    <div aria-hidden="true" class="pointer-events-none absolute right-0 top-0 w-[68%] max-w-[820px] -z-10 overflow-hidden">
        <svg viewBox="0 0 766 873" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto">
            <path d="M22.3069 222C-18.0931 153.2 5.47359 43.3333 22.3069 -3L766 -3V872.584C715.5 876 599.2 848.5 524 734.5C429.5 591.5 462 498.5 349.5 432.5C237 366.5 72.8069 308 22.3069 222Z" fill="#FFF1DA"/>
        </svg>
    </div>

    <!-- =========================================================
         1. TOP NAVIGATION BAR (Reference Top Nav)
    ========================================================== -->
    <header class="relative z-30">
        <nav aria-label="Navigasi Utama" class="mx-auto flex max-w-[1200px] items-center justify-between px-6 pt-8 pb-4 lg:pt-11">
            <!-- Brand Wordmark inspired by Jadoo's geometric bold logotype + warm accent fills -->
            <a href="{{ route('landing') }}" class="group inline-flex items-center gap-1 focus:outline-none">
                <span class="font-jakarta text-[30px] font-bold tracking-[-0.04em] text-[#181E4B]">
                    K<span class="relative inline-block">o<span class="pointer-events-none absolute left-1/2 top-1/2 h-2.5 w-2.5 -translate-x-1/2 -translate-y-1/2 rounded-full bg-[#F1A501]"></span></span>stkus<span class="text-[#DF6951]">.</span>
                </span>
            </a>

            <!-- Desktop Menu Links -->
            <div class="hidden lg:flex items-center gap-10 xl:gap-12 font-jakarta text-[16px] font-medium text-[#212832]">
                <a href="#fitur" class="hover:text-[#DF6951] transition-colors">Fitur</a>
                <a href="#platform" class="hover:text-[#DF6951] transition-colors">Web &amp; Apps</a>
                <a href="#cara-kerja" class="hover:text-[#DF6951] transition-colors">Cara Kerja</a>
                <a href="{{ route('docs') }}" class="hover:text-[#DF6951] transition-colors">Lihat Docs</a>
            </div>

            <!-- Right Actions: Masuk + Outlined Coba Demo Button + ID -->
            <div class="hidden lg:flex items-center gap-8 font-jakarta text-[16px] font-medium text-[#212832]">
                <a href="{{ route('login') }}" class="hover:text-[#DF6951] transition-colors">Masuk</a>
                <a href="{{ route('demo') }}" class="inline-flex h-[40px] items-center justify-center rounded-[5px] border border-[#212832] px-5 text-[15px] font-semibold text-[#212832] transition-all hover:bg-[#212832] hover:text-white">
                    Coba Demo
                </a>
                <span class="inline-flex items-center gap-1.5 text-[15px] font-semibold text-[#212832] select-none">
                    ID
                    <svg class="h-2.5 w-2.5 text-[#212832]" viewBox="0 0 10 6" fill="none"><path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
            </div>

            <!-- Mobile Hamburger Button -->
            <button type="button" id="mobileMenuBtn" aria-label="Buka menu navigasi" aria-expanded="false" class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#212832]/20 bg-white/80 text-[#181E4B] backdrop-blur">
                <svg id="iconOpen" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg id="iconClose" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </nav>

        <!-- Mobile Dropdown Drawer -->
        <div id="mobileMenuPanel" class="hidden lg:hidden mx-6 mt-2 rounded-2xl border border-[#181E4B]/10 bg-white p-5 jadoo-shadow">
            <div class="flex flex-col gap-3.5 font-jakarta text-[15px] font-medium text-[#212832]">
                <a href="#fitur" class="py-1.5 hover:text-[#DF6951]">Fitur Layanan</a>
                <a href="#platform" class="py-1.5 hover:text-[#DF6951]">Platform Web &amp; Apps</a>
                <a href="#cara-kerja" class="py-1.5 hover:text-[#DF6951]">3 Langkah Mudah</a>
                <a href="{{ route('docs') }}" class="py-1.5 font-semibold text-[#DF6951]">Lihat Dokumentasi (/docs)</a>
                <hr class="border-slate-100 my-1">
                <div class="grid grid-cols-2 gap-3 pt-1">
                    <a href="{{ route('login') }}" class="inline-flex h-11 items-center justify-center rounded-lg border border-slate-200 text-center font-semibold text-[#181E4B]">Masuk</a>
                    <a href="{{ route('demo') }}" class="inline-flex h-11 items-center justify-center rounded-lg bg-[#F1A501] text-center font-semibold text-white">Coba Demo</a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <!-- =========================================================
             2. HERO SECTION (Reference Hero Content + Layered Visual)
        ========================================================== -->
        <section class="relative mx-auto max-w-[1200px] px-6 pt-8 pb-20 lg:pt-14 lg:pb-28">
            <div class="grid grid-cols-1 items-center gap-14 lg:grid-cols-12 lg:gap-8">

                <!-- Left Copy Column -->
                <div class="lg:col-span-6 xl:col-span-6 z-10">
                    <p class="mb-5 text-[14px] sm:text-[17px] font-bold uppercase tracking-[0.06em] text-[#DF6951]">
                        Ekosistem Web &amp; Mobile Manajemen Kost
                    </p>

                    <h1 class="font-volkhov text-[44px] sm:text-[58px] xl:text-[72px] font-bold leading-[1.08] tracking-[-0.035em] text-[#181E4B]">
                        Kelola kost,
                        <span class="relative inline-block">
                            <span class="relative z-10">tagihan</span>
                            <!-- Exact Jadoo Coral Brush Underline SVG (Decore) -->
                            <svg aria-hidden="true" viewBox="0 0 385 14" fill="none" xmlns="http://www.w3.org/2000/svg" class="pointer-events-none absolute -bottom-1 left-0 w-[108%] max-w-none -z-0">
                                <path d="M3 11C78.8 3.9 235.6 -1.8 382 7.5" stroke="#DF6951" stroke-width="6.5" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <br class="hidden sm:block">
                        dan penghuni
                        <br class="hidden sm:block">
                        lebih tenang
                    </h1>

                    <p class="mt-7 max-w-[485px] text-[16px] font-medium leading-[30px] text-[#5E6282]">
                        Satu sistem terpadu yang menghubungkan Dashboard Web Pengelola dengan Aplikasi Android &amp; iPhone Penghuni. Pantau kamar kosong, kontrak sewa, bukti bayar, hingga paket harian tanpa rekap manual.
                    </p>

                    <!-- Hero CTA Pair: Warm Amber Button + Coral Circle Play/Docs Action -->
                    <div class="mt-9 flex flex-wrap items-center gap-7 sm:gap-9">
                        <a href="{{ route('demo') }}" class="cta-amber-shadow inline-flex h-[60px] items-center justify-center rounded-[10px] bg-[#F1A501] px-8 font-jakarta text-[17px] font-semibold text-white transition-transform hover:-translate-y-0.5 active:translate-y-0">
                            Coba Demo
                        </a>

                        <a href="{{ route('docs') }}" class="group inline-flex items-center gap-4 text-[17px] font-medium text-[#686D77] hover:text-[#181E4B] transition-colors">
                            <span class="play-coral-shadow inline-flex h-[52px] w-[52px] items-center justify-center rounded-full bg-[#DF6951] text-white transition-transform group-hover:scale-105">
                                <svg class="h-4 w-4 translate-x-[1px]" viewBox="0 0 16 18" fill="currentColor"><path d="M15 7.26795C16.3333 8.03775 16.3333 9.96225 15 10.7321L3 17.6603C1.66667 18.4301 0 17.4678 0 15.9282L0 2.0718C0 0.532196 1.66667 -0.430054 3 0.339746L15 7.26795Z"/></svg>
                            </span>
                            <span>Lihat Dokumentasi</span>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Realistic iPhone 15 Pro Titanium Video-Reel Slideshow + Editorial Accents -->
                <div class="lg:col-span-6 xl:col-span-6 relative flex flex-col items-center lg:items-end">

                    <div class="relative flex flex-col items-center lg:mr-8">

                        <!-- =====================================================
                             DECORATIVE ACCENTS AROUND THE IPHONE 15 PRO FRAME
                        ====================================================== -->
                        <!-- 1. Soft Warm & Indigo Ambient Halo Behind Chassis -->
                        <div aria-hidden="true" class="pointer-events-none absolute -top-6 -right-8 h-64 w-64 rounded-full bg-[#F1A501]/20 blur-[65px] -z-10"></div>
                        <div aria-hidden="true" class="pointer-events-none absolute bottom-12 -left-10 h-64 w-64 rounded-full bg-[#8A79DF]/20 blur-[70px] -z-10"></div>

                        <!-- 2. Orbital Dashed Flight Trail & Arcs SVG Behind Phone -->
                        <svg aria-hidden="true" class="pointer-events-none hidden sm:block absolute -inset-x-16 -inset-y-8 h-[760px] w-[490px] -z-10" viewBox="0 0 490 760" fill="none">
                            <ellipse cx="245" cy="370" rx="222" ry="305" stroke="#181E4B" stroke-opacity="0.06" stroke-width="1.2"/>
                            <path d="M24 148C72 78 158 42 252 52C348 62 426 118 462 204" stroke="#DF6951" stroke-opacity="0.38" stroke-width="1.6" stroke-dasharray="5 6" stroke-linecap="round"/>
                            <path d="M458 545C422 628 344 684 246 692C154 700 72 656 32 582" stroke="#029BC5" stroke-opacity="0.32" stroke-width="1.6" stroke-dasharray="5 6" stroke-linecap="round"/>
                        </svg>

                        <!-- 3. Peeking Jadoo Terracotta Corner Block (Bottom-Left of Phone) -->
                        <div aria-hidden="true" class="pointer-events-none hidden sm:block absolute bottom-10 -left-7 h-[92px] w-[92px] rounded-tl-[30px] rounded-br-[12px] bg-[#DF6951] shadow-[0_18px_35px_rgba(223,105,81,0.28)] -z-10"></div>

                        <!-- 4. Jadoo Decorative Plus (+) Grid (Top-Right Behind Phone) -->
                        <div aria-hidden="true" class="pointer-events-none hidden sm:grid grid-cols-4 gap-x-4 gap-y-3 absolute -right-11 top-8 text-[16px] font-semibold leading-none select-none -z-10">
                            <span class="text-[#DF6951]">+</span><span class="text-[#D4D8E8]">+</span><span class="text-[#D4D8E8]">+</span><span class="text-[#D4D8E8]">+</span>
                            <span class="text-[#D4D8E8]">+</span><span class="text-[#D4D8E8]">+</span><span class="text-[#6246E5]">+</span><span class="text-[#D4D8E8]">+</span>
                            <span class="text-[#D4D8E8]">+</span><span class="text-[#F1A501]">+</span><span class="text-[#D4D8E8]">+</span><span class="text-[#D4D8E8]">+</span>
                            <span></span><span class="text-[#D4D8E8]">+</span><span class="text-[#D4D8E8]">+</span><span class="text-[#D4D8E8]">+</span>
                        </div>

                        <!-- 5. Floating Paper-Plane Accents & Spring Swirl (Pure Jadoo Editorial Graphic) -->
                        <div aria-hidden="true" class="float-gentle pointer-events-none hidden sm:block absolute -left-12 top-14 z-20">
                            <svg width="56" height="46" viewBox="0 0 64 52" fill="none">
                                <path d="M61.5 3.5L2.5 24.5L23.5 31.5L53.5 10.5L31.5 35.5L47.5 47.5L61.5 3.5Z" fill="#029BC5" fill-opacity="0.16"/>
                                <path d="M60 2L4 22.5L23 29L52 9L30.5 33.5L45.5 45L60 2Z" stroke="#029BC5" stroke-width="2" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div aria-hidden="true" class="float-gentle-delayed pointer-events-none hidden sm:block absolute -right-12 top-36 z-20">
                            <svg width="48" height="40" viewBox="0 0 64 52" fill="none">
                                <path d="M60 2L4 22.5L23 29L52 9L30.5 33.5L45.5 45L60 2Z" fill="#DF6951" fill-opacity="0.16" stroke="#DF6951" stroke-width="2" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <svg aria-hidden="true" class="pointer-events-none hidden sm:block absolute -right-12 bottom-20 h-[210px] w-[84px] -z-10" viewBox="0 0 96 252" fill="none">
                            <path d="M12 10C65 10 88 45 44 72C6 95 28 132 66 118C96 107 88 158 46 176C12 191 34 234 84 242" stroke="#84829A" stroke-opacity="0.34" stroke-width="1.5" stroke-linecap="round"/>
                            <path d="M4 26C57 26 80 61 36 88C-2 111 20 148 58 134C88 123 80 174 38 192" stroke="#84829A" stroke-opacity="0.22" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>

                        <!-- =====================================================
                             REALISTIC IPHONE 15 PRO NATURAL TITANIUM CHASSIS
                        ====================================================== -->
                        <div id="iphoneReelWrap" class="relative z-10 w-[334px] sm:w-[356px] h-[708px] rounded-[55px] bg-gradient-to-b from-[#71717A] via-[#3F3F46] to-[#52525B] p-[2.5px] shadow-[0_35px_75px_-15px_rgba(24,30,75,0.32),0_0_0_1px_rgba(255,255,255,0.25)_inset] select-none">

                            <!-- Hardware Brushed Titanium Side Buttons -->
                            <div aria-hidden="true" class="absolute -left-[3px] top-[108px] h-[25px] w-[3px] rounded-l-[2px] bg-gradient-to-b from-[#71717A] to-[#3F3F46]"></div>
                            <div aria-hidden="true" class="absolute -left-[3px] top-[150px] h-[48px] w-[3px] rounded-l-[2px] bg-gradient-to-b from-[#71717A] to-[#3F3F46]"></div>
                            <div aria-hidden="true" class="absolute -left-[3px] top-[208px] h-[48px] w-[3px] rounded-l-[2px] bg-gradient-to-b from-[#71717A] to-[#3F3F46]"></div>
                            <div aria-hidden="true" class="absolute -right-[3px] top-[168px] h-[72px] w-[3px] rounded-r-[2px] bg-gradient-to-b from-[#71717A] to-[#3F3F46]"></div>

                            <!-- Inner Chamfered Black OLED Bezel -->
                            <div class="flex h-full w-full flex-col rounded-[52.5px] bg-[#050507] p-[9.5px] shadow-[inset_0_0_2px_rgba(255,255,255,0.14)]">

                                <!-- Active OLED Screen (Concentric 43px Radius, Kostkus #F8F9FB) -->
                                <div class="relative flex h-full w-full flex-col overflow-hidden rounded-[43px] bg-[#F8F9FB] font-jakarta text-[#111524]">

                                    <!-- Realistic Apple iOS Status Bar + True-Scale Dynamic Island -->
                                    <div class="relative z-20 flex h-[44px] shrink-0 items-center justify-between bg-[#F8F9FB] px-7 pt-1">
                                        <!-- Left: SF-Pro proportioned Time -->
                                        <span class="w-[56px] text-[13px] font-semibold leading-none tracking-[-0.02em] text-[#111524]">9:41</span>

                                        <!-- Center: True-to-Hardware iPhone 15 Pro Dynamic Island (88x25px pure black capsule + subtle sapphire TrueDepth lens) -->
                                        <button type="button" onclick="toggleReelPlay()" title="Jeda / Putar Slideshow" class="absolute left-1/2 top-[9px] flex h-[25px] w-[88px] -translate-x-1/2 items-center justify-between rounded-full bg-black px-2.5 shadow-[inset_0_0_0_0.5px_rgba(255,255,255,0.08)] cursor-pointer">
                                            <!-- Subtle FaceID IR Cutout -->
                                            <span class="h-[6px] w-[6px] rounded-full bg-[#090B10]"></span>
                                            <!-- TrueDepth Sapphire Front Camera Lens with Microscopic Optical Glint -->
                                            <span class="relative flex h-[8.5px] w-[8.5px] items-center justify-center rounded-full bg-[#0B0F1C] ring-[0.5px] ring-[#1E293B]/60">
                                                <span class="h-[2.5px] w-[2.5px] -translate-x-[1px] -translate-y-[1px] rounded-full bg-[#38BDF8]/45"></span>
                                            </span>
                                        </button>

                                        <!-- Right: iOS Cellular, Wi-Fi & Battery with Terminal Cap -->
                                        <div class="flex w-[56px] items-center justify-end gap-[5px] text-[#111524]">
                                            <svg class="h-[10px] w-[14px]" viewBox="0 0 18 12" fill="currentColor">
                                                <rect x="0.5" y="8" width="2.8" height="3.5" rx="0.9"/>
                                                <rect x="4.8" y="5.8" width="2.8" height="5.7" rx="0.9"/>
                                                <rect x="9.1" y="3.2" width="2.8" height="8.3" rx="0.9"/>
                                                <rect x="13.4" y="0.5" width="2.8" height="11" rx="0.9"/>
                                            </svg>
                                            <svg class="h-[11px] w-[13px]" viewBox="0 0 24 18" fill="currentColor">
                                                <path d="M12 14.2a2.1 2.1 0 100 4.2 2.1 2.1 0 000-4.2zm-5.2-2.6l1.7 1.7a5 5 0 017 0l1.7-1.7a7.4 7.4 0 00-10.4 0zm-3.6-3.6l1.7 1.7a10.1 10.1 0 0114.2 0l1.7-1.7a12.5 12.5 0 00-17.6 0z"/>
                                            </svg>
                                            <div class="flex items-center">
                                                <div class="flex h-[10.5px] w-[20px] items-center rounded-[3.2px] border border-[#111524]/45 p-[1.5px]">
                                                    <div class="h-full w-full rounded-[1.5px] bg-[#111524]"></div>
                                                </div>
                                                <div class="ml-[1px] h-[3.8px] w-[1.4px] rounded-r-[1px] bg-[#111524]/45"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- 5-Segment Continuous Video Story Progress Bar -->
                                    <div class="relative z-20 grid shrink-0 grid-cols-5 gap-1.5 bg-[#F8F9FB] px-4 pb-1.5 pt-0.5">
                                        <button type="button" onclick="goReel(0)" aria-label="Layar 1 Beranda Penghuni" class="reel-bar-bg cursor-pointer"><div id="reelBar-0" class="reel-bar-fill"></div></button>
                                        <button type="button" onclick="goReel(1)" aria-label="Layar 2 Tagihan Penghuni" class="reel-bar-bg cursor-pointer"><div id="reelBar-1" class="reel-bar-fill"></div></button>
                                        <button type="button" onclick="goReel(2)" aria-label="Layar 3 Ringkasan Pengelola" class="reel-bar-bg cursor-pointer"><div id="reelBar-2" class="reel-bar-fill"></div></button>
                                        <button type="button" onclick="goReel(3)" aria-label="Layar 4 Keuangan Pengelola" class="reel-bar-bg cursor-pointer"><div id="reelBar-3" class="reel-bar-fill"></div></button>
                                        <button type="button" onclick="goReel(4)" aria-label="Layar 5 Kendala dan Paket" class="reel-bar-bg cursor-pointer"><div id="reelBar-4" class="reel-bar-fill"></div></button>
                                    </div>

                                    <!-- Sliding Viewport Track (5 Authentic 1:1 Screens from Kostkus App) -->
                                    <div class="reel-viewport">
                                        <!-- Left / Right Quick Tap Zones (Story Navigation) -->
                                        <button type="button" onclick="prevReel()" aria-label="Layar sebelumnya" class="absolute inset-y-0 left-0 z-20 w-8 cursor-pointer focus:outline-none"></button>
                                        <button type="button" onclick="nextReel()" aria-label="Layar berikutnya" class="absolute inset-y-0 right-0 z-20 w-8 cursor-pointer focus:outline-none"></button>

                                        <div id="reelTrack" class="reel-track">

                                            <!-- ==========================================
                                                 SCREEN 1: PENGHUNI — BERANDA (1:1 Android/Web Mobile)
                                            =========================================== -->
                                            <div class="reel-slide flex flex-col justify-between px-4 pb-2.5 pt-1">
                                                <div class="space-y-2.5">
                                                    <!-- KostkusTopBar -->
                                                    <div class="flex items-center justify-between">
                                                        <div>
                                                            <p class="text-[10px] font-medium text-[#555B6E]">Kamar A-101, Lantai 1</p>
                                                            <p class="text-[17px] font-semibold tracking-tight text-[#111524]">Siti Rahmawati</p>
                                                        </div>
                                                        <div class="flex items-center gap-1.5">
                                                            <span class="relative flex h-8 w-8 items-center justify-center rounded-full border border-[#E7E9EF] bg-white">
                                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/></svg>
                                                                <span class="absolute -right-1 -top-1 rounded-full bg-[#111524] px-1.5 text-[9px] font-semibold text-white">2</span>
                                                            </span>
                                                            <span class="flex h-8 w-8 items-center justify-center rounded-full border border-[#E7E9EF] bg-white">
                                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                                            </span>
                                                        </div>
                                                    </div>

                                                    <!-- NavyHeroCard (#111524) + ShuttlePillButton -->
                                                    <div class="rounded-[22px] bg-[#111524] p-4 text-white space-y-2.5">
                                                        <div class="flex justify-between text-[10px] text-[#C7CCDC]">
                                                            <span>Tagihan 11/2026</span>
                                                            <span>Jatuh tempo 10 Nov</span>
                                                        </div>
                                                        <div>
                                                            <p class="text-[23px] font-semibold leading-tight tabular-nums">Rp 1.500.000</p>
                                                            <p class="text-[10px] text-[#C7CCDC]">menunggu verifikasi</p>
                                                        </div>
                                                        <div class="flex items-center justify-between border-t border-white/15 pt-2 text-[10px]">
                                                            <span class="text-[#C7CCDC] truncate">BCA 8120449120 (Kostkus)</span>
                                                            <span class="font-semibold underline">Salin</span>
                                                        </div>
                                                        <div class="flex items-center justify-between rounded-full bg-white py-1.5 pl-3.5 pr-1.5 text-[11px] font-semibold text-[#111524]">
                                                            <span>Cek Status Verifikasi</span>
                                                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#111524] text-white text-xs">→</span>
                                                        </div>
                                                    </div>

                                                    <!-- Pengumuman Kost -->
                                                    <div class="rounded-[18px] border border-[#E7E9EF] bg-white p-3">
                                                        <p class="text-[11px] font-semibold text-[#111524]">Pengumuman Kost</p>
                                                        <p class="mt-0.5 text-[10px] font-medium text-[#555B6E]">Pembersihan tandon air Sabtu pukul 09:00 WIB.</p>
                                                    </div>

                                                    <!-- Paket di Pos Jaga -->
                                                    <div class="flex items-center justify-between rounded-[18px] border border-[#E7E9EF] bg-white px-3.5 py-2.5">
                                                        <div>
                                                            <p class="text-[11px] font-semibold text-[#111524]">1 Paket di Pos Jaga</p>
                                                            <p class="text-[10px] text-[#555B6E]">J&amp;T Express • Menunggu diambil</p>
                                                        </div>
                                                        <span class="rounded-full border border-[#111524] px-2.5 py-1 text-[10px] font-semibold">Lihat</span>
                                                    </div>

                                                    <!-- GroupedActionRow -->
                                                    <div class="divide-y divide-[#EDEFF5] overflow-hidden rounded-[18px] border border-[#E7E9EF] bg-white text-[11px]">
                                                        <div class="flex items-center justify-between px-3.5 py-2.5">
                                                            <div><p class="font-semibold">Lapor Kendala Kamar</p><p class="text-[10px] text-[#555B6E]">1 laporan diproses</p></div>
                                                            <span class="text-[#94A3B8]">›</span>
                                                        </div>
                                                        <div class="flex items-center justify-between px-3.5 py-2.5">
                                                            <div><p class="font-semibold">Inventaris Kamar A-101</p><p class="text-[10px] text-[#555B6E]">AC, Kasur, Lemari, Meja</p></div>
                                                            <span class="text-[#94A3B8]">›</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- KostkusBottomBar (4 Pill Dock) -->
                                                <div class="grid grid-cols-4 gap-1 rounded-full border border-[#E7E9EF] bg-white p-1 text-center text-[10px] shadow-[0_6px_18px_rgba(17,21,36,0.08)]">
                                                    <span class="rounded-full bg-[#111524] py-2 font-semibold text-white">Beranda</span>
                                                    <span class="py-2 font-medium text-[#555B6E]">Tagihan</span>
                                                    <span class="py-2 font-medium text-[#555B6E]">Kendala</span>
                                                    <span class="py-2 font-medium text-[#555B6E]">Layanan</span>
                                                </div>
                                            </div>

                                            <!-- ==========================================
                                                 SCREEN 2: PENGHUNI — TAGIHAN & TIMELINE STEPPER
                                            =========================================== -->
                                            <div class="reel-slide flex flex-col justify-between px-4 pb-2.5 pt-1">
                                                <div class="space-y-2.5">
                                                    <div class="flex items-center justify-between">
                                                        <div>
                                                            <p class="text-[10px] font-medium text-[#555B6E]">Kamar A-101, Lantai 1</p>
                                                            <p class="text-[17px] font-semibold tracking-tight text-[#111524]">Tagihan Sewa</p>
                                                        </div>
                                                        <span class="rounded-full bg-[#F2F4F8] px-2.5 py-1 text-[10px] font-semibold text-[#314C72]">Riwayat</span>
                                                    </div>

                                                    <!-- FilterPillRow -->
                                                    <div class="flex gap-1.5 overflow-hidden text-[10px] font-semibold">
                                                        <span class="rounded-full bg-[#111524] px-3 py-1 text-white">Semua</span>
                                                        <span class="rounded-full border border-[#E7E9EF] bg-white px-2.5 py-1 text-[#555B6E]">Menunggu</span>
                                                        <span class="rounded-full border border-[#E7E9EF] bg-white px-2.5 py-1 text-[#555B6E]">Lunas</span>
                                                    </div>

                                                    <!-- Payment Card 1 (Menunggu + StatusTimelineStepper) -->
                                                    <div class="rounded-[18px] border border-[#E7E9EF] bg-white p-3.5 space-y-2.5">
                                                        <div class="flex items-center justify-between">
                                                            <div class="flex items-center gap-2.5">
                                                                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#F2F4F8] text-[10px] font-bold text-[#111524]">11/26</span>
                                                                <div>
                                                                    <p class="text-[12px] font-semibold">November 2026</p>
                                                                    <p class="text-[10px] text-[#555B6E]">Jatuh tempo 10 Nov</p>
                                                                </div>
                                                            </div>
                                                            <span class="rounded-full bg-[#FFF4E8] px-2.5 py-0.5 text-[10px] font-semibold text-[#8F3F00]">menunggu</span>
                                                        </div>
                                                        <!-- 1:1 StatusTimelineStepper -->
                                                        <div class="flex items-center justify-between px-1 pt-0.5 text-[9px] font-semibold">
                                                            <span class="flex items-center gap-1 text-[#111524]"><span class="h-2 w-2 rounded-full bg-[#111524]"></span>Terbit</span>
                                                            <span class="h-[1.5px] flex-1 mx-1.5 bg-[#111524]"></span>
                                                            <span class="flex items-center gap-1 text-[#8F3F00]"><span class="h-2 w-2 rounded-full bg-[#8F3F00]"></span>Verifikasi</span>
                                                            <span class="h-[1.5px] flex-1 mx-1.5 bg-[#E7E9EF]"></span>
                                                            <span class="flex items-center gap-1 text-[#687086]"><span class="h-2 w-2 rounded-full border border-[#8B94AA]"></span>Lunas</span>
                                                        </div>
                                                        <div class="flex items-center justify-between border-t border-[#EDEFF5] pt-2">
                                                            <div>
                                                                <p class="text-[9px] text-[#555B6E]">Total Tagihan</p>
                                                                <p class="text-[14px] font-bold tabular-nums">Rp 1.500.000</p>
                                                            </div>
                                                            <span class="text-[10px] font-semibold text-[#314C72]">Bukti Terkirim ›</span>
                                                        </div>
                                                    </div>

                                                    <!-- Payment Card 2 (Lunas + Digital Receipt) -->
                                                    <div class="rounded-[18px] border border-[#E7E9EF] bg-white p-3.5 space-y-2.5">
                                                        <div class="flex items-center justify-between">
                                                            <div class="flex items-center gap-2.5">
                                                                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#F2F4F8] text-[10px] font-bold text-[#111524]">10/26</span>
                                                                <div>
                                                                    <p class="text-[12px] font-semibold">Oktober 2026</p>
                                                                    <p class="text-[10px] text-[#555B6E]">Dibayar 08 Okt</p>
                                                                </div>
                                                            </div>
                                                            <span class="rounded-full bg-[#EAF6EF] px-2.5 py-0.5 text-[10px] font-semibold text-[#0E6435]">lunas</span>
                                                        </div>
                                                        <div class="flex items-center justify-between px-1 pt-0.5 text-[9px] font-semibold">
                                                            <span class="flex items-center gap-1 text-[#0E6435]"><span class="h-2 w-2 rounded-full bg-[#0E6435]"></span>Terbit</span>
                                                            <span class="h-[1.5px] flex-1 mx-1.5 bg-[#0E6435]"></span>
                                                            <span class="flex items-center gap-1 text-[#0E6435]"><span class="h-2 w-2 rounded-full bg-[#0E6435]"></span>Verifikasi</span>
                                                            <span class="h-[1.5px] flex-1 mx-1.5 bg-[#0E6435]"></span>
                                                            <span class="flex items-center gap-1 text-[#0E6435]"><span class="h-2 w-2 rounded-full bg-[#0E6435]"></span>Lunas</span>
                                                        </div>
                                                        <div class="flex items-center justify-between border-t border-[#EDEFF5] pt-2">
                                                            <div>
                                                                <p class="text-[9px] text-[#555B6E]">Kwitansi #INV-202610</p>
                                                                <p class="text-[14px] font-bold tabular-nums">Rp 1.500.000</p>
                                                            </div>
                                                            <span class="rounded-full bg-[#111524] px-2.5 py-1 text-[10px] font-semibold text-white">Kwitansi PNG</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="grid grid-cols-4 gap-1 rounded-full border border-[#E7E9EF] bg-white p-1 text-center text-[10px] shadow-[0_6px_18px_rgba(17,21,36,0.08)]">
                                                    <span class="py-2 font-medium text-[#555B6E]">Beranda</span>
                                                    <span class="rounded-full bg-[#111524] py-2 font-semibold text-white">Tagihan</span>
                                                    <span class="py-2 font-medium text-[#555B6E]">Kendala</span>
                                                    <span class="py-2 font-medium text-[#555B6E]">Layanan</span>
                                                </div>
                                            </div>

                                            <!-- ==========================================
                                                 SCREEN 3: PENGELOLA — RINGKASAN & MATRIKS KAMAR (1:1 Android)
                                            =========================================== -->
                                            <div class="reel-slide flex flex-col justify-between px-4 pb-2.5 pt-1">
                                                <div class="space-y-2.5">
                                                    <div class="flex items-center justify-between">
                                                        <div>
                                                            <p class="text-[10px] font-medium text-[#555B6E]">Pengelola (Admin Kostkus)</p>
                                                            <p class="text-[17px] font-semibold tracking-tight text-[#111524]">Kostkus Pusat</p>
                                                        </div>
                                                        <div class="flex items-center gap-1.5">
                                                            <span class="flex h-8 w-8 items-center justify-center rounded-full border border-[#E7E9EF] bg-white text-[#111524]">
                                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                            </span>
                                                            <span class="flex h-8 w-8 items-center justify-center rounded-full border border-[#E7E9EF] bg-white text-[#111524]">
                                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                                            </span>
                                                        </div>
                                                    </div>

                                                    <div class="flex items-center justify-between text-[10px]">
                                                        <span class="font-medium text-[#555B6E]">Okupansi Kamar</span>
                                                        <span class="font-semibold text-[#111524]">5 / 6 kamar terisi</span>
                                                    </div>

                                                    <!-- Pengelola NavyHeroCard -->
                                                    <div class="rounded-[22px] bg-[#111524] p-4 text-white space-y-2.5">
                                                        <div class="flex justify-between text-[10px] text-[#C7CCDC]">
                                                            <span>Penerimaan 11/2026</span>
                                                            <span>Target Rp 9.000.000</span>
                                                        </div>
                                                        <div>
                                                            <p class="text-[22px] font-semibold leading-tight tabular-nums">Rp 7.500.000</p>
                                                            <p class="text-[10px] text-[#C7CCDC]">2 bukti transfer menunggu verifikasi</p>
                                                        </div>
                                                        <div class="flex items-center justify-between rounded-full bg-white py-1.5 pl-3.5 pr-1.5 text-[11px] font-semibold text-[#111524]">
                                                            <span>Periksa Bukti Transfer (2)</span>
                                                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#111524] text-white text-xs">→</span>
                                                        </div>
                                                    </div>

                                                    <!-- 1:1 Daftar Kamar Matrix (with Dashed Vacant Tile!) -->
                                                    <div class="rounded-[18px] border border-[#E7E9EF] bg-white p-3 space-y-2.5">
                                                        <div class="flex items-center justify-between">
                                                            <span class="text-[12px] font-semibold text-[#111524]">Daftar Kamar</span>
                                                            <div class="flex rounded-full bg-[#F2F4F8] p-0.5 text-[9px] font-semibold">
                                                                <span class="rounded-full bg-white px-2 py-0.5 text-[#111524] shadow-2xs">Semua</span>
                                                                <span class="px-2 py-0.5 text-[#555B6E]">Kosong (1)</span>
                                                            </div>
                                                        </div>
                                                        <div class="grid grid-cols-3 gap-1.5 text-[10px]">
                                                            <div class="rounded-xl border border-[#E7E9EF] bg-[#F8F9FB] p-2">
                                                                <p class="font-bold text-[#111524]">A-101</p>
                                                                <p class="text-[9px] text-[#0E6435] font-medium">Terisi</p>
                                                            </div>
                                                            <div class="rounded-xl border border-[#E7E9EF] bg-[#F8F9FB] p-2">
                                                                <p class="font-bold text-[#111524]">A-102</p>
                                                                <p class="text-[9px] text-[#0E6435] font-medium">Terisi</p>
                                                            </div>
                                                            <div class="rounded-xl border border-[#E7E9EF] bg-[#F8F9FB] p-2">
                                                                <p class="font-bold text-[#111524]">A-103</p>
                                                                <p class="text-[9px] text-[#0E6435] font-medium">Terisi</p>
                                                            </div>
                                                            <div class="rounded-xl border border-[#E7E9EF] bg-[#F8F9FB] p-2">
                                                                <p class="font-bold text-[#111524]">B-201</p>
                                                                <p class="text-[9px] text-[#0E6435] font-medium">Terisi</p>
                                                            </div>
                                                            <div class="rounded-xl border border-[#E7E9EF] bg-[#F8F9FB] p-2">
                                                                <p class="font-bold text-[#111524]">B-202</p>
                                                                <p class="text-[9px] text-[#0E6435] font-medium">Terisi</p>
                                                            </div>
                                                            <!-- Exact VacantDashStroke (#7E88A2) Dashed Tile -->
                                                            <div class="rounded-xl border border-dashed border-[#7E88A2] bg-white p-2">
                                                                <p class="font-bold text-[#111524]">B-203</p>
                                                                <p class="text-[9px] text-[#555B6E] font-medium">Kosong</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- 5-Tab Pengelola KostkusBottomBar -->
                                                <div class="grid grid-cols-5 gap-0.5 rounded-full border border-[#E7E9EF] bg-white p-1 text-center text-[9px] shadow-[0_6px_18px_rgba(17,21,36,0.08)]">
                                                    <span class="rounded-full bg-[#111524] py-2 font-semibold text-white">Ringkas</span>
                                                    <span class="py-2 font-medium text-[#555B6E]">Kamar</span>
                                                    <span class="py-2 font-medium text-[#555B6E]">Huni</span>
                                                    <span class="py-2 font-medium text-[#555B6E]">Kas</span>
                                                    <span class="py-2 font-medium text-[#555B6E]">Ops</span>
                                                </div>
                                            </div>

                                            <!-- ==========================================
                                                 SCREEN 4: PENGELOLA — KEUANGAN, LABA BERSIH & VERIFIKASI
                                            =========================================== -->
                                            <div class="reel-slide flex flex-col justify-between px-4 pb-2.5 pt-1">
                                                <div class="space-y-2.5">
                                                    <div class="flex items-center justify-between">
                                                        <div>
                                                            <p class="text-[10px] font-medium text-[#555B6E]">Kostkus Pusat</p>
                                                            <p class="text-[17px] font-semibold tracking-tight text-[#111524]">Keuangan &amp; Kas</p>
                                                        </div>
                                                        <span class="rounded-full border border-[#111524] px-2.5 py-1 text-[9px] font-semibold text-[#111524]">Ekspor CSV</span>
                                                    </div>

                                                    <!-- SegmentedPillSwitch -->
                                                    <div class="grid grid-cols-2 rounded-full bg-[#F2F4F8] p-1 text-center text-[10px] font-semibold">
                                                        <span class="rounded-full bg-white py-1 text-[#111524] shadow-2xs">Verifikasi (2)</span>
                                                        <span class="py-1 text-[#555B6E]">Pengeluaran &amp; Laba</span>
                                                    </div>

                                                    <!-- Net Income Card (PengelolaFinanceExtras.kt) -->
                                                    <div class="rounded-[18px] border border-[#E7E9EF] bg-white p-3.5 space-y-2">
                                                        <div class="flex justify-between text-[10px]">
                                                            <span class="text-[#555B6E]">Pemasukan Lunas</span>
                                                            <span class="font-semibold text-[#0E6435] tabular-nums">+Rp 7.500.000</span>
                                                        </div>
                                                        <div class="flex justify-between text-[10px]">
                                                            <span class="text-[#555B6E]">Beban Listrik &amp; Air</span>
                                                            <span class="font-semibold text-[#A81910] tabular-nums">-Rp 850.000</span>
                                                        </div>
                                                        <div class="flex items-center justify-between border-t border-[#EDEFF5] pt-2">
                                                            <span class="text-[11px] font-semibold text-[#111524]">Laba Bersih Bulan Ini</span>
                                                            <span class="text-[15px] font-bold text-[#111524] tabular-nums">Rp 6.650.000</span>
                                                        </div>
                                                    </div>

                                                    <!-- Verification Queue Item -->
                                                    <div class="rounded-[18px] border border-[#E7E9EF] bg-white p-3.5 space-y-2.5">
                                                        <div class="flex items-center justify-between">
                                                            <div>
                                                                <p class="text-[12px] font-semibold text-[#111524]">Siti Rahmawati • A-101</p>
                                                                <p class="text-[10px] text-[#555B6E]">Bukti BCA • Rp 1.500.000</p>
                                                            </div>
                                                            <span class="rounded-full bg-[#FFF4E8] px-2 py-0.5 text-[9px] font-semibold text-[#8F3F00]">menunggu</span>
                                                        </div>
                                                        <div class="flex items-center justify-between rounded-xl bg-[#F8F9FB] border border-[#E7E9EF] px-3 py-2 text-[10px]">
                                                            <span class="inline-flex items-center gap-1.5 font-medium text-[#314C72]">
                                                                <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                                                <span>struk-transfer-bca.jpg</span>
                                                            </span>
                                                            <span class="font-semibold underline">Pratinjau</span>
                                                        </div>
                                                        <div class="grid grid-cols-2 gap-2 pt-0.5 text-[10px] font-semibold">
                                                            <span class="rounded-full border border-[#D8DCE6] py-1.5 text-center text-[#A81910]">Tolak</span>
                                                            <span class="rounded-full bg-[#111524] py-1.5 text-center text-white">Setujui Lunas</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="grid grid-cols-5 gap-0.5 rounded-full border border-[#E7E9EF] bg-white p-1 text-center text-[9px] shadow-[0_6px_18px_rgba(17,21,36,0.08)]">
                                                    <span class="py-2 font-medium text-[#555B6E]">Ringkas</span>
                                                    <span class="py-2 font-medium text-[#555B6E]">Kamar</span>
                                                    <span class="py-2 font-medium text-[#555B6E]">Huni</span>
                                                    <span class="rounded-full bg-[#111524] py-2 font-semibold text-white">Kas</span>
                                                    <span class="py-2 font-medium text-[#555B6E]">Ops</span>
                                                </div>
                                            </div>

                                            <!-- ==========================================
                                                 SCREEN 5: PENGHUNI — KENDALA, PAKET & CCTV
                                            =========================================== -->
                                            <div class="reel-slide flex flex-col justify-between px-4 pb-2.5 pt-1">
                                                <div class="space-y-2.5">
                                                    <div class="flex items-center justify-between">
                                                        <div>
                                                            <p class="text-[10px] font-medium text-[#555B6E]">Kamar A-101, Lantai 1</p>
                                                            <p class="text-[17px] font-semibold tracking-tight text-[#111524]">Kendala &amp; Layanan</p>
                                                        </div>
                                                        <span class="rounded-full bg-[#111524] px-2.5 py-1 text-[10px] font-semibold text-white">+ Lapor</span>
                                                    </div>

                                                    <div class="grid grid-cols-2 rounded-full bg-[#F2F4F8] p-1 text-center text-[10px] font-semibold">
                                                        <span class="rounded-full bg-white py-1 text-[#111524] shadow-2xs">Kendala Kamar</span>
                                                        <span class="py-1 text-[#555B6E]">Paket &amp; CCTV</span>
                                                    </div>

                                                    <!-- Active Complaint Card -->
                                                    <div class="rounded-[18px] border border-[#E7E9EF] bg-white p-3.5 space-y-2.5">
                                                        <div class="flex items-center justify-between">
                                                            <div>
                                                                <p class="text-[12px] font-semibold text-[#111524]">AC Kurang Dingin</p>
                                                                <p class="text-[10px] text-[#555B6E]">Kategori: Pendingin Ruangan</p>
                                                            </div>
                                                            <span class="rounded-full bg-[#FFF4E8] px-2.5 py-0.5 text-[10px] font-semibold text-[#8F3F00]">diproses</span>
                                                        </div>
                                                        <div class="flex items-center justify-between px-1 text-[9px] font-semibold">
                                                            <span class="flex items-center gap-1 text-[#111524]"><span class="h-2 w-2 rounded-full bg-[#111524]"></span>Dilaporkan</span>
                                                            <span class="h-[1.5px] flex-1 mx-1.5 bg-[#111524]"></span>
                                                            <span class="flex items-center gap-1 text-[#8F3F00]"><span class="h-2 w-2 rounded-full bg-[#8F3F00]"></span>Diproses</span>
                                                            <span class="h-[1.5px] flex-1 mx-1.5 bg-[#E7E9EF]"></span>
                                                            <span class="flex items-center gap-1 text-[#687086]"><span class="h-2 w-2 rounded-full border border-[#8B94AA]"></span>Selesai</span>
                                                        </div>
                                                        <p class="rounded-xl bg-[#F8F9FB] px-3 py-2 text-[10px] text-[#555B6E]">
                                                            Teknisi dijadwalkan datang hari ini pukul 14:00 WIB.
                                                        </p>
                                                    </div>

                                                    <!-- Package Reception Card -->
                                                    <div class="rounded-[18px] border border-[#E7E9EF] bg-white p-3.5 space-y-2">
                                                        <div class="flex items-center justify-between">
                                                            <div>
                                                                <p class="text-[12px] font-semibold text-[#111524]">Paket J&amp;T Express</p>
                                                                <p class="text-[10px] text-[#555B6E]">Tiba 10:25 WIB • Rak Pos A</p>
                                                            </div>
                                                            <span class="rounded-full bg-[#EAF6EF] px-2 py-0.5 text-[9px] font-semibold text-[#0E6435]">siap ambil</span>
                                                        </div>
                                                        <div class="rounded-full bg-[#111524] py-1.5 text-center text-[10px] font-semibold text-white">
                                                            Konfirmasi Paket Diambil
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="grid grid-cols-4 gap-1 rounded-full border border-[#E7E9EF] bg-white p-1 text-center text-[10px] shadow-[0_6px_18px_rgba(17,21,36,0.08)]">
                                                    <span class="py-2 font-medium text-[#555B6E]">Beranda</span>
                                                    <span class="py-2 font-medium text-[#555B6E]">Tagihan</span>
                                                    <span class="rounded-full bg-[#111524] py-2 font-semibold text-white">Kendala</span>
                                                    <span class="py-2 font-medium text-[#555B6E]">Layanan</span>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <!-- iOS Home Indicator -->
                                    <div class="flex h-4 shrink-0 items-center justify-center bg-[#F8F9FB]">
                                        <div class="h-1 w-28 rounded-full bg-[#111524]/25"></div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- Video Reel Caption & Interactive Screen Pills Under iPhone Frame -->
                        <div class="mt-4 flex flex-wrap items-center justify-center gap-1.5">
                            <button type="button" onclick="toggleReelPlay()" id="reelPlayBtn" aria-label="Jeda atau Putar Slideshow" class="inline-flex h-7 w-7 items-center justify-center rounded-full border border-[#181E4B]/15 bg-white text-[#181E4B] shadow-2xs hover:bg-[#181E4B] hover:text-white transition cursor-pointer">
                                <span id="reelPauseIcon" class="text-[10px] font-bold">❚❚</span>
                                <span id="reelPlayIcon" class="hidden text-[10px] font-bold">▶</span>
                            </button>
                            <button type="button" onclick="goReel(0)" id="reelChip-0" class="rounded-full bg-[#181E4B] px-3 py-1 font-jakarta text-[11px] font-semibold text-white transition cursor-pointer">Beranda</button>
                            <button type="button" onclick="goReel(1)" id="reelChip-1" class="rounded-full bg-white/90 border border-[#181E4B]/12 px-3 py-1 font-jakarta text-[11px] font-medium text-[#5E6282] hover:text-[#181E4B] transition cursor-pointer">Tagihan</button>
                            <button type="button" onclick="goReel(2)" id="reelChip-2" class="rounded-full bg-white/90 border border-[#181E4B]/12 px-3 py-1 font-jakarta text-[11px] font-medium text-[#5E6282] hover:text-[#181E4B] transition cursor-pointer">Pengelola</button>
                            <button type="button" onclick="goReel(3)" id="reelChip-3" class="rounded-full bg-white/90 border border-[#181E4B]/12 px-3 py-1 font-jakarta text-[11px] font-medium text-[#5E6282] hover:text-[#181E4B] transition cursor-pointer">Kas &amp; Laba</button>
                            <button type="button" onclick="goReel(4)" id="reelChip-4" class="rounded-full bg-white/90 border border-[#181E4B]/12 px-3 py-1 font-jakarta text-[11px] font-medium text-[#5E6282] hover:text-[#181E4B] transition cursor-pointer">Layanan</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================================
             3. SERVICES / FITUR UTAMA (Reference Services 4-Card Section)
        ========================================================== -->
        <section id="fitur" class="relative mx-auto max-w-[1200px] px-6 py-20 lg:py-24">

            <!-- Exact Top-Right Decorative Plus Grid (+ in #E5E5E5 with #FF7152 & #6246E5 accents) -->
            <div aria-hidden="true" class="pointer-events-none hidden lg:grid grid-cols-5 gap-x-6 gap-y-4 absolute right-6 top-12 text-[20px] font-normal leading-none select-none">
                <span class="text-[#FF7152]">+</span><span class="text-[#E5E5E5]">+</span><span class="text-[#E5E5E5]">+</span><span class="text-[#E5E5E5]">+</span><span class="text-[#E5E5E5]">+</span>
                <span class="text-[#E5E5E5]">+</span><span class="text-[#E5E5E5]">+</span><span class="text-[#E5E5E5]">+</span><span class="text-[#E5E5E5]">+</span><span class="text-[#E5E5E5]">+</span>
                <span class="text-[#E5E5E5]">+</span><span class="text-[#E5E5E5]">+</span><span class="text-[#6246E5]">+</span><span class="text-[#E5E5E5]">+</span><span class="text-[#E5E5E5]">+</span>
                <span></span><span class="text-[#E5E5E5]">+</span><span class="text-[#E5E5E5]">+</span><span class="text-[#E5E5E5]">+</span><span class="text-[#E5E5E5]">+</span>
                <span></span><span></span><span class="text-[#E5E5E5]">+</span><span class="text-[#E5E5E5]">+</span><span class="text-[#E5E5E5]">+</span>
            </div>

            <!-- Centered Header -->
            <div class="text-center">
                <p class="text-[17px] sm:text-[18px] font-semibold uppercase tracking-[0.06em] text-[#5E6282]">
                    FITUR UNGGULAN
                </p>
                <h2 class="mt-2.5 font-volkhov text-[34px] sm:text-[46px] lg:text-[50px] font-bold leading-[1.2] text-[#14183E]">
                    Semua Operasional Dalam Satu Sistem
                </h2>
            </div>

            <!-- 4 Jadoo Category Cards -->
            <div class="mt-14 lg:mt-16 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4 lg:gap-7">

                <!-- Card 1: Manajemen Kamar & Kontrak -->
                <div class="group relative pt-2">
                    <div class="jadoo-shadow-hover relative z-10 flex h-full flex-col items-center rounded-[36px] px-7 py-10 text-center">
                        <div class="relative mb-7 flex h-[78px] w-[86px] items-center justify-center">
                            <div class="absolute right-1 bottom-1 h-[49px] w-[50px] rounded-tl-[18px] rounded-tr-[5px] rounded-br-[10px] rounded-bl-[5px] bg-[#FFF1DA] rotate-180"></div>
                            <svg class="relative z-10 h-14 w-14 text-[#181E4B]" viewBox="0 0 56 56" fill="none">
                                <rect x="8" y="10" width="28" height="38" rx="4" stroke="#181E4B" stroke-width="2.6" fill="white"/>
                                <path d="M15 19H29M15 26H25" stroke="#029BC5" stroke-width="2.6" stroke-linecap="round"/>
                                <circle cx="38" cy="36" r="9" fill="#DF6951"/>
                                <path d="M35 36L37.2 38.2L41.5 33.8" stroke="white" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <h3 class="font-opensans text-[20px] font-semibold text-[#1E1D4C]">Kamar &amp; Kontrak</h3>
                        <p class="mt-3.5 max-w-[195px] text-[15px] font-medium leading-[26px] text-[#5E6282]">
                            Kelola ketersediaan unit, tarif sewa, riwayat penghuni, dan validasi check-out bebas tunggakan.
                        </p>
                    </div>
                </div>

                <!-- Card 2 (FEATURED ACTIVE CARD): Tagihan & Verifikasi Kas + Peeking #DF6951 Shape -->
                <div class="group relative pt-2">
                    <!-- Signature Jadoo #DF6951 100x100 Bottom-Left Peeking Accent -->
                    <div aria-hidden="true" class="pointer-events-none absolute -bottom-6 -left-6 h-[100px] w-[100px] rounded-tl-[30px] rounded-br-[10px] bg-[#DF6951] transition-transform duration-300 group-hover:-translate-x-1 group-hover:translate-y-1"></div>

                    <div class="jadoo-shadow relative z-10 flex h-full flex-col items-center rounded-[36px] bg-white px-7 py-10 text-center transition-transform duration-300 group-hover:-translate-y-1.5">
                        <div class="relative mb-7 flex h-[78px] w-[86px] items-center justify-center">
                            <div class="absolute left-3 top-2 h-[49px] w-[50px] rounded-tl-[18px] rounded-tr-[5px] rounded-br-[10px] rounded-bl-[5px] bg-[#FFF1DA]"></div>
                            <svg class="relative z-10 h-14 w-14" viewBox="0 0 56 56" fill="none">
                                <rect x="7" y="14" width="42" height="28" rx="6" fill="#029BC5"/>
                                <rect x="7" y="21" width="42" height="6" fill="#181E4B"/>
                                <circle cx="39" cy="33" r="4" fill="#F1A501"/>
                                <circle cx="33" cy="33" r="4" fill="#FFF1DA" fill-opacity="0.85"/>
                            </svg>
                        </div>
                        <h3 class="font-opensans text-[20px] font-semibold text-[#1E1D4C]">Tagihan &amp; Kas Bersih</h3>
                        <p class="mt-3.5 max-w-[195px] text-[15px] font-medium leading-[26px] text-[#5E6282]">
                            Unggah bukti transfer dari HP, verifikasi satu klik, catat beban biaya, dan ekspor laporan CSV.
                        </p>
                    </div>
                </div>

                <!-- Card 3: Kendala & Paket Titipan -->
                <div class="group relative pt-2">
                    <div class="jadoo-shadow-hover relative z-10 flex h-full flex-col items-center rounded-[36px] px-7 py-10 text-center">
                        <div class="relative mb-7 flex h-[78px] w-[86px] items-center justify-center">
                            <div class="absolute right-2 top-1 h-[49px] w-[50px] rounded-tl-[18px] rounded-tr-[5px] rounded-br-[10px] rounded-bl-[5px] bg-[#FFF1DA]"></div>
                            <svg class="relative z-10 h-14 w-14" viewBox="0 0 56 56" fill="none">
                                <path d="M28 9L46 18V38L28 47L10 38V18L28 9Z" fill="white" stroke="#181E4B" stroke-width="2.6" stroke-linejoin="round"/>
                                <path d="M10 18L28 27L46 18M28 27V47" stroke="#181E4B" stroke-width="2.4" stroke-linejoin="round"/>
                                <path d="M19 13.5L37 22.5" stroke="#DF6951" stroke-width="2.6" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <h3 class="font-opensans text-[20px] font-semibold text-[#1E1D4C]">Kendala &amp; Paket</h3>
                        <p class="mt-3.5 max-w-[195px] text-[15px] font-medium leading-[26px] text-[#5E6282]">
                            Lacak tiket perbaikan fasilitas kamar beserta foto dan notifikasi penerimaan paket kurir.
                        </p>
                    </div>
                </div>

                <!-- Card 4: Pengumuman & Akses CCTV -->
                <div class="group relative pt-2">
                    <div class="jadoo-shadow-hover relative z-10 flex h-full flex-col items-center rounded-[36px] px-7 py-10 text-center">
                        <div class="relative mb-7 flex h-[78px] w-[86px] items-center justify-center">
                            <div class="absolute right-1 bottom-1 h-[49px] w-[50px] rounded-tl-[18px] rounded-tr-[5px] rounded-br-[10px] rounded-bl-[5px] bg-[#FFF1DA]"></div>
                            <svg class="relative z-10 h-14 w-14" viewBox="0 0 56 56" fill="none">
                                <circle cx="28" cy="28" r="10" stroke="#181E4B" stroke-width="2.6" fill="white"/>
                                <circle cx="28" cy="28" r="4" fill="#6246E5"/>
                                <path d="M28 11V15M28 41V45M11 28H15M41 28H45M16 16L19 19M37 37L40 40M40 16L37 19M19 37L16 40" stroke="#F1A501" stroke-width="2.6" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <h3 class="font-opensans text-[20px] font-semibold text-[#1E1D4C]">Info Kost &amp; Keamanan</h3>
                        <p class="mt-3.5 max-w-[195px] text-[15px] font-medium leading-[26px] text-[#5E6282]">
                            Siarkan pengumuman penting, jadwal perawatan, kontak darurat, dan pantauan kamera area umum.
                        </p>
                    </div>
                </div>

            </div>
        </section>

        <!-- =========================================================
             4. PLATFORM SHOWCASE (Reference Top Destinations 3 Tall Cards)
        ========================================================== -->
        <section id="platform" class="relative mx-auto max-w-[1200px] px-6 py-20 lg:py-24">

            <div class="text-center">
                <p class="text-[17px] sm:text-[18px] font-semibold text-[#5E6282]">
                    Platform Terpadu
                </p>
                <h2 class="mt-2 font-volkhov text-[34px] sm:text-[46px] lg:text-[50px] font-bold leading-[1.2] text-[#14183E]">
                    Tersedia di Web, iPhone &amp; Android
                </h2>
            </div>

            <div class="relative mx-auto mt-14 lg:mt-16 grid max-w-[1040px] grid-cols-1 gap-9 md:grid-cols-3">

                <!-- Decorative Right Spring Swirl SVG (Reference Decore behind 3rd Destination Card) -->
                <svg aria-hidden="true" class="pointer-events-none hidden xl:block absolute -right-14 bottom-8 h-[252px] w-[96px] -z-10" viewBox="0 0 96 252" fill="none">
                    <path d="M12 10C65 10 88 45 44 72C6 95 28 132 66 118C96 107 88 158 46 176C12 191 34 234 84 242" stroke="#84829A" stroke-opacity="0.32" stroke-width="1.5" stroke-linecap="round"/>
                    <path d="M4 26C57 26 80 61 36 88C-2 111 20 148 58 134C88 123 80 174 38 192" stroke="#84829A" stroke-opacity="0.22" stroke-width="1.5" stroke-linecap="round"/>
                </svg>

                <!-- Card 1: Dashboard Web Pengelola (1:1 Jadoo Destination Card Anatomy) -->
                <a href="{{ route('demo') }}" class="group jadoo-shadow flex flex-col overflow-hidden rounded-[24px] bg-white transition-transform duration-300 hover:-translate-y-1.5">
                    <div class="h-[327px] w-full overflow-hidden">
                        <img src="/images/landing/platform-web-v2.jpg" alt="Dashboard Web Pengelola Kostkus di laptop" loading="lazy" class="h-full w-full object-cover object-[center_62%] transition-transform duration-500 group-hover:scale-[1.04]">
                    </div>
                    <div class="flex h-[130px] flex-col justify-between bg-white px-5 py-6">
                        <div class="flex items-center justify-between text-[18px] font-medium leading-[1.25] text-[#5E6282]">
                            <span>Web Pengelola</span>
                            <span>Desktop</span>
                        </div>
                        <div class="flex items-center gap-3.5 text-[16px] font-medium leading-[1.25] text-[#5E6282] group-hover:text-[#14183E] transition-colors">
                            <svg class="h-[18px] w-[18px] shrink-0 text-[#080809]" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M17.8 2.2a.75.75 0 00-.82-.16L2.48 8.08a.75.75 0 00.06 1.4l6.28 2.09 2.09 6.28a.75.75 0 001.4.06l6.04-14.5a.75.75 0 00-.55-.99z"/>
                            </svg>
                            <span>Coba Demo Dashboard</span>
                        </div>
                    </div>
                </a>

                <!-- Card 2: Portal & Simulator iPhone Penghuni -->
                <a href="{{ route('demo', ['mode' => 'iphone']) }}" class="group jadoo-shadow flex flex-col overflow-hidden rounded-[24px] bg-white transition-transform duration-300 hover:-translate-y-1.5">
                    <div class="h-[327px] w-full overflow-hidden">
                        <img src="/images/landing/platform-iphone-v2.jpg" alt="Aplikasi Penghuni Kostkus di layar iPhone" loading="lazy" class="h-full w-full object-cover object-[center_58%] transition-transform duration-500 group-hover:scale-[1.04]">
                    </div>
                    <div class="flex h-[130px] flex-col justify-between bg-white px-5 py-6">
                        <div class="flex items-center justify-between text-[18px] font-medium leading-[1.25] text-[#5E6282]">
                            <span>Portal iPhone</span>
                            <span>Penghuni</span>
                        </div>
                        <div class="flex items-center gap-3.5 text-[16px] font-medium leading-[1.25] text-[#5E6282] group-hover:text-[#14183E] transition-colors">
                            <svg class="h-[18px] w-[18px] shrink-0 text-[#080809]" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M17.8 2.2a.75.75 0 00-.82-.16L2.48 8.08a.75.75 0 00.06 1.4l6.28 2.09 2.09 6.28a.75.75 0 001.4.06l6.04-14.5a.75.75 0 00-.55-.99z"/>
                            </svg>
                            <span>Buka Simulator iPhone</span>
                        </div>
                    </div>
                </a>

                <!-- Card 3: Aplikasi Android & Dokumentasi Sistem -->
                <a href="{{ route('docs') }}" class="group jadoo-shadow flex flex-col overflow-hidden rounded-[24px] bg-white transition-transform duration-300 hover:-translate-y-1.5">
                    <div class="h-[327px] w-full overflow-hidden">
                        <img src="/images/landing/platform-android-v2.jpg" alt="Aplikasi Android Native Kostkus di tangan pengelola" loading="lazy" class="h-full w-full object-cover object-[center_58%] transition-transform duration-500 group-hover:scale-[1.04]">
                    </div>
                    <div class="flex h-[130px] flex-col justify-between bg-white px-5 py-6">
                        <div class="flex items-center justify-between text-[18px] font-medium leading-[1.25] text-[#5E6282]">
                            <span>Aplikasi Android</span>
                            <span>APK &amp; API</span>
                        </div>
                        <div class="flex items-center gap-3.5 text-[16px] font-medium leading-[1.25] text-[#5E6282] group-hover:text-[#14183E] transition-colors">
                            <svg class="h-[18px] w-[18px] shrink-0 text-[#080809]" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M17.8 2.2a.75.75 0 00-.82-.16L2.48 8.08a.75.75 0 00.06 1.4l6.28 2.09 2.09 6.28a.75.75 0 001.4.06l6.04-14.5a.75.75 0 00-.55-.99z"/>
                            </svg>
                            <span>Baca Dokumentasi</span>
                        </div>
                    </div>
                </a>

            </div>
        </section>

        <!-- =========================================================
             5. CARA KERJA — INTERACTIVE EDITORIAL STEPPER (ZERO OVERLAP)
        ========================================================== -->
        <section id="cara-kerja" class="relative mx-auto max-w-[1200px] px-6 py-20 lg:py-28">
            <div class="grid grid-cols-1 items-center gap-14 lg:grid-cols-12 lg:gap-16">

                <!-- Left: Heading + 3 Clean Interactive Steps -->
                <div class="lg:col-span-6">
                    <p class="text-[17px] font-semibold uppercase tracking-[0.06em] text-[#5E6282]">
                        Cara Kerja
                    </p>
                    <h2 class="mt-2.5 font-volkhov text-[34px] sm:text-[44px] lg:text-[48px] font-bold leading-[1.18] text-[#14183E]">
                        Dari Kamar Kosong Hingga Laba Bersih.
                    </h2>

                    <div class="mt-9 space-y-3">
                        <!-- Step 01 -->
                        <button type="button" onclick="setWorkStep(0)" id="workBtn-0" class="w-full text-left rounded-[20px] bg-white p-5 border-l-4 border-[#DF6951] jadoo-shadow transition-all cursor-pointer">
                            <div class="flex items-start gap-4">
                                <span id="workNum-0" class="font-volkhov text-[24px] font-bold leading-none text-[#DF6951] pt-0.5">01</span>
                                <div>
                                    <h3 class="font-jakarta text-[17px] font-bold text-[#181E4B]">Atur Unit Kamar &amp; Kontrak</h3>
                                    <p class="mt-1 text-[14.5px] leading-[23px] text-[#5E6282]">
                                        Tetapkan nomor unit, harga sewa, serta masa huni penghuni baru dalam satu daftar terstruktur.
                                    </p>
                                </div>
                            </div>
                        </button>

                        <!-- Step 02 -->
                        <button type="button" onclick="setWorkStep(1)" id="workBtn-1" class="w-full text-left rounded-[20px] bg-transparent p-5 border-l-4 border-transparent hover:bg-white/70 transition-all cursor-pointer">
                            <div class="flex items-start gap-4">
                                <span id="workNum-1" class="font-volkhov text-[24px] font-bold leading-none text-[#84829A] pt-0.5">02</span>
                                <div>
                                    <h3 class="font-jakarta text-[17px] font-bold text-[#181E4B]">Penghuni Unggah Bukti Bayar</h3>
                                    <p class="mt-1 text-[14.5px] leading-[23px] text-[#5E6282]">
                                        Tagihan bulanan tampil otomatis di HP penghuni lengkap dengan nomor rekening dan unggah foto struk.
                                    </p>
                                </div>
                            </div>
                        </button>

                        <!-- Step 03 -->
                        <button type="button" onclick="setWorkStep(2)" id="workBtn-2" class="w-full text-left rounded-[20px] bg-transparent p-5 border-l-4 border-transparent hover:bg-white/70 transition-all cursor-pointer">
                            <div class="flex items-start gap-4">
                                <span id="workNum-2" class="font-volkhov text-[24px] font-bold leading-none text-[#84829A] pt-0.5">03</span>
                                <div>
                                    <h3 class="font-jakarta text-[17px] font-bold text-[#181E4B]">Verifikasi 1-Klik &amp; Laba Bersih</h3>
                                    <p class="mt-1 text-[14.5px] leading-[23px] text-[#5E6282]">
                                        Sekali setujui pembayaran, kwitansi digital terbit dan laporan kas bersih bulan berjalan langsung diperbarui.
                                    </p>
                                </div>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Right: Clean Editorial Stage (No Overlapping Collisions, No Travel/Wishlist Icons) -->
                <div class="lg:col-span-6 relative">

                    <!-- Subtle Warm Cream Backdrop & Terracotta Corner Accent -->
                    <div aria-hidden="true" class="pointer-events-none absolute -inset-4 rounded-[36px] bg-[#FFF1DA]/55 -z-10"></div>
                    <div aria-hidden="true" class="pointer-events-none hidden sm:block absolute -bottom-5 -left-5 h-[84px] w-[84px] rounded-tl-[26px] rounded-br-[10px] bg-[#DF6951] -z-10"></div>

                    <div class="jadoo-shadow rounded-[28px] border border-[#181E4B]/8 bg-white overflow-hidden">
                        <!-- Top Architectural Photo Strip (Clean, Zero Text Overlays) -->
                        <div class="h-[195px] w-full overflow-hidden">
                            <img src="/images/landing/kost-building.jpg" alt="Kostkus Pusat" loading="lazy" class="h-full w-full object-cover object-center">
                        </div>

                        <!-- Dynamic Step Panel Content -->
                        <div class="p-6 sm:p-7">

                            <!-- Panel 0: Unit Kamar & Kontrak -->
                            <div id="workPanel-0" class="space-y-4">
                                <div class="flex items-center justify-between border-b border-slate-100 pb-3.5">
                                    <div>
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#DF6951]">Langkah 01</p>
                                        <h3 class="font-jakarta text-[17px] font-bold text-[#181E4B]">Matriks Okupansi Kamar</h3>
                                    </div>
                                    <span class="font-jakarta text-[13px] font-bold text-[#181E4B] tabular-nums">11 / 12 Terisi</span>
                                </div>
                                <div class="grid grid-cols-3 gap-2.5 text-[12px] font-jakarta">
                                    <div class="rounded-xl border border-[#E7E9EF] bg-[#F8F9FB] p-3">
                                        <p class="font-bold text-[#181E4B]">A-101</p>
                                        <p class="mt-0.5 text-[11px] font-medium text-[#0E6435]">Nadira • Terisi</p>
                                    </div>
                                    <div class="rounded-xl border border-[#E7E9EF] bg-[#F8F9FB] p-3">
                                        <p class="font-bold text-[#181E4B]">A-102</p>
                                        <p class="mt-0.5 text-[11px] font-medium text-[#0E6435]">Budi • Terisi</p>
                                    </div>
                                    <div class="rounded-xl border border-dashed border-[#7E88A2] bg-white p-3">
                                        <p class="font-bold text-[#181E4B]">B-203</p>
                                        <p class="mt-0.5 text-[11px] font-medium text-[#5E6282]">Siap Huni</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Panel 1: Penghuni Unggah Bukti Bayar -->
                            <div id="workPanel-1" class="hidden space-y-4">
                                <div class="flex items-center justify-between border-b border-slate-100 pb-3.5">
                                    <div>
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#DF6951]">Langkah 02</p>
                                        <h3 class="font-jakarta text-[17px] font-bold text-[#181E4B]">Tagihan &amp; Bukti Transfer</h3>
                                    </div>
                                    <span class="rounded-full bg-[#FFF4E8] px-3 py-1 text-[11px] font-semibold text-[#8F3F00]">Menunggu Cek</span>
                                </div>
                                <div class="rounded-2xl bg-[#111524] p-4 text-white flex items-center justify-between">
                                    <div>
                                        <p class="text-[11px] text-[#C7CCDC]">Sewa Kamar A-101 • Jatuh Tempo Tgl 10</p>
                                        <p class="mt-1 font-jakarta text-[20px] font-bold tabular-nums">Rp 1.500.000</p>
                                    </div>
                                    <span class="rounded-full bg-white/15 px-3 py-1.5 text-[11px] font-semibold text-[#F1A501]">struk-bca.jpg</span>
                                </div>
                            </div>

                            <!-- Panel 2: Verifikasi 1-Klik & Laba Bersih -->
                            <div id="workPanel-2" class="hidden space-y-4">
                                <div class="flex items-center justify-between border-b border-slate-100 pb-3.5">
                                    <div>
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#DF6951]">Langkah 03</p>
                                        <h3 class="font-jakarta text-[17px] font-bold text-[#181E4B]">Rekap Kas &amp; Laba Bersih</h3>
                                    </div>
                                    <span class="rounded-full bg-[#EAF6EF] px-3 py-1 text-[11px] font-semibold text-[#0E6435]">85% Lunas</span>
                                </div>
                                <div class="space-y-2.5 text-[13px]">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[#5E6282]">Pemasukan Sewa Terverifikasi</span>
                                        <span class="font-jakarta font-semibold text-[#0E6435] tabular-nums">+Rp 16.500.000</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-[#5E6282]">Beban Listrik, Air &amp; Kebersihan</span>
                                        <span class="font-jakarta font-semibold text-[#A81910] tabular-nums">-Rp 1.700.000</span>
                                    </div>
                                    <div class="flex items-center justify-between border-t border-slate-100 pt-2.5">
                                        <span class="font-jakarta font-bold text-[#181E4B]">Laba Bersih Bulan Ini</span>
                                        <span class="font-jakarta text-[18px] font-bold text-[#181E4B] tabular-nums">Rp 14.800.000</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Clean Bottom Action Footer -->
                            <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4 text-[13px]">
                                <span class="font-medium text-[#84829A]">Tersinkron ke Web, Android &amp; iPhone</span>
                                <a href="{{ route('demo') }}" class="font-jakarta font-semibold text-[#181E4B] hover:text-[#DF6951] transition-colors">
                                    Coba Alur Ini →
                                </a>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- =========================================================
             6. INTERACTIVE STACKED TESTIMONIALS / PERAN PENGGUNA
                (Reference Testimonials Section with Stacked Cards + Chevrons)
        ========================================================== -->
        <section class="relative mx-auto max-w-[1200px] px-6 py-20 lg:py-24">
            <div class="grid grid-cols-1 items-start gap-14 lg:grid-cols-12">

                <!-- Left Heading + Interactive Dots -->
                <div class="lg:col-span-5">
                    <p class="text-[18px] font-semibold uppercase tracking-[0.06em] text-[#5E6282]">
                        PENGALAMAN PENGGUNA
                    </p>
                    <h2 class="mt-3 font-volkhov text-[34px] sm:text-[46px] lg:text-[50px] font-bold leading-[1.22] text-[#14183E]">
                        Dirancang Untuk Dua Peran Sekaligus.
                    </h2>

                    <!-- 3 Pagination Dots -->
                    <div class="mt-10 lg:mt-16 flex items-center gap-5" role="tablist" aria-label="Pilih sudut pandang pengguna">
                        <button type="button" onclick="setSlide(0)" id="dot-0" aria-label="Sudut pandang Pengelola" class="h-3 w-3 rounded-full bg-[#39425D] transition-all cursor-pointer"></button>
                        <button type="button" onclick="setSlide(1)" id="dot-1" aria-label="Sudut pandang Penghuni" class="h-3 w-3 rounded-full bg-[#E5E5E5] hover:bg-[#84829A] transition-all cursor-pointer"></button>
                        <button type="button" onclick="setSlide(2)" id="dot-2" aria-label="Kemudahan Audit Keuangan" class="h-3 w-3 rounded-full bg-[#E5E5E5] hover:bg-[#84829A] transition-all cursor-pointer"></button>
                    </div>
                </div>

                <!-- Right Stacked Cards + Up/Down Chevron Controls -->
                <div class="lg:col-span-7 flex items-center gap-6 sm:gap-10">
                    <div class="relative flex-1 pb-20 sm:pr-10 pt-8">

                        <!-- Active Front Card -->
                        <div class="jadoo-shadow relative z-20 rounded-[10px] bg-white p-7 sm:p-9 border border-slate-50 transition-all duration-300">
                            <!-- Overlapping Top-Left Avatar Circle (68x68px) -->
                            <div id="quoteAvatar" class=" -mt-14 mb-4 sm:mt-0 sm:mb-0 sm:absolute sm:-left-8 sm:-top-8 flex h-[68px] w-[68px] items-center justify-center rounded-full border-4 border-white bg-[#181E4B] font-jakarta text-[20px] font-bold text-white shadow-md">
                                PK
                            </div>

                            <p id="quoteBody" class="text-[16px] font-medium leading-[31px] text-[#5E6282]">
                                “Sebelumnya bukti transfer tercampur di chat WhatsApp. Sekarang begitu penghuni unggah bukti bayar dari HP, saya cukup klik verifikasi di web dan rekap kas bersih langsung jadi.”
                            </p>

                            <p id="quoteAuthor" class="mt-7 text-[18px] font-semibold text-[#5E6282]">
                                Hendra Wijaya
                            </p>
                            <p id="quoteRole" class="mt-1 text-[14px] font-medium text-[#5E6282]">
                                Pengelola Kostkus Pusat • 12 Kamar
                            </p>
                        </div>

                        <!-- Peeking Next Card Underneath (Reference Group 622) -->
                        <div onclick="nextSlide()" class="cursor-pointer hidden sm:block absolute left-10 right-0 -bottom-2 z-10 rounded-[10px] border border-[#F7F7F7] bg-white/80 px-8 pt-16 pb-6 shadow-[0_20px_40px_rgba(0,0,0,0.025)] transition hover:bg-white">
                            <p id="nextAuthor" class="text-[17px] font-semibold text-[#5E6282]/80">
                                Nadira Putri
                            </p>
                            <p id="nextRole" class="mt-0.5 text-[13px] font-medium text-[#5E6282]/70">
                                Penghuni Kamar A-101 • Pengguna iPhone &amp; Android
                            </p>
                        </div>

                    </div>

                    <!-- Right Vertical Up/Down Chevrons -->
                    <div class="flex flex-col items-center gap-8 shrink-0">
                        <button type="button" onclick="prevSlide()" aria-label="Sebelumnya" class="p-2 text-[#BCB7C2] hover:text-[#14183E] transition-colors cursor-pointer">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 16 10" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2 8L8 2L14 8"/></svg>
                        </button>
                        <button type="button" onclick="nextSlide()" aria-label="Selanjutnya" class="p-2 text-[#3E2E4D] hover:text-[#DF6951] transition-colors cursor-pointer">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 16 10" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2 2L8 8L14 2"/></svg>
                        </button>
                    </div>
                </div>

            </div>
        </section>

        <!-- =========================================================
             7. ARCHITECTURE / TECH STRIP (Reference 5-Logo Strip)
        ========================================================== -->
        <section aria-label="Teknologi Kostkus" class="mx-auto max-w-[1120px] px-6 py-10">
            <div class="grid grid-cols-2 items-center justify-items-center gap-6 sm:grid-cols-3 lg:grid-cols-5">
                <div class="font-jakarta text-[17px] font-bold tracking-tight text-[#84829A] hover:text-[#181E4B] transition-colors">
                    Laravel 13
                </div>
                <div class="font-jakarta text-[17px] font-bold tracking-tight text-[#84829A] hover:text-[#181E4B] transition-colors">
                    Kotlin Compose
                </div>
                <!-- Center Elevated Card (Reference Expedia White Elevated Pill) -->
                <div class="jadoo-shadow rounded-[12px] bg-white px-7 py-4 font-jakarta text-[17px] font-bold tracking-tight text-[#181E4B]">
                    Sanctum API
                </div>
                <div class="font-jakarta text-[17px] font-bold tracking-tight text-[#84829A] hover:text-[#181E4B] transition-colors">
                    MySQL 8.0
                </div>
                <div class="col-span-2 sm:col-span-1 font-jakarta text-[17px] font-bold tracking-tight text-[#84829A] hover:text-[#181E4B] transition-colors">
                    iOS Web PWA
                </div>
            </div>
        </section>

        <!-- =========================================================
             8. ASYMMETRIC ROUNDED-TL-[129PX] CTA BANNER
                (Reference Subscribe Section #DFD7F9 + Floating Send Circle)
        ========================================================== -->
        <section class="relative mx-auto max-w-[1200px] px-6 py-16 lg:py-20">
            <div class="relative">

                <!-- Floating Top-Right #747DEF -> #5E3BE1 Paper-Plane Badge (70x70px) -->
                <a href="{{ route('demo') }}" aria-label="Langsung coba demo" class="absolute -right-2 -top-5 sm:-right-4 sm:-top-6 z-20 flex h-[64px] w-[64px] sm:h-[70px] sm:w-[70px] items-center justify-center rounded-full bg-gradient-to-tr from-[#5E3BE1] to-[#747DEF] text-white shadow-[0_16px_32px_rgba(98,70,229,0.3)] transition-transform hover:scale-105">
                    <svg class="h-7 w-7 -translate-x-0.5 translate-y-0.5" viewBox="0 0 24 24" fill="currentColor"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
                </a>

                <!-- Signature Asymmetric Container: rounded-tl-[80px] lg:rounded-tl-[129px] rounded-[20px] -->
                <div class="relative overflow-hidden rounded-[20px] rounded-tl-[76px] lg:rounded-tl-[129px] bg-[#DFD7F9]/30 px-6 py-16 sm:px-14 lg:py-20 text-center">

                    <!-- Subtle Concentric Ring Masks Left & Right (Reference Group 42) -->
                    <svg aria-hidden="true" class="pointer-events-none absolute -bottom-16 -left-12 h-72 w-72 opacity-15" viewBox="0 0 300 300" fill="none">
                        <circle cx="120" cy="180" r="90" stroke="#6246E5" stroke-width="1.5"/>
                        <circle cx="120" cy="180" r="120" stroke="#6246E5" stroke-width="1.5"/>
                        <circle cx="120" cy="180" r="150" stroke="#6246E5" stroke-width="1.5"/>
                        <circle cx="120" cy="180" r="180" stroke="#6246E5" stroke-width="1.5"/>
                    </svg>
                    <svg aria-hidden="true" class="pointer-events-none absolute -top-12 -right-12 h-64 w-64 opacity-15" viewBox="0 0 260 260" fill="none">
                        <circle cx="160" cy="100" r="75" stroke="#6246E5" stroke-width="1.5"/>
                        <circle cx="160" cy="100" r="105" stroke="#6246E5" stroke-width="1.5"/>
                        <circle cx="160" cy="100" r="135" stroke="#6246E5" stroke-width="1.5"/>
                    </svg>

                    <h2 class="relative z-10 mx-auto max-w-[820px] text-[22px] sm:text-[28px] lg:text-[32px] font-semibold leading-[1.55] text-[#5E6282]">
                        Uji langsung pengalaman Pengelola Kost di Web.
                    </h2>

                    <!-- Action Bar matching Jadoo's White Box + Coral Gradient CTA Button -->
                    <div class="relative z-10 mx-auto mt-10 flex max-w-[680px] flex-col sm:flex-row items-stretch sm:items-center justify-center gap-4">
                        <a href="{{ route('docs') }}" class="flex h-[64px] flex-1 items-center gap-3.5 rounded-[10px] bg-white px-6 text-left text-[15px] font-medium text-[#39425D] shadow-xs hover:ring-2 hover:ring-[#747DEF]/40 transition">
                            <svg class="h-5 w-5 shrink-0 text-[#5E6282]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            <span>Baca Dokumentasi &amp; Spesifikasi API</span>
                        </a>

                        <a href="{{ route('demo') }}" class="inline-flex h-[64px] shrink-0 items-center justify-center rounded-[10px] bg-gradient-to-b from-[#FF946D] to-[#FF7D68] px-9 font-opensans text-[17px] font-semibold text-white shadow-[0_14px_28px_rgba(255,125,104,0.28)] transition-transform hover:-translate-y-0.5">
                            Coba Demo Live
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- =========================================================
         9. CLEAN 4-COLUMN FOOTER (Reference Jadoo Footer)
    ========================================================== -->
    <footer class="mx-auto max-w-[1200px] px-6 pt-12 pb-14">
        <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:grid-cols-12">

            <!-- Col 1: Kostkus. 44px Wordmark -->
            <div class="lg:col-span-3">
                <a href="{{ route('landing') }}" class="text-[40px] font-medium leading-none tracking-tight text-[#181E4B]">
                    Kostkus.
                </a>
                <p class="mt-4 max-w-[220px] text-[13px] font-medium leading-[1.6] text-[#5E6282]">
                    Kelola kamar kost, tagihan sewa, dan kenyamanan penghuni dalam satu sistem modern.
                </p>
            </div>

            <!-- Col 2: Platform -->
            <div class="lg:col-span-2">
                <h3 class="text-[20px] font-bold text-[#080809]">Platform</h3>
                <ul class="mt-5 space-y-3 text-[16px] font-medium text-[#5E6282]">
                    <li><a href="{{ route('demo') }}" class="hover:text-[#DF6951] transition-colors">Web Pengelola</a></li>
                    <li><a href="{{ route('demo', ['mode' => 'iphone']) }}" class="hover:text-[#DF6951] transition-colors">iPhone Simulator</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-[#DF6951] transition-colors">Portal Login</a></li>
                </ul>
            </div>

            <!-- Col 3: Dokumentasi -->
            <div class="lg:col-span-2">
                <h3 class="text-[20px] font-bold text-[#080809]">Dokumentasi</h3>
                <ul class="mt-5 space-y-3 text-[16px] font-medium text-[#5E6282]">
                    <li><a href="{{ route('docs') }}" class="hover:text-[#DF6951] transition-colors">Panduan Sistem</a></li>
                    <li><a href="{{ route('docs') }}" class="hover:text-[#DF6951] transition-colors">REST API v1</a></li>
                    <li><a href="{{ route('docs') }}" class="hover:text-[#DF6951] transition-colors">Skema Database</a></li>
                </ul>
            </div>

            <!-- Col 4: Modul Utama -->
            <div class="lg:col-span-2">
                <h3 class="text-[20px] font-bold text-[#080809]">Modul</h3>
                <ul class="mt-5 space-y-3 text-[16px] font-medium text-[#5E6282]">
                    <li><a href="#fitur" class="hover:text-[#DF6951] transition-colors">Tagihan &amp; Kas</a></li>
                    <li><a href="#fitur" class="hover:text-[#DF6951] transition-colors">Tiket Kendala</a></li>
                    <li><a href="#fitur" class="hover:text-[#DF6951] transition-colors">Log Paket &amp; Info</a></li>
                </ul>
            </div>

            <!-- Col 5: App Badges -->
            <div class="lg:col-span-3">
                <div class="flex items-center gap-4">
                    <a href="{{ route('demo') }}" title="Coba Live Demo" class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-[#080809] shadow-[0_2px_10px_rgba(0,0,0,0.1)] hover:bg-[#181E4B] hover:text-white transition-colors">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </a>
                    <a href="{{ route('docs') }}" title="Dokumentasi Teknis" class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-tr from-[#B8D2F1] via-[#F289AA] to-[#C68BF0] text-white shadow-[0_2px_10px_rgba(0,0,0,0.1)] hover:scale-105 transition-transform">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                    </a>
                    <a href="{{ route('login') }}" title="Masuk Akun" class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-[#080809] shadow-[0_2px_10px_rgba(0,0,0,0.1)] hover:bg-[#181E4B] hover:text-white transition-colors">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14"/></svg>
                    </a>
                </div>

                <p class="mt-5 text-[18px] font-medium tracking-[0.005em] text-[#5E6282]">
                    Akses Aplikasi Kostkus
                </p>

                <!-- Sleek Dark Pill Badges matching Jadoo Store Pills -->
                <div class="mt-3.5 flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('docs') }}" class="inline-flex h-[36px] items-center gap-2 rounded-full bg-[#080809] px-4 text-white hover:bg-[#181E4B] transition-colors">
                        <svg class="h-4 w-4 text-[#F1A501]" viewBox="0 0 24 24" fill="currentColor"><path d="M5 3.5l14 8.5-14 8.5V3.5z"/></svg>
                        <span class="text-[11px] font-semibold leading-none">Android APK</span>
                    </a>
                    <a href="{{ route('demo', ['mode' => 'iphone']) }}" class="inline-flex h-[36px] items-center gap-2 rounded-full bg-[#080809] px-4 text-white hover:bg-[#181E4B] transition-colors">
                        <svg class="h-4 w-4 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M15.97 6.33c.64-.78 1.08-1.86.96-2.94-.93.04-2.06.62-2.72 1.4-.58.68-1.1 1.78-.96 2.84 1.04.08 2.08-.52 2.72-1.3z"/></svg>
                        <span class="text-[11px] font-semibold leading-none">iPhone Web</span>
                    </a>
                </div>
            </div>

        </div>

        <p class="mt-16 text-center text-[14px] font-medium text-[#5E6282]">
            All rights reserved @kostkus.id — Sistem Informasi Manajemen Kost Web &amp; Mobile
        </p>
    </footer>

    <!-- Minimal Interactive Script: Mobile Menu + Stacked Testimonial Switcher -->
    <script>
        const mobileBtn = document.getElementById('mobileMenuBtn');
        const mobilePanel = document.getElementById('mobileMenuPanel');
        const iconOpen = document.getElementById('iconOpen');
        const iconClose = document.getElementById('iconClose');

        if (mobileBtn) {
            mobileBtn.addEventListener('click', () => {
                const isHidden = mobilePanel.classList.toggle('hidden');
                iconOpen.classList.toggle('hidden', !isHidden);
                iconClose.classList.toggle('hidden', isHidden);
                mobileBtn.setAttribute('aria-expanded', String(!isHidden));
            });
        }

        const slides = [
            {
                initials: 'HW',
                bg: '#181E4B',
                body: '“Sebelumnya bukti transfer tercampur di chat WhatsApp. Sekarang begitu penghuni unggah bukti bayar dari HP, saya cukup klik verifikasi di web dan rekap kas bersih langsung jadi.”',
                author: 'Hendra Wijaya',
                role: 'Pengelola Kostkus Pusat • 12 Kamar'
            },
            {
                initials: 'NP',
                bg: '#DF6951',
                body: '“Tampilan aplikasinya di iPhone maupun Android ringkas banget. Mau cek jatuh tempo sewa, unduh kwitansi resmi, lapor AC kurang dingin, atau cek paket kurir tinggal buka satu halaman.”',
                author: 'Nadira Putri',
                role: 'Penghuni Kamar A-101 • Pengguna iPhone & Android'
            },
            {
                initials: 'AR',
                bg: '#006380',
                body: '“Saat penghuni selesai sewa, sistem otomatis mengecek apakah masih ada tunggakan di periode sebelumnya. Pembukuan bulanan dan ekspor CSV jadi jauh lebih tertib.”',
                author: 'Arif Rahman',
                role: 'Operasional & Keuangan • Kostkus Cabang Selatan'
            }
        ];

        let currentSlide = 0;

        function setSlide(index) {
            currentSlide = (index + slides.length) % slides.length;
            const active = slides[currentSlide];
            const next = slides[(currentSlide + 1) % slides.length];

            const avatar = document.getElementById('quoteAvatar');
            avatar.textContent = active.initials;
            avatar.style.backgroundColor = active.bg;

            document.getElementById('quoteBody').textContent = active.body;
            document.getElementById('quoteAuthor').textContent = active.author;
            document.getElementById('quoteRole').textContent = active.role;
            document.getElementById('nextAuthor').textContent = next.author;
            document.getElementById('nextRole').textContent = next.role;

            slides.forEach((_, idx) => {
                const dot = document.getElementById(`dot-${idx}`);
                if (dot) {
                    dot.className = idx === currentSlide
                        ? 'h-3 w-3 rounded-full bg-[#39425D] transition-all cursor-pointer'
                        : 'h-3 w-3 rounded-full bg-[#E5E5E5] hover:bg-[#84829A] transition-all cursor-pointer';
                }
            });
        }

        function nextSlide() { setSlide(currentSlide + 1); }
        function prevSlide() { setSlide(currentSlide - 1); }

        // =========================================================
        // iPhone 15 Pro Video-Reel Autoplay Slideshow Controller
        // =========================================================
        const REEL_COUNT = 5;
        const REEL_DURATION_MS = 2800;
        const REEL_TICK_MS = 40;
        let reelIndex = 0;
        let reelPlaying = true;
        let reelElapsed = 0;

        function renderReelState() {
            const track = document.getElementById('reelTrack');
            if (track) {
                track.style.transform = `translate3d(-${reelIndex * 20}%, 0, 0)`;
            }

            for (let i = 0; i < REEL_COUNT; i++) {
                const bar = document.getElementById(`reelBar-${i}`);
                if (bar) {
                    if (i < reelIndex) {
                        bar.style.width = '100%';
                    } else if (i > reelIndex) {
                        bar.style.width = '0%';
                    } else {
                        bar.style.width = `${Math.min(100, (reelElapsed / REEL_DURATION_MS) * 100)}%`;
                    }
                }
                const chip = document.getElementById(`reelChip-${i}`);
                if (chip) {
                    chip.className = i === reelIndex
                        ? 'rounded-full bg-[#181E4B] px-3 py-1 font-jakarta text-[11px] font-semibold text-white transition cursor-pointer'
                        : 'rounded-full bg-white border border-slate-200 px-3 py-1 font-jakarta text-[11px] font-medium text-[#5E6282] hover:text-[#181E4B] transition cursor-pointer';
                }
            }

            const pauseIcon = document.getElementById('reelPauseIcon');
            const playIcon = document.getElementById('reelPlayIcon');
            const islandWave = document.getElementById('islandWave');
            if (pauseIcon && playIcon) {
                pauseIcon.classList.toggle('hidden', !reelPlaying);
                playIcon.classList.toggle('hidden', reelPlaying);
            }
            if (islandWave) {
                islandWave.style.opacity = reelPlaying ? '1' : '0.35';
            }
        }

        function goReel(idx) {
            reelIndex = (idx + REEL_COUNT) % REEL_COUNT;
            reelElapsed = 0;
            renderReelState();
        }

        function nextReel() { goReel(reelIndex + 1); }
        function prevReel() { goReel(reelIndex - 1); }

        function toggleReelPlay() {
            reelPlaying = !reelPlaying;
            renderReelState();
        }

        renderReelState();
        setInterval(() => {
            if (!reelPlaying) return;
            reelElapsed += REEL_TICK_MS;
            if (reelElapsed >= REEL_DURATION_MS) {
                reelIndex = (reelIndex + 1) % REEL_COUNT;
                reelElapsed = 0;
                renderReelState();
                return;
            }
            const activeBar = document.getElementById(`reelBar-${reelIndex}`);
            if (activeBar) {
                activeBar.style.width = `${Math.min(100, (reelElapsed / REEL_DURATION_MS) * 100)}%`;
            }
        }, REEL_TICK_MS);

        function setWorkStep(step) {
            for (let i = 0; i < 3; i++) {
                const btn = document.getElementById(`workBtn-${i}`);
                const num = document.getElementById(`workNum-${i}`);
                const panel = document.getElementById(`workPanel-${i}`);
                const active = i === step;
                if (btn) {
                    btn.className = active
                        ? 'w-full text-left rounded-[20px] bg-white p-5 border-l-4 border-[#DF6951] jadoo-shadow transition-all cursor-pointer'
                        : 'w-full text-left rounded-[20px] bg-transparent p-5 border-l-4 border-transparent hover:bg-white/70 transition-all cursor-pointer';
                }
                if (num) {
                    num.className = active
                        ? 'font-volkhov text-[24px] font-bold leading-none text-[#DF6951] pt-0.5'
                        : 'font-volkhov text-[24px] font-bold leading-none text-[#84829A] pt-0.5';
                }
                if (panel) {
                    panel.classList.toggle('hidden', !active);
                }
            }
        }
    </script>
</body>
</html>
