<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Impression Facture - Le Vicomte</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;700;900&display=swap');
        body { font-family: 'Montserrat', sans-serif; color: #1e293b; }

        @media print {
            .no-print { display: none !important; }
            body { background: white !important; padding: 0 !important; }
            .print-shadow-none { box-shadow: none !important; border: none !important; }
            @page { size: A4; margin: 10mm; }

            body.mode-coupon #section-a4 { display: none !important; }
            body.mode-coupon #section-coupon { display: block !important; width: 80mm; }
            body.mode-coupon @page { size: 80mm auto; margin: 0; }
        }
        #section-coupon { display: none; }
    </style>
</head>
<body class="bg-slate-50 p-4 md:p-8">

<div id="section-a4" class="max-w-[800px] mx-auto bg-white p-12 shadow-xl print-shadow-none relative font-sans">
    <div class="flex justify-between items-start mb-16">
        <div>
            <img src="{{ asset('asset/logo.png') }}" alt="Logo" class="h-16 mb-2">
        </div>
        <div class="text-right text-[10px] leading-relaxed text-slate-700">
            <p class="font-bold text-black">100, Avenue Tchad Imm. Association, Kinshasa-Gombe</p>
            <p>Phone : +242 05 701 83 83 | +243 81 030 60 91</p>
            <p>info@levicomtegroup.com</p>
            <p>RCCM : CD/KNG/RCCM/24-B-01446 | ID.NAT : 01-G4900-N09707U</p>
            <p>Numéro impôt : A2410423G</p>
        </div>
    </div>

    <div class="text-right mr-[52px] mb-12">
        <h1 class="text-[20px] font-black tracking-[0.2em] text-[#3b82f6] uppercase">FACTURE</h1>
    </div>

    <div class="grid grid-cols-2 gap-20 mb-12">
        <div class="space-y-1">
            <h3 class="text-[10px] font-black mb-3 border-b pb-1 uppercase">Détails Client</h3>
            <div class="flex text-[11px]"><span class="w-24 text-slate-500">Nom client</span><span class="font-bold text-black uppercase">{{ $facture->client->nom }}</span></div>
            <div class="flex text-[11px]"><span class="w-24 text-slate-500">Adresse</span><span class="font-medium">{{ $facture->client->adresse }}</span></div>
            <div class="flex text-[11px]"><span class="w-24 text-slate-500">Téléphone</span><span class="font-medium">{{ $facture->client->telephone }}</span></div>

            @if($facture->ref_bc)
                <p class="text-red-600 font-bold text-[10px] mt-4 italic underline underline-offset-2">
                    Référence bon de commande: {{ $facture->ref_bc }}
                </p>
            @endif
        </div>

        <div class="text-right space-y-1">
            <h3 class="text-[10px] font-black mb-3 border-b pb-1 text-right uppercase">AUTRES DETAILS</h3>
            <div class="flex justify-end gap-4 text-[11px]"><span class="text-slate-500">Date</span><span class="font-bold">{{ $facture->created_at->format('d/m/Y') }}</span></div>
            <div class="flex justify-end gap-4 text-[11px]"><span class="text-slate-500">Numéro facture</span><span class="font-bold text-blue-600">{{ $facture->numero_facture }}</span></div>
            <div class="flex justify-end gap-4 text-[11px]"><span class="text-slate-500">Établie par</span><span class="font-medium uppercase">{{ auth()->user()->name }}</span></div>
            <div class="flex justify-end gap-4 text-[11px]"><span class="text-slate-500">Statut</span><span class="font-bold text-orange-500">{{ strtoupper($facture->statut) }}</span></div>
        </div>
    </div>

    <table class="w-full mb-8">
        <thead>
            <tr class="text-[10px] font-black uppercase border-b-2 border-black text-slate-700">
                <th class="py-2 text-left w-10">N°</th>
                <th class="py-2 text-left">Désignation</th>
                <th class="py-2 text-right">Qté</th>
                <th class="py-2 text-right">P.U. ($)</th>
                <th class="py-2 text-right">Total ($)</th>
            </tr>
        </thead>
        <tbody class="text-[11px] font-medium border-b border-slate-200">
            @foreach($facture->lignes as $index => $ligne)
            <tr class="border-b border-slate-50">
                <td class="py-4 text-slate-400">{{ $index + 1 }}</td>
                <td class="py-4 font-bold">{{ $ligne->designation }}</td>
                <td class="py-4 text-right font-mono">{{ number_format($ligne->quantite, 2, ',', ' ') }}</td>
                <td class="py-4 text-right font-mono">{{ number_format($ligne->prix_unitaire_ht, 2, ',', ' ') }}</td>
                <td class="py-4 text-right font-bold font-mono">{{ number_format($ligne->total_ligne_ht, 2, ',', ' ') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="flex justify-end mt-12">
    <div class="w-80 space-y-1">
        <div class="flex justify-between text-[11px] py-1 border-b border-slate-100">
            <span class="font-medium text-slate-500">Sous-total (Hors Taxe)</span>
            <span class="font-mono font-bold text-black">{{ number_format($facture->total_ht, 2, ',', ' ') }} $</span>
        </div>

        <div class="flex justify-between text-[11px] py-1 border-b border-slate-100">
            <span class="font-medium text-slate-500">TVA (16%)</span>
            <span class="font-mono">{{ number_format($facture->total_ht * 0.16, 2, ',', ' ') }} $</span>
        </div>

        <div class="flex justify-between text-[11px] py-1 border-b border-slate-100 bg-slate-50 px-1">
            <span class="font-bold text-slate-700">TOTAL TTC</span>
            <span class="font-mono font-bold">{{ number_format($facture->total_ttc, 2, ',', ' ') }} $</span>
        </div>

        <div class="flex justify-between text-[11px] py-1 border-b border-slate-100 text-blue-600">
            <span class="font-black uppercase italic">Acompte déjà payé</span>
            <span class="font-mono font-black">- {{ number_format($facture->acompte ?? 0, 2, ',', ' ') }} $</span>
        </div>

        <div class="flex justify-between items-center pt-4 border-t-2 border-black">
            <span class="uppercase text-[12px] font-black text-slate-900 leading-tight">Net à payer (Solde)</span>
            <span class="font-mono text-2xl font-black text-blue-700">
                {{ number_format($facture->total_ttc - ($facture->acompte ?? 0), 2, ',', ' ') }} $
            </span>
        </div>

        <div class="mt-16 ml-auto w-72 text-center">
            <div class="inline-block border-[3px] border-blue-700/60 p-4 rounded-md rotate-[-3deg] text-blue-700/60">
                <p class="text-xl font-black tracking-widest uppercase">Le VICOMTE</p>
                <p class="text-[8px] font-bold">RCCM:CD/KNG/RCCM/24-B-01446</p>
                <hr class="border-blue-700/40 my-1">
                <p class="text-[10px] font-black uppercase">LA DIRECTION</p>
                <div class="text-right mt-2 text-[9px] text-slate-400 italic">
                    Taux indicatif : 2.850 FC | Reste en FC : {{ number_format(($facture->total_ttc - ($facture->acompte ?? 0)) * 2850, 0, ',', ' ') }} FC
                </div>
            </div>
    </div>



    </div>
</div>
</div>

<div id="section-coupon" class="mx-auto bg-white p-4 text-[10px] uppercase leading-tight font-mono">
    <div class="text-center mb-4 border-b pb-2">
         <div>
            <img src="{{ asset('asset/logo.png') }}" alt="Logo" class="h-16 mb-2">
        </div>
        <p class="font-black text-[14px]">LE VICOMTE</p>
        <p class="text-[8px]">Kinshasa - Gombe</p>
        <p class="text-[8px]">Facture: {{ $facture->numero_facture }}</p>
    </div>
    <div class="mb-2">
        <p>Client: {{ $facture->client->nom }}</p>
        <p>Date: {{ $facture->created_at->format('d/m/Y H:i') }}</p>
    </div>
    <table class="w-full mb-2">
        <tr class="border-b border-black">
            <th class="text-left">Art.</th>
            <th class="text-right">Total</th>
        </tr>
        @foreach($facture->lignes as $ligne)
        <tr>
            <td>{{ $ligne->designation }} (x{{ $ligne->quantite }})</td>
            <td class="text-right">{{ number_format($ligne->total_ligne_ht, 2) }}$</td>
        </tr>
        @endforeach
    </table>
    <div class="text-right font-black border-t pt-2 text-[12px]">
        TOTAL: {{ number_format($facture->total_ttc, 2) }} $
    </div>

    <div class="text-center mt-4 text-[8px]">
        Merci de votre confiance !
    </div>
         <div class="inline-block border-[3px] border-blue-700/60 p-4 rounded-md rotate-[-3deg] text-blue-700/60">
                <p class="text-xl font-black tracking-widest uppercase">Le VICOMTE</p>
                <p class="text-[8px] font-bold">RCCM:CD/KNG/RCCM/24-B-01446</p>
                <hr class="border-blue-700/40 my-1">
                <p class="text-[10px] font-black uppercase">LA DIRECTION</p>
                <div class="text-right mt-2 text-[9px] text-slate-400 italic">
                    Taux indicatif : 2.850 FC | Reste en FC : {{ number_format(($facture->total_ttc - ($facture->acompte ?? 0)) * 2850, 0, ',', ' ') }} FC
                </div>
            </div>
</div>

<div class="fixed bottom-10 right-10 flex flex-col gap-4 no-print">
    <a href="{{ route('admin.admin') }}" class="bg-white text-slate-800 px-8 py-3 rounded-full font-bold shadow-lg border hover:bg-slate-50 transition text-center">
        ⬅️ Retour
    </a>
    <button onclick="imprimer('a4')" class="bg-slate-800 text-white px-8 py-3 rounded-full font-bold shadow-lg hover:bg-black transition">
        🖨️ Imprimer A4
    </button>
    <button onclick="imprimer('coupon')" class="bg-blue-600 text-white px-8 py-3 rounded-full font-bold shadow-lg hover:bg-blue-700 transition">
        🎟️ Imprimer Ticket
    </button>
</div>

<script>
    function imprimer(format) {
        if (format === 'coupon') {
            document.body.classList.add('mode-coupon');
        } else {
            document.body.classList.remove('mode-coupon');
        }
        setTimeout(() => { window.print(); }, 100);
    }
</script>
</body>
</html>
