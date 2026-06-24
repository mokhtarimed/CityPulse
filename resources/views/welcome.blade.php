<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locale == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CityPulse - 📌 {{ $locale == 'ar' ? 'سيتي بلس' : 'CityPulse App' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .gradient-bg {
            background: linear-gradient(-45deg, #020617, #0f172a, #064e3b, #1e3a8a);
            background-size: 400% 400%;
            animation: gradientAnimation 15s ease infinite;
        }
        @keyframes gradientAnimation {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        /* حركة خفيفة لتدوير الأيقونة */
        .animate-spin-slow {
            animation: spin 4s linear infinite;
        }
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body class="gradient-bg text-white font-sans antialiased min-h-screen selection:bg-emerald-500 selection:text-white">

 <header class="max-w-6xl mx-auto px-4 py-6 flex justify-between items-center backdrop-blur-md bg-slate-950/40 sticky top-0 z-50 border-b border-slate-800/50 rounded-b-2xl">
    <div class="text-2xl font-black tracking-wider text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 via-teal-300 to-blue-500">
        <i class="fa-solid fa-heartbeat text-emerald-400 mr-1"></i> City<span class="text-blue-400">Pulse</span>
    </div>
    <div class="flex items-center gap-4 text-sm">
        
        <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center gap-1.5 border border-orange-400/20 group">
            <i class="fa-solid fa-gear animate-spin-slow text-orange-200"></i> 
            <span>{{ $locale == 'ar' ? 'الإعدادات' : 'Paramètres' }}</span>
        </a>

        <div class="flex gap-2 bg-slate-900/80 px-3 py-1.5 rounded-xl border border-slate-800/60 shadow-lg">
            <a href="?lang=fr" class="hover:text-emerald-400 transition {{ $locale == 'fr' ? 'font-bold text-emerald-400 underline' : '' }}">Français</a>
            <span class="text-slate-700">|</span>
            <a href="?lang=ar" class="hover:text-blue-400 transition {{ $locale == 'ar' ? 'font-bold text-blue-400 underline' : '' }}">العربية</a>
        </div>
    </div>
</header>

    <main class="min-h-[75vh] flex flex-col items-center justify-center px-4 text-center">
        
        <div class="mb-6 p-5 bg-slate-900/60 rounded-full border border-slate-800 shadow-xl shadow-emerald-500/10 backdrop-blur-md animate-bounce">
            <svg class="w-12 h-12 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
            </svg>
        </div>

        <h1 class="text-4xl md:text-5xl font-black mb-4 tracking-tight max-w-2xl bg-gradient-to-b from-white to-slate-400 bg-clip-text text-transparent">
            {{ $locale == 'ar' ? 'مرحباً بك في' : 'Bienvenue sur' }} <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-blue-500">CityPulse</span>
        </h1>
        <p class="text-slate-400 max-w-md mb-12 text-xs md:text-sm leading-relaxed backdrop-blur-sm bg-slate-950/20 px-4 py-2 rounded-xl border border-slate-900/50 inline-block">
            {{ $locale == 'ar' ? 'دليلك الذكي للمرافق المفتوحة 24 ساعة وصيدليات الحراسة في مدينتك.' : 'Votre guide intelligent pour les établissements 24/7 et les pharmacies de garde dans votre ville.' }}
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 w-full max-w-xl px-4">
            
            <a href="/search" class="bg-slate-900/60 backdrop-blur-xl border border-slate-800/80 hover:border-emerald-500/60 hover:shadow-2xl hover:shadow-emerald-500/5 rounded-3xl p-6 transition-all duration-300 flex flex-col justify-between items-center text-center aspect-square transform hover:-translate-y-1.5 shadow-xl group">
                <div class="mt-4 p-4 bg-emerald-500/10 text-emerald-400 rounded-2xl group-hover:scale-110 transition-transform duration-300">
                    <i class="fa-solid fa-magnifying-glass text-3xl"></i>
                </div>
                <div class="mb-2">
                    <h3 class="text-base font-black text-white tracking-tight mb-1">
                        {{ $locale == 'ar' ? '🔍 دخول المستخدمين' : '🔍 Espace Utilisateurs' }}
                    </h3>
                    <p class="text-[11px] text-slate-400 max-w-[170px] mx-auto leading-normal">
                        {{ $locale == 'ar' ? 'البحث عن صيدلية، طبيب، خدمات...' : 'Pharmacies, médecins, services 24h...' }}
                    </p>
                </div>
                <div class="text-[11px] font-bold text-emerald-400 flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                    <span>{{ $locale == 'ar' ? 'دخول' : 'Accéder' }}</span> <i class="fa-solid fa-arrow-right text-[9px]"></i>
                </div>
            </a>

            <a href="{{ route('partner.space') }}" class="bg-slate-900/60 backdrop-blur-xl border border-slate-800/80 hover:border-blue-500/60 hover:shadow-2xl hover:shadow-blue-500/5 rounded-3xl p-6 transition-all duration-300 flex flex-col justify-between items-center text-center aspect-square transform hover:-translate-y-1.5 shadow-xl group">
                <div class="mt-4 p-4 bg-blue-500/10 text-blue-400 rounded-2xl group-hover:scale-110 transition-transform duration-300">
                    <i class="fa-solid fa-handshake text-3xl"></i>
                </div>
                <div class="mb-2">
                    <h3 class="text-base font-black text-white tracking-tight mb-1">
                        {{ $locale == 'ar' ? '🤝 فضاء الشركاء' : '🤝 Espace Partenaires' }}
                    </h3>
                    <p class="text-[11px] text-slate-400 max-w-[170px] mx-auto leading-normal">
                        {{ $locale == 'ar' ? 'تسجيل صيدلية، مقهى، إسعاف...' : 'Inscrire pharmacie, café, ambulance...' }}
                    </p>
                </div>
                <div class="text-[11px] font-bold text-blue-400 flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                    <span>{{ $locale == 'ar' ? 'دخول' : 'Accéder' }}</span> <i class="fa-solid fa-arrow-right text-[9px]"></i>
                </div>
            </a>

        </div>
    </main>

    <footer class="text-center py-6 text-xs text-slate-600 border-t border-slate-900/60 backdrop-blur-sm bg-slate-950/20 max-w-6xl mx-auto rounded-t-2xl mt-8">
        &copy; 2026 PanCod. {{ $locale == 'ar' ? 'جميع الحقوق محفوظة.' : 'Tous droits réservés.' }}
    </footer>

</body>
</html>