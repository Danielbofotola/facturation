<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Système de Facturation - Le Vicomte</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&family=JetBrains+Mono:wght@500&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        input::-webkit-outer-spin-button, input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
        @media print { .no-print { display: none !important; } body { background: white; p: 0; } }
    </style>
</head>
<body class="bg-slate-100 p-4 md:p-12">

<div class="max-w-5xl mx-auto">
    @if ($errors->any())
        <div class="no-print mb-4 p-4 bg-red-100 text-red-700 rounded-lg shadow-sm border-l-4 border-red-500">
            <p class="font-bold mb-2 uppercase text-xs">Erreurs détectées :</p>
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="factureForm" action="{{ route('factures.store') }}" method="POST" class="bg-white shadow-2xl rounded-sm overflow-hidden border border-slate-200 p-12">
        @csrf

        <div class="flex justify-between items-start mb-12">
            <div class="space-y-2">
                <img src="{{ asset('asset/logo.png') }}" alt="Logo Le Vicomte" class="h-20 w-auto">
                <h1 class="text-4xl font-black text-slate-800 tracking-tighter uppercase">Facture</h1>
            </div>
            <div class="text-right text-[10px] text-slate-600 space-y-1">
                <p class="font-bold text-slate-900 uppercase">100, Avenue Tchad Imm. Association, Kinshasa-Gombe</p>
                <p>Phone : +242 05 701 83 83 | +243 81 030 60 91</p>
                <p>info@levicomtegroup.com</p>
                <p>RCCM : CD/KNG/RCCM/24-B-01446 | ID.NAT : 01-G4900-N09707U</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-20 mb-10">
            <div class="flex flex-col">
                <h3 class="text-[11px] font-black uppercase mb-4 border-b border-slate-900 pb-1">Détails Client</h3>
                <div class="space-y-1 text-sm">
                    <div class="flex items-center">
                        <label class="w-32 text-[10px] font-bold text-slate-500 uppercase">Nom Complet</label>
                        <input type="text" name="client_nom" value="{{ old('client_nom') }}" required class="flex-1 py-0.5 outline-none font-semibold border-b border-slate-200 focus:border-blue-400" placeholder="Ex: Boutique Alpha SARL">
                    </div>
                    <div class="flex items-center">
                        <label class="w-32 text-[10px] font-bold text-slate-500 uppercase">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="flex-1 py-0.5 outline-none border-b border-slate-200 focus:border-blue-400" placeholder="client@exemple.com">
                    </div>
                    <div class="flex items-center">
                        <label class="w-32 text-[10px] font-bold text-slate-500 uppercase">Téléphone</label>
                        <input type="text" name="telephone" value="{{ old('telephone') }}" class="flex-1 py-0.5 outline-none border-b border-slate-200 focus:border-blue-400" placeholder="+243 ...">
                    </div>
                    <div class="flex items-center">
                        <label class="w-32 text-[10px] font-bold text-slate-500 uppercase">Adresse</label>
                        <input type="text" name="adresse" value="{{ old('adresse') }}" class="flex-1 py-0.5 outline-none border-b border-slate-200 focus:border-blue-400" placeholder="N°/Avenue, Commune, Ville">
                    </div>
                </div>

                <div class="mt-6 flex items-center bg-red-50 p-2 rounded">
                    <label class="text-[10px] font-black text-red-600 uppercase tracking-tighter">Réf. Bon de commande :</label>
                    <input type="text" name="ref_bc" value="{{ old('ref_bc') }}" class="ml-2 flex-1 text-sm font-bold text-red-600 outline-none bg-transparent" placeholder="BC000-00/2025">
                </div>
            </div>

            <div class="flex flex-col">
                <h3 class="text-[11px] font-black uppercase mb-4 border-b border-slate-900 pb-1 text-right">Infos Facture</h3>
                <div class="space-y-1 text-sm">
                    <div class="flex justify-end gap-6">
                        <label class="text-[10px] font-bold text-slate-500 uppercase">Date d'émission</label>
                        <span class="font-semibold">{{ date('d/m/Y') }}</span>
                    </div>
                    <div class="flex justify-end gap-6">
                        <label class="text-[10px] font-bold text-slate-500 uppercase italic text-red-600">Numéro unique</label>
                        <span class="font-black text-slate-900 tracking-widest uppercase">LVC{{ date('my') }}-AUTO</span>
                    </div>
                    <div class="flex justify-end gap-6 items-center">
                        <label class="text-[10px] font-bold text-slate-500 italic uppercase">Vendeur :</label>
                        <span class="font-bold text-slate-800 uppercase underline decoration-red-500">{{ auth()->user()->name }}</span>
                    </div>
                </div>
            </div>
        </div>

        <table class="w-full mb-4">
            <thead>
                <tr class="text-[11px] font-black text-slate-900 uppercase border-y border-slate-900 bg-slate-50">
                    <th class="py-2 text-left px-2 w-12">N°</th>
                    <th class="py-2 text-left">Désignation des produits / Services</th>
                    <th class="py-2 text-right w-32">Quantité / KG</th>
                    <th class="py-2 text-right w-32">Prix Unitaire ($)</th>
                    <th class="py-2 text-right w-32 px-2 border-l border-slate-200">Total ($)</th>
                    <th class="no-print w-8"></th>
                </tr>
            </thead>
            <tbody id="tableBody">
                </tbody>
        </table>

        <button type="button" onclick="ajouterLigne()" class="no-print mb-12 text-[10px] font-black uppercase bg-slate-800 text-white px-6 py-2.5 rounded shadow-lg hover:bg-slate-700 transition-all">
            + Ajouter un article
        </button>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 border-t border-slate-200 pt-8">
            <div class="text-[10px] space-y-1">
                <p class="font-black uppercase italic text-slate-800 mb-2 underline tracking-tighter">Coordonnées de paiement :</p>
                <p class="font-bold uppercase">Banque : <span class="text-red-600">EQUITYBCDC</span></p>
                <p>Intitulé : <span class="font-bold">Le Vicomte</span></p>
                <p>Compte : <span class="font-mono text-xs">00011-15051-12001692602-29</span></p>
                <p>SWIFT : <span class="font-mono uppercase font-bold">BCDCCDKI</span></p>

                <div class="mt-6 p-4 border border-dashed border-slate-300 rounded bg-slate-50">
                    <label class="font-bold text-slate-700 uppercase mb-1">Colisage & Observations :</label>
                    <textarea name="colisage" rows="2" class="w-full bg-transparent outline-none text-slate-600 italic text-[11px] resize-none" placeholder="Détails du transport, fûts, bidons..."></textarea>
                </div>
            </div>

            <div class="flex flex-col space-y-2 bg-slate-50 p-6 rounded-xl border border-slate-100">
                <div class="flex justify-between text-sm">
                    <span class="font-bold text-slate-500 uppercase text-[10px]">Total Hors Taxe</span>
                    <span class="font-mono font-bold" id="displayHT">0,00</span>
                </div>
                <div class="flex justify-between text-sm items-center">
                    <span class="font-bold text-slate-500 uppercase text-[10px]">TVA (16%)</span>
                    <span class="font-mono text-slate-400" id="displayTVA">0,00</span>
                </div>

                <div class="flex justify-between text-sm items-center border-t border-slate-200 pt-2 mt-2">
                    <span class="font-bold text-slate-500 uppercase text-[10px] text-blue-600">Acompte reçu ($)</span>
                    <input type="number" step="0.01" name="acompte" id="inputAcompte" oninput="calculer()" class="w-28 text-right font-mono font-bold bg-white border border-blue-200 rounded px-2 py-1 outline-none focus:ring-1 focus:ring-blue-500 text-blue-600" value="0">
                </div>

                <div class="flex justify-between items-center mt-4 bg-slate-900 text-white p-4 rounded-lg shadow-xl">
                    <span class="text-xs font-black uppercase tracking-widest">Net à Payer ($)</span>
                    <span class="text-2xl font-black font-mono" id="displayNet">0,00</span>
                </div>
            </div>
        </div>

        <input type="hidden" name="total_ht" id="hiddenHT">
        <input type="hidden" name="total_ttc" id="hiddenNet">

        <div class="mt-12 flex justify-end gap-4 no-print border-t pt-8">
            <button type="button" onclick="window.print()" class="px-6 py-3 bg-slate-200 text-slate-700 font-black uppercase text-[10px] rounded-lg hover:bg-slate-300 transition-all flex items-center">
                Imprimer
            </button>
            <button type="submit" class="px-10 py-3 bg-red-600 text-white font-black uppercase text-[10px] rounded-lg hover:bg-red-700 shadow-xl shadow-red-200 transition-all active:scale-95">
                Valider & Enregistrer la facture
            </button>
        </div>
    </form>
</div>

<script>
    let lineCount = 0;

    function ajouterLigne() {
        const body = document.getElementById('tableBody');
        const tr = document.createElement('tr');
        tr.className = "article-row border-b border-slate-100 group transition-colors hover:bg-slate-50";
        tr.innerHTML = `
            <td class="py-4 px-2 text-[10px] font-mono text-slate-400">${lineCount + 1}</td>
            <td class="py-4"><input type="text" name="articles[${lineCount}][designation]" required class="w-full bg-transparent outline-none text-sm font-bold text-slate-700" placeholder="Description de l'article"></td>
            <td class="py-4"><input type="number" step="0.01" name="articles[${lineCount}][quantite]" value="0" oninput="calculer()" class="qty-input w-full text-right bg-transparent font-mono text-sm outline-none font-bold"></td>
            <td class="py-4"><input type="number" step="0.01" name="articles[${lineCount}][prix_unitaire_ht]" value="0" oninput="calculer()" class="price-input w-full text-right bg-transparent font-mono text-sm outline-none font-bold"></td>
            <td class="py-4 text-right font-black text-slate-900 text-sm font-mono px-2 border-l border-slate-50 bg-slate-50/50"><span class="row-total text-blue-600">0.00</span></td>
            <td class="py-4 text-center no-print px-2"><button type="button" onclick="this.closest('tr').remove(); calculer();" class="text-slate-300 hover:text-red-500 transition-colors">✕</button></td>
        `;
        body.appendChild(tr);
        lineCount++;
    }

    function calculer() {
        let ht = 0;
        document.querySelectorAll('.article-row').forEach(row => {
            const q = parseFloat(row.querySelector('.qty-input').value) || 0;
            const p = parseFloat(row.querySelector('.price-input').value) || 0;
            const t = q * p;
            row.querySelector('.row-total').innerText = t.toFixed(2);
            ht += t;
        });

        const tva = ht * 0.16;
        const acompte = parseFloat(document.getElementById('inputAcompte').value) || 0;
        const totalFacture = ht + tva;
        const netAPayer = totalFacture - acompte;

        // Affichage Formaté
        document.getElementById('displayHT').innerText = ht.toLocaleString('en-US', {minimumFractionDigits: 2});
        document.getElementById('displayTVA').innerText = tva.toLocaleString('en-US', {minimumFractionDigits: 2});
        document.getElementById('displayNet').innerText = netAPayer.toLocaleString('en-US', {minimumFractionDigits: 2});

        // Envoi au serveur (on envoie le Net car c'est ce que le client doit encore payer)
        document.getElementById('hiddenHT').value = ht.toFixed(2);
        document.getElementById('hiddenNet').value = totalFacture.toFixed(2); // Total TTC réel
    }

    window.onload = () => { ajouterLigne(); };
</script>
</body>
</html>
