<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="theme-color" content="#0F172A">
    <link rel="manifest" href="/manifest.webmanifest">
    <title>Masuk — Kostkus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif; background: #FAFAFA; color: #0F172A; -webkit-font-smoothing: antialiased; }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-center items-center px-4 py-12">
    <div class="w-full max-w-[400px]">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-[#0F172A] text-white flex items-center justify-center font-bold text-sm">K</div>
                <span class="font-semibold text-[16px] tracking-tight">Kostkus</span>
            </div>
            <a href="{{ route('demo') }}" class="text-[13px] font-medium text-[#64748B] hover:text-[#0F172A]">Lihat Demo →</a>
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-[0_1px_3px_rgba(15,23,42,0.04)] p-8">
            <h1 class="text-[20px] font-semibold tracking-[-0.02em]">Masuk ke Kostkus</h1>
            <p class="text-[13px] text-[#64748B] mt-1">Kelola hunian, tagihan, dan operasional kost dalam satu tempat.</p>

            @if ($errors->any())
                <div class="mt-5 rounded-lg bg-[#FEF2F2] border border-[#FECACA] text-[#B91C1C] px-3.5 py-2.5 text-[13px]">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-[12px] font-medium text-[#334155] mb-1.5">Nomor WhatsApp atau Email</label>
                    <input type="text" name="login" value="{{ old('login') }}" required autofocus placeholder="081234567890"
                        class="w-full rounded-lg border border-[#CBD5E1] bg-white px-3.5 py-2.5 text-[13px] focus:outline-none focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A]">
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-[#334155] mb-1.5">Kata Sandi</label>
                    <input type="password" name="password" required placeholder="••••••••"
                        class="w-full rounded-lg border border-[#CBD5E1] bg-white px-3.5 py-2.5 text-[13px] focus:outline-none focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A]">
                </div>
                <button type="submit" class="w-full rounded-lg bg-[#0F172A] hover:bg-[#1E293B] text-white font-medium py-2.5 text-[13px] transition cursor-pointer">
                    Masuk
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-[#F1F5F9]">
                <div class="text-[11px] font-medium uppercase tracking-wider text-[#94A3B8] mb-2.5">Akses Demo 1-Klik</div>
                <div class="grid grid-cols-2 gap-2.5">
                    <a href="{{ route('demo.enter', ['role' => 'pengelola']) }}" class="text-center rounded-lg border border-[#E2E8F0] hover:bg-[#F8FAFC] py-2 text-[12px] font-medium text-[#0F172A]">Demo Pengelola</a>
                    <a href="{{ route('demo.enter', ['role' => 'penghuni']) }}" class="text-center rounded-lg border border-[#E2E8F0] hover:bg-[#F8FAFC] py-2 text-[12px] font-medium text-[#0F172A]">Demo Penghuni</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
