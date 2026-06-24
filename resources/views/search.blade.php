<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locale == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CityPulse - {{ $locale == 'ar' ? 'البحث الذكي بـ GPS' : 'Recherche Intelligente GPS' }}</title>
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
    </style>
</head>
<body class="gradient-bg text-white font-sans antialiased min-h-screen">

    <header class="max-w-6xl mx-auto px-4 py-6 flex justify-between items-center backdrop-blur-md bg-slate-950/40 sticky top-0 z-50 border-b border-slate-800/50 rounded-b-2xl">
        <a href="/" class="text-2xl font-black tracking-wider text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 via-teal-300 to-blue-500 hover:scale-105 transition-transform duration-200">
            <i class="fa-solid fa-heartbeat text-emerald-400 mr-1"></i> City<span class="text-blue-400">Pulse</span>
        </a>
        <a href="/" class="px-4 py-2 text-xs font-bold uppercase tracking-wider bg-slate-900/80 hover:bg-slate-800 border border-slate-700/50 rounded-xl transition duration-200 shadow-lg">
            {{ $locale == 'ar' ? '⬅️ الرئيسية' : '⬅️ Accueil' }}
        </a>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-12">
        
        <div class="mb-10 p-6 rounded-2xl bg-gradient-to-r from-emerald-500/10 to-blue-500/10 border border-emerald-500/20 backdrop-blur-lg flex flex-col md:flex-row justify-between items-center gap-4 shadow-xl">
            <div class="flex items-center gap-4">
                <div class="p-4 bg-emerald-500/20 text-emerald-400 rounded-xl animate-bounce">
                    <i class="fa-solid fa-location-crosshairs text-2xl"></i>
                </div>
                <div>
                    <h3 class="font-bold text-lg">{{ $locale == 'ar' ? 'تفعيل ميزة التموقع الذكي (GPS)' : 'Activer la localisation GPS' }}</h3>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $locale == 'ar' ? 'برك على الزر باش يرتب ليك الصيدليات والمرافق من الأقرب ليك للحسيمة وشفشاون.' : 'Cliquez pour trier automatiquement les services du plus proche au plus lointain.' }}</p>
                </div>
            </div>
            <button onclick="getLocation()" id="gps-btn" class="px-6 py-3 bg-gradient-to-r from-emerald-400 to-teal-500 hover:from-emerald-500 hover:to-teal-600 text-slate-950 font-black rounded-xl shadow-lg shadow-emerald-500/20 transition duration-200 transform hover:-translate-y-0.5 flex items-center gap-2">
                <i class="fa-solid fa-satellite-dish"></i> <span id="gps-text">{{ $locale == 'ar' ? 'تحديد مكاني دابا' : 'Me géolocaliser' }}</span>
            </button>
        </div>

        <form action="/search" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-12 p-6 bg-slate-900/60 backdrop-blur-xl rounded-2xl border border-slate-800/80 shadow-2xl">
            <div>
                <label class="block text-xs font-bold text-slate-400 mb-2 uppercase tracking-wider"><i class="fa-solid fa-city opacity-75 mr-1"></i> {{ $locale == 'ar' ? 'المدينة' : 'Ville' }}</label>
                <select name="city" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition duration-150">
                    <option value="">{{ $locale == 'ar' ? 'كل المدن' : 'Toutes les villes' }}</option>
                    <option value="Al Hoceima" {{ $city == 'Al Hoceima' ? 'selected' : '' }}>Al Hoceima</option>
                    <option value="Chefchaouen" {{ $city == 'Chefchaouen' ? 'selected' : '' }}>Chefchaouen</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-400 mb-2 uppercase tracking-wider"><i class="fa-solid fa-layer-group opacity-75 mr-1"></i> {{ $locale == 'ar' ? 'نوع الخدمة' : 'Type de service' }}</label>
                <select name="type" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition duration-150">
                    <option value="">{{ $locale == 'ar' ? 'كل الخدمات' : 'Tous les services' }}</option>
                    <option value="pharmacy" {{ $type == 'pharmacy' ? 'selected' : '' }}>💊 {{ $locale == 'ar' ? 'صيدلية الحراسة' : 'Pharmacie de Garde' }}</option>
                    <option value="medecin" {{ $type == 'medecin' ? 'selected' : '' }}>🩺 {{ $locale == 'ar' ? 'طبيب / عيادة' : 'Médecin' }}</option>
                    <option value="ambulance" {{ $type == 'ambulance' ? 'selected' : '' }}>🚑 {{ $locale == 'ar' ? 'سيارة إسعاف' : 'Ambulance' }}</option>
                    <option value="cafe" {{ $type == 'cafe' ? 'selected' : '' }}>☕ {{ $locale == 'ar' ? 'مقهى 24 ساعة' : 'Café 24h' }}</option>
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit" class="w-full py-3 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 font-bold rounded-xl shadow-xl shadow-blue-950/50 transition duration-150 transform hover:-translate-y-0.5">
                    <i class="fa-solid fa-magnifying-glass mr-1"></i> {{ $locale == 'ar' ? 'تطبيق التصفية' : 'Filtrer' }}
                </button>
            </div>
        </form>

        <div id="partners-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($partners as $partner)
                <div class="partner-card bg-slate-900/80 backdrop-blur-md border border-slate-800/80 hover:border-emerald-500/60 hover:shadow-2xl hover:shadow-emerald-500/5 rounded-2xl p-6 transition-all duration-300 flex flex-col justify-between transform hover:-translate-y-1"
                     data-lat="{{ $partner->latitude }}" 
                     data-lng="{{ $partner->longitude }}">
                    <div>
                        <div class="flex justify-between items-start mb-4">
                            <span class="px-3 py-1 bg-slate-950 border border-slate-800 text-[11px] rounded-full font-bold text-emerald-400 uppercase tracking-wider">
                                @if($partner->type == 'pharmacy') 💊 Pharmacie
                                @elseif($partner->type == 'medecin') 🩺 Médecin
                                @elseif($partner->type == 'ambulance') 🚑 Ambulance
                                @else ☕ Café 24h @endif
                            </span>
                            @if($partner->is_24h)
                                <span class="px-2 py-0.5 bg-red-500/10 border border-red-500/30 text-red-400 text-[10px] uppercase rounded font-black tracking-widest animate-pulse">24/7</span>
                            @endif
                        </div>
                        <h2 class="text-xl font-extrabold mb-3 text-white tracking-tight">{{ $partner->name }}</h2>
                        <div class="space-y-2 text-slate-400 text-sm">
                            <p><i class="fa-solid fa-map-marker-alt text-red-400 w-5"></i> {{ $partner->address }} (<strong>{{ $partner->city }}</strong>)</p>
                            <p><i class="fa-solid fa-phone text-blue-400 w-5"></i> {{ $partner->phone }}</p>
                            <p class="distance-badge hidden text-emerald-400 font-bold bg-emerald-500/10 border border-emerald-500/20 px-2 py-1 rounded-lg w-max text-xs"></p>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-800/60 flex justify-between items-center">
                        <a href="https://www.google.com/maps/search/?api=1&query={{ $partner->latitude }},{{ $partner->longitude }}" target="_blank" class="text-xs font-bold text-blue-400 hover:text-blue-300 flex items-center gap-1 group">
                            <i class="fa-solid fa-route group-hover:animate-bounce"></i> {{ $locale == 'ar' ? '🗺️ توجيه على الخريطة' : '🗺️ Itinéraire GPS' }}
                        </a>
                        <span class="text-xs text-slate-600 font-mono">#{{ $partner->id }}</span>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 bg-slate-900/50 rounded-2xl border border-slate-800 text-slate-500">
                    <i class="fa-solid fa-folder-open text-4xl mb-3 block opacity-50"></i>
                    {{ $locale == 'ar' ? '❌ والو! ما لقينا حتى نتيجة.' : '❌ Aucun établissement trouvé.' }}
                </div>
            @endforelse
        </div>
    </main>

    <script>
        function getLocation() {
            const btnText = document.getElementById('gps-text');
            const btn = document.getElementById('gps-btn');
            
            if (navigator.geolocation) {
                btnText.innerText = "{{ $locale == 'ar' ? 'جاري تحديد موقعك...' : 'Localisation en cours...' }}";
                navigator.geolocation.getCurrentPosition(showPosition, showError);
            } else {
                alert("GPS is not supported by this browser.");
            }
        }

        function showPosition(position) {
            const userLat = position.coords.latitude;
            const userLng = position.coords.longitude;
            
            document.getElementById('gps-btn').classList.remove('from-emerald-400', 'to-teal-500');
            document.getElementById('gps-btn').classList.add('from-blue-500', 'to-emerald-500');
            document.getElementById('gps-text').innerText = "{{ $locale == 'ar' ? 'تم الترتيب حسب الأقرب! ✅' : 'Trie par proximité réussi ! ✅' }}";

            const cards = Array.from(document.querySelectorAll('.partner-card'));
            
            cards.forEach(card => {
                const partnerLat = parseFloat(card.getAttribute('data-lat'));
                const partnerLng = parseFloat(card.getAttribute('data-lng'));
                
                // حساب المسافة باستعمال Haversine Formula
                const distance = getDistance(userLat, userLng, partnerLat, partnerLng);
                card.setAttribute('data-distance', distance);
                
                // إظهار شارة المسافة داخل الـ Card
                const distBadge = card.querySelector('.distance-badge');
                if (distBadge) {
                    distBadge.innerHTML = `<i class="fa-solid fa-location-arrow"></i> ${distance.toFixed(2)} km {{ $locale == 'ar' ? 'بعيد عليك' : 'de vous' }}`;
                    distBadge.classList.remove('hidden');
                }
            });

            // ترتيب الكروت على حساب الأقرب (Distance الصغير هو الأول)
            cards.sort((a, b) => parseFloat(a.getAttribute('data-distance')) - parseFloat(b.getAttribute('data-distance')));
            
            // إعادة حقن الكروت مرتبة ف الواجهة
            const container = document.getElementById('partners-container');
            container.innerHTML = "";
            cards.forEach(card => container.appendChild(card));
        }

        function getDistance(lat1, lon1, lat2, lon2) {
            const R = 6371; // شعاع الأرض بالكيلومتر
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                      Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                      Math.sin(dLon/2) * Math.sin(dLon/2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            return R * c;
        }

        function showError(error) {
            document.getElementById('gps-text').innerText = "{{ $locale == 'ar' ? 'تحديد مكاني دابا' : 'Me géolocaliser' }}";
            alert("Erreur GPS : Impossible d'accéder à votre position.");
        }
    </script>
</body>
</html>