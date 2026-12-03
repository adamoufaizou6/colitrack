<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 13px; color: #1f2937; }

    .header { background: #ea580c; color: white; padding: 28px 36px; display: flex; justify-content: space-between; align-items: flex-start; }
    .brand-name { font-size: 22px; font-weight: bold; letter-spacing: 0.5px; }
    .brand-sub { font-size: 11px; opacity: 0.85; margin-top: 3px; }
    .invoice-label { text-align: right; }
    .invoice-label .title { font-size: 20px; font-weight: bold; }
    .invoice-label .number { font-size: 13px; opacity: 0.9; margin-top: 4px; }

    .body { padding: 32px 36px; }

    .parties { display: flex; gap: 40px; margin-bottom: 32px; }
    .party { flex: 1; }
    .party-label { font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #6b7280; margin-bottom: 8px; border-bottom: 1px solid #e5e7eb; padding-bottom: 4px; }
    .party-name { font-size: 15px; font-weight: bold; margin-bottom: 4px; }
    .party-detail { font-size: 12px; color: #4b5563; line-height: 1.6; }

    .meta-grid { display: flex; gap: 16px; margin-bottom: 32px; }
    .meta-box { flex: 1; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 12px 16px; }
    .meta-box .label { font-size: 10px; text-transform: uppercase; letter-spacing: 0.8px; color: #9ca3af; margin-bottom: 4px; }
    .meta-box .value { font-size: 14px; font-weight: 600; }

    .description-section { margin-bottom: 28px; }
    .section-title { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #6b7280; margin-bottom: 10px; }
    .description-text { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 14px 16px; line-height: 1.7; }

    .amount-section { text-align: right; margin-bottom: 36px; }
    .amount-row { display: flex; justify-content: flex-end; gap: 40px; padding: 8px 0; border-bottom: 1px solid #e5e7eb; font-size: 13px; }
    .amount-total { display: flex; justify-content: flex-end; gap: 40px; padding: 12px 0; font-size: 17px; font-weight: bold; color: #ea580c; }

    .status-badge { display: inline-block; padding: 4px 14px; border-radius: 999px; font-size: 12px; font-weight: 600; }
    .status-en_attente { background: #fef9c3; color: #854d0e; }
    .status-payee      { background: #dcfce7; color: #166534; }
    .status-annulee    { background: #fee2e2; color: #991b1b; }

    .footer { margin-top: 20px; padding: 18px 36px; background: #f9fafb; border-top: 2px solid #ea580c; display: flex; justify-content: space-between; font-size: 11px; color: #6b7280; }
    .footer strong { color: #ea580c; }
</style>
</head>
<body>

<div class="header">
    <div>
        <div class="brand-name">ColiTrack</div>
        <div class="brand-sub">Transport & Manutention</div>
        <div class="brand-sub" style="margin-top:8px;">Cotonou, République du Bénin</div>
        <div class="brand-sub">+229 21 XX XX XX · contact@colitrack.bj</div>
    </div>
    <div class="invoice-label">
        <div class="title">FACTURE</div>
        <div class="number">{{ $invoice->invoice_number }}</div>
        <div style="margin-top:12px;">
            <span class="status-badge status-{{ $invoice->status }}">
                {{ \App\Models\Invoice::$statuses[$invoice->status] }}
            </span>
        </div>
    </div>
</div>

<div class="body">
    <div class="parties">
        <div class="party">
            <div class="party-label">Émetteur</div>
            <div class="party-name">ColiTrack SARL</div>
            <div class="party-detail">
                Port Autonome de Cotonou<br>
                Cotonou, République du Bénin<br>
                contact@colitrack.bj
            </div>
        </div>
        <div class="party">
            <div class="party-label">Facturé à</div>
            <div class="party-name">{{ $invoice->client_name }}</div>
            <div class="party-detail">
                @if($invoice->client_email){{ $invoice->client_email }}<br>@endif
                @if($invoice->client_phone){{ $invoice->client_phone }}<br>@endif
                @if($invoice->subscription)
                    Abonnement {{ \App\Models\Subscription::$plans[$invoice->subscription->plan] }}
                @endif
            </div>
        </div>
    </div>

    <div class="meta-grid">
        <div class="meta-box">
            <div class="label">Date d'émission</div>
            <div class="value">{{ $invoice->issued_at->format('d/m/Y') }}</div>
        </div>
        <div class="meta-box">
            <div class="label">Échéance</div>
            <div class="value">{{ $invoice->due_date->format('d/m/Y') }}</div>
        </div>
        <div class="meta-box">
            <div class="label">Référence</div>
            <div class="value">{{ $invoice->invoice_number }}</div>
        </div>
    </div>

    <div class="description-section">
        <div class="section-title">Description</div>
        <div class="description-text">{{ $invoice->description }}</div>
    </div>

    <div class="amount-section">
        <div class="amount-row">
            <span>Montant HT</span>
            <span>{{ $invoice->amount_formatted }}</span>
        </div>
        <div class="amount-row">
            <span>TVA (0%)</span>
            <span>0 FCFA</span>
        </div>
        <div class="amount-total">
            <span>TOTAL TTC</span>
            <span>{{ $invoice->amount_formatted }}</span>
        </div>
    </div>

    <div style="font-size:12px; color:#6b7280; line-height:1.7;">
        <strong>Mode de paiement :</strong> Virement bancaire, Mobile Money (MTN / Moov)<br>
        <strong>Paiement :</strong> À effectuer avant le {{ $invoice->due_date->format('d/m/Y') }}
    </div>
</div>

<div class="footer">
    <div>ColiTrack SARL · Cotonou, République du Bénin</div>
    <div>Généré le {{ now()->format('d/m/Y à H:i') }}</div>
    <div><strong>Merci de votre confiance !</strong></div>
</div>

</body>
</html>
