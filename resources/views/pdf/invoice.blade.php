<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap');

        html,
        body {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body {
            margin: 18mm;
            font-family: 'Open Sans', system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
            color: #2B2B2B;
        }

        h1 {
            font-size: 40px;
            color: #252b6f;
            font-weight: 700;
            margin: 0 0 12px 0;
            text-transform: uppercase;
        }

        .subtitle {
            font-size: 15px;
            color: #4f5875;
            margin-bottom: 24px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }

        .card {
            border: 1.4px solid #cfd5ea;
            border-radius: 16px;
            padding: 16px 20px;
            background: #ffffff;
        }

        .card-title {
            font-size: 18px;
            font-weight: 700;
            color: #f2851e;
            margin: 0 0 8px;
        }

        .card p {
            margin: 2px 0;
            font-size: 14px;
            color: #39415a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 24px;
        }

        th,
        td {
            padding: 9px 10px;
            border: 1px solid #e7e9f2;
            font-size: 13px;
            word-break: break-word;
        }

        th {
            background: #252b6f;
            color: #ffffff;
            font-weight: 700;
            text-align: left;
        }

        td.right,
        th.right {
            text-align: right;
        }

        tbody tr:nth-child(even) td {
            background: #f9fafc;
        }

        .totals td {
            border-top: 2px solid #252b6f;
            font-weight: 700;
            background: #f4f5fb;
        }

        .totals td:first-child {
            text-align: right;
        }

        .quantity {
            width: 10%;
            text-align: center;
        }

        .unit {
            width: 10%;
            text-align: left;
        }

        .product {
            width: 30%;
            text-align: left;
        }

        .product p {
            margin: 0;
        }

        .price {
            width: 18%;
            text-align: right;
        }

        .tax {
            width: 15%;
            text-align: right;
        }

        .total {
            width: 15%;
            text-align: right;
        }
    </style>
</head>

<body>
    <header>
        <h1>Factuur</h1>
        <div class="subtitle">
            Factuurnummer: {{ $content['invoice_number'] ?? 'n.v.t.' }}<br>
            Factuurdatum: {{ \Illuminate\Support\Carbon::parse($content['payment_date'])->format('d F Y') }}<br>
            Vervaldatum: {{ \Illuminate\Support\Carbon::parse($content['expiration_date'])->format('d F Y') }}
        </div>
    </header>

    <section class="grid">
        <div class="card">
            <div class="card-title">Factuur aan</div>
            <p>{{ $content['lead'][0]['name'] ?? 'Onbekend' }}</p>
            <p>{{ $content['lead'][0]['email'] }}</p>
            <p>{{ $content['lead'][0]['phone'] }}</p>

            <p>{{ $content['lead'][0]['address']['street'] }} - {{ $content['lead'][0]['address']['house_number'] }}</p>
            <p>{{ $content['lead'][0]['address']['postal_code'] }} {{ $content['lead'][0]['address']['city'] }}</p>
            <p>{{ $content['lead'][0]['address']['province'] }}</p>
        </div>

        <div class="card">
            <div class="card-title">Samenvatting</div>
            <p>BTW totaal: {{ $content['vat_amount'] ?? 'n.v.t.' }}</p>
            <p><strong>Subtotaal (excl. BTW): {{ $content['subtotal'] ?? 'n.v.t.' }}</strong></p>
            <p>Korting: {{ $content['discount_amount'] ?? 'n.v.t.' }}</p>
            <p><strong>Totaal: {{ $content['subtotal'] - $content['discount_amount'] + $content['vat_amount'] }}</strong></p>
        </div>
    </section>

    <table>
        <thead>
            <tr>
                <th class="quantity">Aantal</th>
                <th class="unit">Eenheid</th>
                <th class="product">Product</th>
                <th class="price">Eenheidsprijs</th>
                <th class="tax">BTW %</th>
                <th class="total">Regel totaal</th>
            </tr>
        </thead>
        <tbody>
            @php
            $subtotal = 0;
            @endphp
            @foreach ($content['items'] as $item)
            @php
            $subtotal += ($item['unit_price'] * $item['quantity']);
            @endphp
            <tr>
                <td class="quantity">{{ number_format($item['quantity'], 0, ',', '.') }}</td>
                <td class="unit">{{ $item['unit'] ?? 'stuks' }}</td>
                <td class="product">{{ $item['title'] }} {{ isset($item['product']) ? '(' . $item['product']['title'] . ')' : ''}}<br>{{ $item['description'] ?? 'Geen beschrijving' }}</td>
                <td class="price">€ {{ number_format($item['unit_price'], 2, ',', '.') }}</td>
                <td class="tax">{{ number_format($item['vat_amount'], 0, ',', '.') }}%</td>
                <td class="total">€{{ number_format($item['unit_price'] * $item['quantity'], 2, ',', '.') }}</td>
            </tr>
            @endforeach
            @php
            $total_inc_vat = $subtotal * ($content['vat_amount'] / 100);
            @endphp

            <tr>
                <td colspan="5" class="right"><strong>Subtotaal (excl. BTW)</strong></td>
                <td class="right"><strong>€ {{ number_format($subtotal, 2, ',', '.') }}</strong></td>
            </tr>
            @php
            usort($content['agreementItems'], function ($item1, $item2) {
            return $item1['vat_amount'] <=> $item2['vat_amount'];
                });


                $totaldiscount = 0;
                @endphp
                @foreach ($content['agreementItems'] as $item)
                @php
                $totaldiscount += ($item['unit_price'] * $item['quantity']) * ($item['vat_amount'] / 100);
                @endphp
                <tr>
                    <td colspan="5" class="right"><strong>BTW {{ number_format($item['vat_amount'], 0, ',', '.') }}%</strong></td>
                    <td class="right">€ {{ number_format(($item['unit_price'] * $item['quantity']) * ($item['vat_amount'] / 100), 2, ',', '.') }}</td>
                </tr>
                @endforeach

                <tr>
                    <td colspan="5" class="right"><strong>Totaal incl. BTW</strong></td>
                    <td class="right"><strong>€ {{ number_format($subtotal + $totaldiscount, 2, ',', '.') }}</strong></td>
                </tr>

                <tr>
                    <td colspan="5" class="right">
                        <span style="color: red;">Korting</span>
                        <span style="color: red;">@if($content['discount_type'] == 'percentage')
                            ({{ number_format($content['discount_amount'], 0, ',', '.') }}%)
                            @else
                            ({{ number_format($content['discount_amount'], 0, ',', '.') }})
                            @endif
                        </span>
                    </td>
                    <td class="right">
                        <span style="color: red;">
                            @php
                            if($content['discount_type'] == 'percentage'){
                            $discount = ($subtotal + $totaldiscount) * ($content['discount_amount'] / 100);
                            }else{
                            $discount = ($subtotal + $totaldiscount) -$content['discount_amount'];
                            }
                            @endphp
                            - € {{ number_format($discount, 2, ',', '.') }}
                        </span>
                    </td>
                </tr>

                <tr class="total-bar">
                    <td colspan="5" class="right" style="font-size: 18px;"><strong>Grand Total</strong></td>
                    <td class="right" style="font-size: 18px; font-weight: bold;">€ {{ number_format(($subtotal + $totaldiscount) - $discount, 2, ',', '.') }}</td>
                </tr>
        </tbody>
    </table>


</body>

</html>