<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CityPulse - Admin Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-950 text-white font-sans antialiased">

    <header class="max-w-7xl mx-auto px-4 py-6 flex justify-between items-center border-b border-slate-800">
        <h1 class="text-xl font-black text-transparent bg-clip-text bg-gradient-to-r from-red-500 to-orange-500">
            <i class="fa-solid fa-user-shield"></i> CityPulse Admin Panel
        </h1>
        <div class="flex items-center gap-4">
            <span class="text-xs text-slate-400">Admin: {{ Auth::user()->email }}</span>
            <a href="/" class="px-4 py-2 text-xs bg-slate-900 hover:bg-slate-800 border border-slate-700 rounded-xl transition">📊 Accueil App</a>
            
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 bg-red-900/30 hover:bg-red-900/50 text-red-400 border border-red-900/50 rounded-xl text-xs font-bold transition">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </button>
            </form>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-10 grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 h-fit shadow-xl">
            <h2 class="text-base font-bold text-slate-200 mb-4"><i class="fa-solid fa-plus-circle text-orange-500"></i> Ajouter une Établissement</h2>
            
            @if(session('success'))
                <div class="mb-4 p-3 bg-emerald-500/10 text-emerald-400 rounded-xl text-xs font-bold">{{ session('success') }}</div>
            @endif

            <form action="{{ route('admin.partner.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Nom</label>
                    <input type="text" name="name" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:border-orange-500 focus:ring-0">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Email</label>
                    <input type="email" name="email" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:border-orange-500 focus:ring-0">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Téléphone</label>
                        <input type="text" name="phone" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:border-orange-500 focus:ring-0">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Ville</label>
                        <select name="city" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:border-orange-500">
                            <option value="Al Hoceima">Al Hoceima</option>
                            <option value="Chefchaouen">Chefchaouen</option>
                        </select>
                    </div>
                </div>
                
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Type de service</label>
                    <select name="type" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:border-orange-500">
                        <option value="pharmacy">💊 Pharmacie</option>
                        <option value="medecin">🩺 Médecin</option>
                        <option value="ambulance">🚑 Ambulance</option>
                        <option value="cafe">☕ Café 24h</option>
                        <option value="clinique">🏥 Clinique Privée</option> 
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Latitude</label>
                        <input type="text" name="latitude" placeholder="35.2443" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:border-orange-500 focus:ring-0">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Longitude</label>
                        <input type="text" name="longitude" placeholder="-3.9317" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:border-orange-500 focus:ring-0">
                    </div>
                </div>

                <button type="submit" class="w-full py-2.5 bg-gradient-to-r from-orange-500 to-red-600 hover:from-orange-600 hover:to-red-700 text-white font-bold text-xs rounded-xl transition shadow-lg">
                    Créer et Générer le Code
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl overflow-x-auto">
            <h2 class="text-base font-bold text-slate-200 mb-4"><i class="fa-solid fa-list text-orange-500"></i> Liste des Établissements</h2>
            
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-800 text-[10px] text-slate-400 uppercase tracking-wider">
                        <th class="py-3 px-2">Établissement</th>
                        <th class="py-3 px-2">Type</th>
                        <th class="py-3 px-2">Ville</th>
                        <th class="py-3 px-2 text-yellow-400">Code Secret</th>
                        <th class="py-3 px-2">Statut</th>
                        <th class="py-3 px-2 text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="text-xs divide-y divide-slate-800/50">
                    @foreach($partners as $partner)
                    <tr class="hover:bg-slate-950/40 transition">
                        <td class="py-3 px-2 font-bold text-white">{{ $partner->name }}<br><span class="text-[10px] text-slate-500 font-normal">{{ $partner->email }}</span></td>
                        <td class="py-3 px-2"><span class="px-2 py-0.5 bg-slate-950 border border-slate-800 rounded text-[10px]">{{ $partner->type }}</span></td>
                        <td class="py-3 px-2 text-slate-300">{{ $partner->city }}</td>
                        <td class="py-3 px-2 font-mono font-bold text-yellow-400 bg-yellow-500/5 px-2 rounded text-sm tracking-widest">{{ $partner->activation_code }}</td>
                        <td class="py-3 px-2">
                            @if($partner->is_active)
                                <span class="text-emerald-400 font-bold"><i class="fa-solid fa-circle-check text-[10px]"></i> Actif</span>
                            @else
                                <span class="text-slate-500"><i class="fa-solid fa-clock text-[10px]"></i> En attente</span>
                            @endif
                        </td>
                        <td class="py-3 px-2 text-center">
                            <form action="{{ route('admin.partner.delete', $partner->id) }}" method="POST" onsubmit="return confirm('واش متأكد باغي تمسح هاد المؤسسة؟')">
                                @csrf
                                <button type="submit" class="p-2 text-red-400 hover:text-red-500 bg-red-500/10 hover:bg-red-500/20 rounded-xl transition">
                                    <i class="fa-solid fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </main>
</body>
</html>