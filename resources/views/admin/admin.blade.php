<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Le Vicomte</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-[#f8fafc] text-slate-900">

    <div class="flex min-h-screen">

        <aside class="w-72 bg-white border-r border-slate-200 flex flex-col fixed h-full z-50">
            <div class="p-8">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white font-black shadow-lg shadow-blue-200">V</div>
                    <h1 class="font-extrabold text-xl tracking-tight">Le Vicomte</h1>
                </div>
            </div>

            <nav class="flex-1 px-4 space-y-1">
                <a href="{{ route('admin.admin') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-xl transition bg-blue-600 text-white shadow-lg shadow-blue-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Tableau de bord
                </a>
                <a href="{{ route('factures.create') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-semibold text-slate-600 rounded-xl hover:bg-slate-50 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Nouvelle Facture
                </a>
            </nav>

            <div class="p-4 border-t border-slate-100">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-bold text-red-500 hover:bg-red-50 rounded-xl transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Déconnexion
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 ml-72">

            <header class="h-20 bg-white/80 backdrop-blur-md border-b border-slate-200 flex items-center justify-between px-10 sticky top-0 z-40">
                <h2 class="text-lg font-bold text-slate-800 italic">Bienvenue, {{ auth()->user()->name }}</h2>

                <a href="{{ route('factures.create') }}" class="inline-flex items-center gap-2 bg-blue-600 text-white px-6 py-3 rounded-xl text-sm font-black shadow-lg shadow-blue-200 hover:bg-blue-700 hover:-translate-y-0.5 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    CRÉER UNE FACTURE
                </a>
            </header>

            <main class="p-10">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
                    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
                        <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">Total Revenus</p>
                        <h3 class="text-3xl font-black text-slate-900">{{ number_format($stats['total_ttc'], 2, ',', ' ') }} $</h3>
                    </div>
                    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
                        <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">Total Factures</p>
                        <h3 class="text-3xl font-black text-slate-900">{{ $stats['nb_factures'] }}</h3>
                    </div>
                    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 border-b-4 border-red-500">
    <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">Total Dettes (Non Payé)</p>
    <h3 class="text-3xl font-black text-red-600">
        {{ number_format($stats['total_ttc'] - ($stats['total_acompte'] ?? 0), 2, ',', ' ') }} $
    </h3>
    <div class="mt-4 flex items-center gap-2 text-red-400 text-[10px] font-bold uppercase">
        <span>⚠️ À recouvrer</span>
    </div>
</div>
                </div>

                <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-8 border-b border-slate-100">
                        <h4 class="font-bold text-xl">Historique des ventes</h4>
                    </div>
                    <table class="w-full">
                        <thead class="bg-slate-50/50">
                            <tr class="text-left text-[11px] font-black uppercase text-slate-400 tracking-widest">
                                <th class="px-8 py-4">Client</th>
                                <th class="px-8 py-4">Total & Acompte</th>
                                <th class="px-8 py-4 text-center">Statut</th>
                                <th class="px-8 py-4 text-right">Action</th>
                            </tr>
                        </thead>
                            <tbody class="divide-y divide-slate-100">
    @foreach($factures as $facture)
    @php
        $resteAPayer = $facture->total_ttc - $facture->acompte;
    @endphp
    <tr class="hover:bg-slate-50 transition-colors">
        <td class="px-8 py-5">
            <div class="font-bold text-slate-900 uppercase italic">{{ $facture->client->nom }}</div>
            <div class="text-[10px] text-blue-500 font-bold uppercase italic">#{{ $facture->numero_facture }}</div>
        </td>

        <td class="px-8 py-5">
            <div class="text-[11px] text-slate-400 font-bold uppercase">Total: {{ number_format($facture->total_ttc, 2, ',', ' ') }} $</div>
            <div class="text-[11px] text-emerald-600 font-bold">Payé: {{ number_format($facture->acompte, 2, ',', ' ') }} $</div>
        </td>

        <td class="px-8 py-5 text-center">
            @if($resteAPayer > 0)
                <div class="bg-red-50 text-red-600 px-3 py-2 rounded-xl border border-red-100">
                    <p class="text-[9px] uppercase font-black">Dette (Reste)</p>
                    <p class="font-black text-sm">{{ number_format($resteAPayer, 2, ',', ' ') }} $</p>
                </div>
            @else
                <div class="text-emerald-500 flex flex-col items-center">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    <span class="text-[10px] font-black uppercase italic">Soldé</span>
                </div>
            @endif
        </td>

       <td class="px-8 py-5 text-right flex justify-end gap-2">
    <a href="{{ route('factures.show', $facture->id) }}" class="inline-flex items-center gap-2 bg-slate-900 text-white px-5 py-2.5 rounded-xl text-[10px] font-black hover:bg-slate-700 transition-all shadow-lg">
        DÉTAILS
    </a>

    <form action="{{ route('factures.destroy', $facture->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette facture ?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="inline-flex items-center justify-center w-10 h-10 bg-red-50 text-red-600 rounded-xl hover:bg-red-600 hover:text-white transition-all shadow-sm group">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
            </svg>
        </button>
    </form>
</td>

    </tr>
    @endforeach
</tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>

</body>
</html>
