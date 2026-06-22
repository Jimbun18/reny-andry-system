<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice - {{ $record->no_invoice }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #111; font-size: 12px; line-height: 1.4; margin: 0; padding: 20px; }
        .header-table { width: 100%; margin-bottom: 20px; }
        .header-left { width: 50%; vertical-align: top; }
        .header-right { width: 50%; text-align: right; vertical-align: top; }
        .invoice-title { font-size: 32px; font-weight: 900; margin: 0; text-transform: uppercase; letter-spacing: 2px; }
        .divider { border-top: 1px solid #ccc; margin: 15px 0; width: 40%; }
        
        .info-table { width: 100%; margin-bottom: 30px; }
        .info-table td { vertical-align: top; }
        
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 40px; }
        .items-table th { background-color: #f2f2f2; border: 1px solid #111; padding: 10px; font-weight: bold; text-align: center; }
        .items-table td { border: 1px solid #111; padding: 10px; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        
        .footer-table { width: 100%; margin-top: 40px; }
        .thank-you { font-size: 24px; font-weight: 900; margin-bottom: 10px; }
        .contact-info { font-size: 11px; color: #444; line-height: 1.8; }
        
        .summary-box { background-color: #f2f2f2; border: 1px solid #111; padding: 15px; width: 250px; float: right; }
        .summary-table { width: 100%; }
        .summary-table td { padding: 4px 0; }
        .font-bold { font-weight: bold; }
        
        /* Clearfix untuk float */
        .clearfix::after { content: ""; clear: both; display: table; }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td class="header-left">
                <h1 class="invoice-title">INVOICE</h1>
                <p style="margin-top: 5px;">Date: {{ \Carbon\Carbon::parse($record->created_at)->format('d F Y') }}</p>
                <div class="divider"></div>
                <p>No. Invoice : {{ $record->no_invoice }}</p>
                <div class="divider"></div>
            </td>
            <td class="header-right">
                @if(file_exists(public_path('images/logo-reny.png')))
                    <img src="{{ public_path('images/logo-reny.png') }}" alt="Logo Reny Andry" style="height: 80px;">
                @else
                    <h2 style="color: #D4AF37; font-size: 36px; margin:0; font-family: serif;">RA</h2>
                @endif
            </td>
        </tr>
    </table>

    <table class="info-table">
        <tr>
            <td style="width: 50%;">
                <table style="line-height: 1.6;">
                    <tr><td style="width: 60px;">Bill to</td><td>: {{ $record->nama_pelanggan ?? '-' }}</td></tr>
                    <tr><td>Address</td><td>: {{ $record->alamat ?? '-' }}</td></tr>
                    <tr><td>No Hp</td><td>: {{ $record->no_hp ?? '-' }}</td></tr>
                </table>
            </td>
            <td style="width: 50%; padding-left: 40px;">
                <p style="margin: 0 0 5px 0; font-size: 14px;">Payment Info:</p>
                <p style="margin: 0 0 3px 0;">Method: {{ $record->metode_pembayaran }}</p>
                @if($record->metode_pembayaran == 'Transfer')
                <p style="margin: 0 0 3px 0;">Bank Name: BCA RENI ANDRIYANI</p>
                <p style="margin: 0;">Account Number: 358-0415-724</p>
                @endif
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 15%;">Date</th>
                <th style="width: 45%;">Item Description</th>
                <th style="width: 15%;">Price</th>
                <th style="width: 10%;">Qty</th>
                <th style="width: 15%;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($record->items as $index => $item)
            <tr>
                <td class="text-center font-bold">
                    {{-- Hanya tampilkan tanggal di baris pertama agar mirip desain --}}
                    {{ $index === 0 ? \Carbon\Carbon::parse($record->created_at)->format('d M') : '' }}
                </td>
                <td class="font-bold">{{ $item['item_description'] }}</td>
                <td class="text-center">{{ number_format($item['price'], 0, ',', '.') }}</td>
                <td class="text-center font-bold">{{ $item['qty'] }}</td>
                <td class="text-center font-bold">{{ number_format($item['total'], 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="clearfix footer-table">
        <div style="float: left; width: 50%;">
            <h2 class="thank-you">THANK YOU!</h2>
            <div class="contact-info">
                <p style="margin: 3px 0;">&#9742; 0813-8812-9886</p>
                <p style="margin: 3px 0;">&#9993; renyandry@gmail.com</p>
                <p style="margin: 3px 0;">&#127760; https://linktr.ee/RenyAndry</p>
            </div>
        </div>
        
        <div class="summary-box">
            <table class="summary-table">
                <tr>
                    <td>Subtotal</td>
                    <td class="font-bold">:Rp {{ number_format($record->subtotal, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Diskon</td>
                    <td>:Rp {{ number_format($record->diskon, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Dp</td>
                    <td class="font-bold">:Rp {{ number_format($record->dp_atau_dibayar, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Sisa Tagihan</td>
                    <td class="font-bold" style="font-size: 14px;">:Rp {{ number_format($record->sisa_tagihan, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>
    </div>

</body>
</html>