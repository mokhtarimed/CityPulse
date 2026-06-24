<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CityPulse - Espace Partenaires</title>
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

    <header class="max-w-6xl mx-auto px-4 py-6 flex justify-between items-center backdrop-blur-md bg-slate-950/40 border-b border-slate-800/50 rounded-b-2xl">
        <a href="/" class="text-2xl font-black text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-blue-500">
            <i class="fa-solid fa-handshake text-emerald-400 mr-1"></i> City<span class="text-blue-400">Pulse</span> Partners
        </a>
        <a href="/" class="px-4 py-2 text-xs font-bold uppercase bg-slate-900/80 hover:bg-slate-800 border border-slate-700/50 rounded-xl transition shadow-lg">
            ⬅️ Retour
        </a>
    </header>

    <main class="max-w-5xl mx-auto px-4 py-12">
        
        @if(session('success'))
            <div class="mb-8 p-4 bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 rounded-xl font-bold text-sm text-center">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-8 p-4 bg-red-500/20 border border-red-500/40 text-red-300 rounded-xl font-bold text-sm text-center">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <div class="bg-slate-900/60 backdrop-blur-xl border border-slate-800 rounded-2xl p-6 flex flex-col justify-between shadow-2xl">
                <div>
                    <h2 class="text-xl font-black text-emerald-400 mb-2"><i class="fa-solid fa-user-plus"></i> 1. Inscription Partenaire</h2>
                    <p class="text-xs text-slate-400 mb-6">سجل المؤسسة ديالك هنا لأول مرة باش تضاف لقاعدة البيانات.</p>
                    
                    <form action="{{ route('partner.register') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-[11px] font-bold text-slate-400 uppercase mb-1">Nom de l'établissement</label>
                            <input type="text" name="name" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-sm text-white focus:border-emerald-500 focus:ring-0">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-400 uppercase mb-1">Email professionnel</label>
                            <input type="email" name="email" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-sm text-white focus:border-emerald-500 focus:ring-0">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-400 uppercase mb-1">Téléphone</label>
                            <input type="text" name="phone" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-sm text-white focus:border-emerald-500 focus:ring-0">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-400 uppercase mb-1">Ville</label>
                                <select name="city" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-sm text-white focus:border-emerald-500">
                                    <option value="Al Hoceima">Al Hoceima</option>
                                    <option value="Chefchaouen">Chefchaouen</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-400 uppercase mb-1">Type</label>
                                <select name="type" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-sm text-white focus:border-emerald-500">
                                    <option value="pharmacy">💊 Pharmacie</option>
                                    <option value="medecin">🩺 Médecin</option>
                                    <option value="ambulance"> ambulances</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="w-full py-2.5 mt-2 bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-black text-sm rounded-xl transition shadow-lg">
                            Créer mon compte
                        </button>
                    </form>
                </div>
            </div>

            <div class="bg-slate-900/60 backdrop-blur-xl border border-slate-800 rounded-2xl p-6 flex flex-col justify-between shadow-2xl border-t-2 border-t-blue-500">
                <div>
                    <h2 class="text-xl font-black text-blue-400 mb-2"><i class="fa-solid fa-lock-open"></i> 2. Mettre à jour ma Garde</h2>
                    <p class="text-xs text-slate-400 mb-6">دخل الكود السري اللي عطاتك الإدارة باش تبدل توقيت وأيام الحراسة ديالك.</p>
                    
                    <form action="{{ route('partner.update') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-[11px] font-bold text-slate-400 uppercase mb-1">Votre Email</label>
                            <input type="email" name="email" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-sm text-white focus:border-blue-500 focus:ring-0">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-400 uppercase mb-1">Code d'activation (Fourni par l'admin)</label>
                            <input type="text" name="activation_code" placeholder="Ex: A7B9X2" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-sm text-center font-mono tracking-widest text-yellow-400 focus:border-blue-500 focus:ring-0">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-400 uppercase mb-1">Jours de Garde (Ex: Cette Semaine, Weekend...)</label>
                            <input type="text" name="guard_days" placeholder="Ex: Du 01/06 au 08/06" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-sm text-white focus:border-blue-500 focus:ring-0">
                        </div>
                        <div class="flex items-center gap-2 py-2">
                            <input type="checkbox" name="is_24h" id="is_24h" value="1" class="rounded bg-slate-950 border-slate-800 text-blue-500 focus:ring-0">
                            <label SG for="is_24h" class="text-xs font-bold text-slate-300">Disponible 24h/7j (Ouvert sans arrêt)</label>
                        </div>
                        <button type="submit" class="w-full py-2.5 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-black text-sm rounded-xl transition shadow-lg">
                            Mettre à jour mes données
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </main>

</body>
</html>