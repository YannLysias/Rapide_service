<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reçu d'Expédition - Rapide Service</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font: 14px/1.5 "Segoe UI", Roboto, Arial, sans-serif; color: #14213d; background: #eef0f4; padding: 20px; }
        .recu { max-width: 760px; margin: auto; background: #fff; padding: 32px; border-top: 8px solid #c8102e; }
        header { display: flex; align-items: center; gap: 18px; padding-bottom: 16px; border-bottom: 2px solid #14213d; }
        .logo { width: 80px; height: auto; }
        h1 { font-size: 20px; }
        h2 { font-size: 15px; background: #eef0f4; border-left: 4px solid #c8102e; padding: 6px 10px; margin: 22px 0 8px; }
        .champs { display: grid; grid-template-columns: 1fr 1fr; column-gap: 28px; }
        .champ { display: flex; justify-content: space-between; gap: 12px; padding: 6px 0; border-bottom: 1px solid #e3e6ec; min-width: 0; }
        .champ span { color: #5c6475; }
        .champ strong { text-align: right; overflow-wrap: anywhere; }
        .signatures { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; text-align: center; }
        .ligne { border-top: 1px solid #14213d; margin-top: 52px; padding-top: 5px; font-size: 12px; }
        .date { text-align: right; margin-top: 10px; font-size: 12px; color: #5c6475; }
        footer { display: grid; grid-template-columns: 1fr 1fr; gap: 28px; margin-top: 28px; padding-top: 14px; border-top: 2px solid #14213d; font-size: 12px; overflow-wrap: anywhere; }
        h3 { font-size: 14px; color: #c8102e; margin-bottom: 4px; }
        .actions { display: flex; justify-content: center; gap: 10px; margin-top: 20px; }
        .btn { font: inherit; padding: 10px 24px; border: 1px solid #14213d; border-radius: 6px; background: #fff; color: #14213d; text-decoration: none; cursor: pointer; }
        .btn-primary { background: #14213d; color: #fff; }

        @media screen and (max-width: 600px) {
            body { padding: 0; }
            .recu { padding: 18px; }
            .champs, footer { grid-template-columns: 1fr; }
            .signatures { gap: 20px; }
        }

        @page { size: A4; margin: 10mm; }
        @media print {
            * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            body { background: #fff; padding: 0; font-size: 12px; }
            .recu { max-width: none; padding: 0; border: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

<div class="recu">
    <header>
        <img src="{{ asset('Authentification/img/Rapide service.jpg') }}" alt="Logo" class="logo">
        <h1>Fiche d'expédition - Colis N° {{ $colis->code_colis }}</h1>
    </header>

    <h2>Informations générales</h2>
    <div class="champs">
        <div class="champ"><span>Poids</span><strong>{{ $colis->poid }} kg</strong></div>
        <div class="champ"><span>Type</span><strong>{{ $colis->type }}</strong></div>
        <div class="champ"><span>Prix pour 1 kg</span><strong>{{ number_format($colis->prix_kilo, 0, ',', ' ') }} $</strong></div>
        <div class="champ"><span>Montant</span><strong>{{ number_format($colis->montant, 0, ',', ' ') }} $</strong></div>
        <div class="champ"><span>Paiement</span><strong>{{ ucfirst($colis->paiement) }}</strong></div>
        <div class="champ"><span>Statut</span><strong>{{ ucfirst(str_replace('_', ' ', $colis->statut)) }}</strong></div>
        @if($colis->paiement === 'partiel')
            <div class="champ"><span>Montant payé</span><strong>{{ number_format($colis->montant_avance, 0, ',', ' ') }} $</strong></div>
            <div class="champ"><span>Reste à payer</span><strong>{{ number_format($colis->montant - $colis->montant_avance, 0, ',', ' ') }} $</strong></div>
        @endif
        <div class="champ"><span>Date</span><strong>{{ $colis->created_at->format('d/m/Y') }}</strong></div>
    </div>

    <h2>Destinataire</h2>
    <div class="champs">
        <div class="champ"><span>Nom</span><strong>{{ $colis->destinateur_nom }} {{ $colis->destinateur_prenom }}</strong></div>
        <div class="champ"><span>Téléphone</span><strong>{{ $colis->destinateur_telephone }}</strong></div>
        <div class="champ"><span>Email</span><strong>{{ $colis->destinateur_email }}</strong></div>
        <div class="champ"><span>Agence réception</span><strong>{{ $colis->AgenceTransfert->nom ?? 'N/A' }} ({{ $colis->AgenceTransfert->pays ?? 'N/A' }})</strong></div>
    </div>

    <h2>Expéditeur</h2>
    <div class="champs">
        <div class="champ"><span>Nom</span><strong>{{ $colis->client->name }} {{ $colis->client->prenom }}</strong></div>
        <div class="champ"><span>Téléphone</span><strong>{{ $colis->client->telephone }}</strong></div>
        <div class="champ"><span>Email</span><strong>{{ $colis->client->email }}</strong></div>
        <div class="champ">
            <span>Agence</span>
            <strong>
                @foreach($colis->client->agences as $agence)
                    {{ $agence->nom ?? 'N/A' }} ({{ $agence->pays ?? 'N/A' }})
                @endforeach
            </strong>
        </div>
    </div>

    <h2>Signatures</h2>
    <div class="signatures">
        <div>
            <strong>Client</strong>
            <div class="ligne">Signature</div>
        </div>
        <div>
            <strong>Caissier</strong>
            <div class="ligne">{{ auth()->user()->name }} {{ auth()->user()->prenom }}</div>
        </div>
    </div>
    <p class="date">{{ auth()->user()->agences->first()->ville ?? 'Ville inconnue' }}, le {{ now()->format('d/m/Y à H:i') }}</p>

    <footer>
        <div>
            <h3>RDC - Kinshasa</h3>
            <p>
                📍 33 Av Force publique, Direction<br>
                Gambela C/ KASA VUBU<br>
                ☎️ +243 893 330 999 / +243 812 715 826<br>
                ✉️ britainlukombo61@gmail.com
            </p>
        </div>
        <div>
            <h3>Bénin - Cotonou</h3>
            <p>
                Chez Patrick ETINA<br>
                📍 Sikécodji, von Clinique Cooperative<br>
                ☎️ +229 019 696 4338<br>
                ✉️ patricketina20@gmail.com
            </p>
        </div>
    </footer>
</div>

<div class="actions no-print">
    <button class="btn btn-primary" onclick="window.print()">Imprimer</button>
    <a href="{{ url()->previous() }}" class="btn">Retour</a>
</div>

</body>
</html>
