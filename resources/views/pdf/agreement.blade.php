@extends('pdf.layouts.document')

@section('title', 'Agreement')

@section('content')
@php
    $company = data_get($content, 'company', []);
    if ($company instanceof \Illuminate\Database\Eloquent\Model) {
        $company = $company->toArray();
    }

    $companyAddress = data_get($company, 'latest_address', []);
    if ($companyAddress instanceof \Illuminate\Database\Eloquent\Model) {
        $companyAddress = $companyAddress->toArray();
    }

    $leadsRaw = data_get($content, 'lead', data_get($content, 'leads', []));
    if ($leadsRaw instanceof \Illuminate\Support\Collection) {
        $leadsRaw = $leadsRaw->toArray();
    }
    if ($leadsRaw instanceof \Illuminate\Database\Eloquent\Model) {
        $leadsRaw = [$leadsRaw->toArray()];
    }
    if (!is_array($leadsRaw)) {
        $leadsRaw = [];
    }
    $leads = array_values($leadsRaw);
    $customer = $leads[0] ?? [];

    $customerAddress = data_get($customer, 'address', []);
    if ($customerAddress instanceof \Illuminate\Database\Eloquent\Model) {
        $customerAddress = $customerAddress->toArray();
    }

    $agreementAddress = data_get($content, 'agreement_address', data_get($content, 'address', []));
    if ($agreementAddress instanceof \Illuminate\Database\Eloquent\Model) {
        $agreementAddress = $agreementAddress->toArray();
    }

    $quotes = data_get($content, 'quotes', []);
    if ($quotes instanceof \Illuminate\Support\Collection) {
        $quotes = $quotes->toArray();
    }
    $relatedQuoteNumber = data_get($quotes, '0.quote_number');

    $items = data_get($content, 'agreement_items', []);
    $agreementNumber = data_get($content, 'agreement_number', '-');
    $startDate = data_get($content, 'start_date');
    $description = data_get($content, 'description');
    $descriptionWork = data_get($content, 'description_work');
    $generalTerms = data_get($content, 'general_term_conditions');
    $warranty = data_get($content, 'warranty');
    $logoUrl = data_get($company, 'logo_url');
    $discountType = data_get($content, 'discount_type');
    $discountRaw = data_get($content, 'discount_amount', 0);
    $signatureUrl = data_get($content, 'customer_signature');
    $statusKey = strtolower((string) data_get($content, 'status', ''));

    $exclusions = data_get($content, 'exclusions', data_get($content, 'agremeent_exclusions', []));
    if ($exclusions instanceof \Illuminate\Support\Collection) {
        $exclusions = $exclusions->toArray();
    }

    $payment = data_get($content, 'payment', data_get($content, 'agremeent_payment', []));
    if ($payment instanceof \Illuminate\Database\Eloquent\Model) {
        $payment = $payment->toArray();
    }

    $formatDate = function ($date) {
        return $date ? \Illuminate\Support\Carbon::parse($date)->format('d F Y') : '-';
    };

    $formatMoney = function ($value) {
        $value = (float) ($value ?? 0);
        return '€ ' . number_format($value, 2, ',', '.');
    };

    $safe = function ($value, $fallback = '-') {
        return $value !== null && $value !== '' ? $value : $fallback;
    };

    $statusLabels = [
        'concept' => 'Concept',
        'sent' => 'Verzonden',
        'revision' => 'In revisie',
        'signed' => 'Ondertekend',
        'refused' => 'Weigering',
        'expired' => 'Verlopen',
        'completed' => 'Voltooid',
        'cancelled' => 'Geannuleerd',
        'created' => 'Aangemaakt door klant',
        'accepted' => 'Geaccepteerd door klant',
        'rejected' => 'Afgewezen door klant',
        'revised' => 'Herzien',
    ];
    $statusLabel = $statusLabels[$statusKey] ?? ($statusKey ? ucfirst($statusKey) : '-');

    $toFloat = function ($value) {
        if ($value === null || $value === '') {
            return 0.0;
        }
        if (is_numeric($value)) {
            return (float) $value;
        }
        $normalized = preg_replace('/[^0-9,.-]/', '', (string) $value);
        if (substr_count($normalized, ',') === 1 && substr_count($normalized, '.') === 0) {
            $normalized = str_replace(',', '.', $normalized);
        } else {
            $normalized = str_replace(',', '', $normalized);
        }
        return (float) $normalized;
    };

    $formatQuantity = function ($value) use ($toFloat) {
        $number = $toFloat($value);
        if (abs($number - round($number)) < 0.00001) {
            return number_format($number, 0, ',', '.');
        }
        return rtrim(rtrim(number_format($number, 2, ',', '.'), '0'), ',');
    };

    $preparedItems = [];
    $vatGroups = [];
    $subtotal = 0;

    foreach ((array) $items as $rawItem) {
        $quantity = $toFloat(data_get($rawItem, 'quantity', 0));
        $unitPrice = $toFloat(data_get($rawItem, 'unit_price', 0));
        $lineTotal = $toFloat(data_get($rawItem, 'total', $quantity * $unitPrice));
        $vatRate = $toFloat(data_get($rawItem, 'vat_amount', 0));
        $lineVat = $lineTotal * ($vatRate / 100);
        $subtotal += $lineTotal;

        $vatKey = (string) $vatRate;
        if (!isset($vatGroups[$vatKey])) {
            $vatGroups[$vatKey] = ['base' => 0, 'vat' => 0];
        }
        $vatGroups[$vatKey]['base'] += $lineTotal;
        $vatGroups[$vatKey]['vat'] += $lineVat;

        $preparedItems[] = [
            'quantity' => $quantity,
            'unit' => data_get($rawItem, 'unit'),
            'title' => data_get($rawItem, 'title'),
            'product' => data_get($rawItem, 'product.title'),
            'description' => data_get($rawItem, 'description'),
            'unit_price' => $unitPrice,
            'vat_rate' => $vatRate,
            'line_total' => $lineTotal,
        ];
    }

    if (empty($preparedItems)) {
        $subtotal = $toFloat(data_get($content, 'subtotal', 0));
    }

    ksort($vatGroups, SORT_NUMERIC);
    $vatTotal = array_sum(array_column($vatGroups, 'vat'));
    $subTotalWithVat = $subtotal + $vatTotal;
    $discountValue = in_array(strtolower((string) $discountType), ['percentage', 'percent'], true)
        ? $subTotalWithVat * ($toFloat($discountRaw) / 100)
        : $toFloat($discountRaw);
    $discountValue = max($discountValue, 0);
    $grandTotal = max($subTotalWithVat - $discountValue, 0);

    $formatAddress = function ($address) {
        if (empty($address) || !is_array($address)) {
            return '-';
        }

        $street = trim(($address['street'] ?? '') . ' ' . ($address['house_number'] ?? ''));
        $cityLine = trim(($address['postal_code'] ?? '') . ' ' . ($address['city'] ?? ''));
        $province = trim((string) ($address['province'] ?? ''));

        return implode(', ', array_filter([$street, $cityLine, $province]));
    };

    $appName = config('app.name', env('APP_NAME'));
    $logoBase64 = null;
    $signatureBase64 = null;

    $toBase64 = function (?string $url, string $defaultMime = 'image/png') {
        if (!$url) {
            return null;
        }

        if (str_starts_with($url, 'data:image/')) {
            return $url;
        }

        $path = parse_url($url, PHP_URL_PATH) ?? '';
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $mime = match ($extension) {
            'jpg', 'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            default => $defaultMime,
        };

        $imageData = null;
        $storagePath = \App\Helpers\FileHelper::pathFromUrl($url);
        if ($storagePath && \Illuminate\Support\Facades\Storage::disk('s3')->exists($storagePath)) {
            $imageData = \Illuminate\Support\Facades\Storage::disk('s3')->get($storagePath);
        }

        if ($imageData === null) {
            $imageData = @file_get_contents($url);
        }

        if ($imageData === false || $imageData === null) {
            return null;
        }

        return 'data:' . $mime . ';base64,' . base64_encode($imageData);
    };

    $logoBase64 = $toBase64($logoUrl);
    $signatureBase64 = $toBase64($signatureUrl);

    $paymentMethodLabels = [
        'bank_transfer' => 'Bankoverschrijving',
        'cash' => 'Contant',
        'bank_cash' => 'Bank en contant',
    ];
    $dueTypeLabels = [
        'by_order' => 'Bij opdracht',
        'at_the_start' => 'Bij aanvang',
        'during_work' => 'Tijdens werk',
        'upon_delivery' => 'Bij oplevering',
    ];
    $paymentMethod = $paymentMethodLabels[strtolower((string) data_get($payment, 'payment_method', ''))] ?? $safe(data_get($payment, 'payment_method'));
    $paymentTerms = $payment['terms'] ?? [];
    $totalPercentage = array_reduce($paymentTerms, fn($carry, $term) => $carry + $toFloat(data_get($term, 'percentage', 0)), 0);
    $totalAmount = array_reduce($paymentTerms, fn($carry, $term) => $carry + $toFloat(data_get($term, 'total_price', 0)), 0);

    $formatPercentage = function ($value) use ($toFloat) {
        $number = $toFloat($value);
        if (abs($number - round($number)) < 0.00001) {
            return number_format($number, 0, ',', '.') . '%';
        }
        return rtrim(rtrim(number_format($number, 2, ',', '.'), '0'), ',') . '%';
    };
@endphp
    <div class="px-10 py-4">
        <table class="w-full">
            <tr>
                <td class="align-top">
                    @if($logoBase64)
                        <img src="{{ $logoBase64 }}" style="height:32px;width:auto;" alt="Company logo">
                    @elseif(!empty($logoUrl))
                        <img src="{{ $logoUrl }}" style="height:32px;width:auto;" alt="Company logo">
                    @else
                        <p class="text-main font-bold" style="font-size: 1.25rem;">
                            {{ $safe(data_get($company, 'name'), $appName) }}
                        </p>
                    @endif
                </td>
                <td class="text-right align-top">
                    <p class="text-xl font-bold text-main tracking-wide">Werkovereenkomst</p>
                    <p class="text-sm text-neutral-700 mt-1">#{{ $agreementNumber }}</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="px-10 text-sm">
        <table class="inline-table">
            <tr>
                <td class="align-top" style="width:50%;padding-right:0.5rem;">
                    <div class="card-sm">
                        <div>
                            <p class="text-slate-500 text-xs font-bold">Bedrijf</p>
                            <p class="font-medium">{{ $safe(data_get($company, 'name'), $appName) }}</p>
                        </div>
                        <div style="margin-top:0.4rem;">
                            <p class="text-slate-500 text-xs font-bold">E-mail</p>
                            <p class="font-medium">{{ $safe(data_get($company, 'email')) }}</p>
                        </div>
                        <div style="margin-top:0.4rem;">
                            <p class="text-slate-500 text-xs font-bold">Telefoon</p>
                            <p class="font-medium">{{ $safe(data_get($company, 'phone')) }}</p>
                        </div>
                        <div style="margin-top:0.4rem;">
                            <p class="text-slate-500 text-xs font-bold">Adres</p>
                            <p class="font-medium">{{ $formatAddress($companyAddress) }}</p>
                        </div>
                    </div>
                </td>
                <td class="align-top" style="width:50%;padding-left:0.5rem;">
                    <div class="card-sm">
                        <div>
                            <p class="text-slate-500 text-xs font-bold">Klant</p>
                            <p class="font-medium">{{ $safe(data_get($customer, 'name')) }}</p>
                        </div>
                        <div style="margin-top:0.4rem;">
                            <p class="text-slate-500 text-xs font-bold">E-mail</p>
                            <p class="font-medium">{{ $safe(data_get($customer, 'email')) }}</p>
                        </div>
                        <div style="margin-top:0.4rem;">
                            <p class="text-slate-500 text-xs font-bold">Telefoon</p>
                            <p class="font-medium">{{ $safe(data_get($customer, 'phone')) }}</p>
                        </div>
                        <div style="margin-top:0.4rem;">
                            <p class="text-slate-500 text-xs font-bold">Adres</p>
                            <p class="font-medium">{{ $formatAddress($agreementAddress) }}</p>
                        </div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="px-10 py-4 text-sm">
        <div class="card-sm">
            <table class="w-full">
                <tr>
                    <td class="align-top" style="padding-right:0.5rem;">
                        <p class="text-slate-500 text-xs font-bold">Geplande startdatum</p>
                        <p class="font-medium">{{ $formatDate($startDate) }}</p>
                    </td>
                    <td class="align-top" style="padding-left:0.5rem;">
                        <p class="text-slate-500 text-xs font-bold">Garantie</p>
                        <p class="font-medium">{{ $safe($warranty, '0') }} jaar</p>
                    </td>
                </tr>
                <tr>
                    <td class="align-top" style="padding-top:0.5rem;padding-right:0.5rem;">
                        <p class="text-slate-500 text-xs font-bold">Omschrijving</p>
                        <p class="font-medium whitespace-pre-line">{{ $safe($description) }}</p>
                    </td>
                    <td class="align-top" style="padding-top:0.5rem;padding-left:0.5rem;">
                        <p class="text-slate-500 text-xs font-bold">Omschrijving werk</p>
                        <p class="font-medium whitespace-pre-line">{{ $safe($descriptionWork) }}</p>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <div class="px-10 text-sm">
        <div class="card-sm">
            <p class="text-slate-500 text-xs font-bold">Algemene voorwaarden</p>
            <p class="font-medium whitespace-pre-line" style="margin-top:0.5rem;">{{ $safe($generalTerms) }}</p>
        </div>
    </div>

    <div class="px-10 py-6 text-sm text-neutral-700">
        <table class="w-full border-collapse border-spacing-0">
            <thead>
                <tr>
                    <td class="border-b-2 border-main p-1 font-bold text-main text-left">Aantal</td>
                    <td class="border-b-2 border-main p-1 font-bold text-main text-left">Eenheid</td>
                    <td class="border-b-2 border-main p-1 font-bold text-main text-left">Dienst</td>
                    <td class="border-b-2 border-main p-1 font-bold text-main text-right">Eenheidsprijs</td>
                    <td class="border-b-2 border-main p-1 font-bold text-main text-right">BTW %</td>
                    <td class="border-b-2 border-main p-1 font-bold text-main text-right">Regel totaal</td>
                </tr>
            </thead>
            <tbody>
                @forelse ($preparedItems as $item)
                    <tr>
                        <td class="border-b p-1 text-left">{{ $formatQuantity($item['quantity']) }}</td>
                        <td class="border-b p-1 text-left">{{ $safe($item['unit'] ?? '') }}</td>
                        <td class="border-b p-1 text-left">
                            <p class="font-bold text-neutral-700">
                                {{ $safe($item['title'] ?? 'Item') }}
                            </p>
                            @if(!empty($item['description']))
                                <p class="text-neutral-600">{{ $item['description'] }}</p>
                            @endif
                        </td>
                        <td class="border-b p-1 text-right">{{ $formatMoney($item['unit_price']) }}</td>
                        <td class="border-b p-1 text-right">{{ rtrim(rtrim(number_format($item['vat_rate'], 2, ',', '.'), '0'), ',') }}%</td>
                        <td class="border-b p-1 pr-3 text-right">{{ $formatMoney($item['line_total']) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="border-b p-1 text-center text-slate-600">Geen items</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="max-width: 260px; margin-left: auto; margin-top: 0.75rem;">
            <table class="w-full border-collapse border-spacing-0 text-sm">
                <tbody>
                    <tr>
                        <td class="py-1 text-neutral-600">Subtotaal (excl. BTW)</td>
                        <td class="py-1 text-right font-bold">{{ $formatMoney($subtotal) }}</td>
                    </tr>
                    @foreach ($vatGroups as $rate => $group)
                        <tr>
                            <td class="py-1 text-neutral-600">BTW {{ rtrim(rtrim(number_format((float) $rate, 2, ',', '.'), '0'), ',') }}%</td>
                            <td class="py-1 text-right font-bold">{{ $formatMoney($group['vat']) }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td class="py-1 text-neutral-600">Totaal incl. BTW</td>
                        <td class="py-1 text-right font-bold">{{ $formatMoney($subTotalWithVat) }}</td>
                    </tr>
                    @if ($discountValue > 0)
                        <tr>
                            <td class="py-1 text-neutral-600">Korting
                                @if(in_array(strtolower((string) $discountType), ['percentage', 'percent'], true))
                                    ({{ rtrim(rtrim(number_format($toFloat($discountRaw), 2, ',', '.'), '0'), ',') }}%)
                                @endif
                            </td>
                            <td class="py-1 text-right font-bold text-red-500">- {{ $formatMoney($discountValue) }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td class="py-1 font-bold text-neutral-700 text-md">Grand Total</td>
                        <td class="py-1 text-right font-bold text-md">{{ $formatMoney($grandTotal) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    @if ($signatureUrl)
        <div class="px-10 py-4 text-sm text-neutral-700">
            <table class="w-full">
                <tr>
                    <td class="signature-wrapper"> {{-- align to right --}}
                        <div class="signature-container"> {{-- keep centered inside --}}
                            <p class="text-main font-bold">Handtekening klant</p>
                            <div style="margin-top: 0.5rem;">
                                <img src="{{ $signatureBase64 ?: $signatureUrl }}" alt="Handtekening">
                                <p class="mt-2 font-medium">{{ $safe(data_get($customer, 'name')) }}</p>
                            </div>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    @endif

    <div class="px-10 py-4 text-sm">
        <table class="inline-table">
            <tr>
                <td class="align-top" style="width:50%;padding-right:0.5rem;">
                    <div class="card-sm">
                        <p class="text-slate-500 text-xs font-bold">Uitsluitingen</p>
                        @if(!empty($exclusions))
                            <ul class="list-disc pl-4 mt-2 space-y-1">
                                @foreach ($exclusions as $exclusion)
                                    <li>{{ $safe(data_get($exclusion, 'description')) }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="mt-2 text-slate-500">Geen uitsluitingen opgegeven.</p>
                        @endif
                    </div>
                </td>
                <td class="align-top" style="width:50%;padding-left:0.5rem;">
                    <div class="card-sm">
                        <p class="text-slate-500 text-xs font-bold">Betaalvoorwaarden</p>
                        <table class="w-full" style="margin-top:0.5rem;">
                            <tr>
                                <td style="padding-right:0.25rem;">
                                    <p class="text-slate-500 text-xs">Methode</p>
                                    <p class="font-medium text-sm">{{ $paymentMethod }}</p>
                                </td>
                                <td style="padding-left:0.25rem;">
                                    <p class="text-slate-500 text-xs">Contant totaal</p>
                                    <p class="font-medium text-sm">{{ $formatMoney(data_get($payment, 'total_cash', 0)) }}</p>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding-top:0.4rem;padding-right:0.25rem;">
                                    <p class="text-slate-500 text-xs">Aantal termijnen</p>
                                    <p class="font-medium text-sm">{{ count($paymentTerms) }}</p>
                                </td>
                                <td style="padding-top:0.4rem;padding-left:0.25rem;">
                                    <p class="text-slate-500 text-xs">Totaal termijnen</p>
                                    <p class="font-medium text-sm">{{ $formatMoney($totalAmount) }}</p>
                                </td>
                            </tr>
                        </table>
                        @if(!empty($paymentTerms))
                            <div style="margin-top:0.75rem;">
                                <table class="w-full border-collapse" style="font-size:0.75rem;">
                                    <thead>
                                        <tr style="border-bottom:2px solid #ea580c;">
                                            <td class="font-bold text-main" style="padding:0.25rem 0.5rem 0.25rem 0;">Omschrijving</td>
                                            <td class="font-bold text-main text-center" style="padding:0.25rem;">Moment</td>
                                            <td class="font-bold text-main text-right" style="padding:0.25rem;">%</td>
                                            <td class="font-bold text-main text-right" style="padding:0.25rem 0 0.25rem 0.5rem;">Bedrag</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($paymentTerms as $term)
                                            <tr style="border-bottom:1px solid #e5e7eb;">
                                                <td style="padding:0.35rem 0.5rem 0.35rem 0;">{{ $safe(data_get($term, 'description')) }}</td>
                                                <td class="text-center" style="padding:0.35rem;">
                                                    <span style="font-size:0.7rem;color:#64748b;">
                                                        {{ $dueTypeLabels[strtolower((string) data_get($term, 'status', ''))] ?? $safe(data_get($term, 'status')) }}
                                                    </span>
                                                </td>
                                                <td class="text-right" style="padding:0.35rem;">{{ $formatPercentage(data_get($term, 'percentage', 0)) }}</td>
                                                <td class="text-right" style="padding:0.35rem 0 0.35rem 0.5rem;">{{ $formatMoney(data_get($term, 'total_price', 0)) }}</td>
                                            </tr>
                                        @endforeach
                                        <tr style="border-top:1px solid #cbd5e1;">
                                            <td colspan="2" class="font-bold text-right" style="padding:0.35rem 0.5rem 0.35rem 0;">Totaal</td>
                                            <td class="font-bold text-right" style="padding:0.35rem;">{{ $formatPercentage($totalPercentage) }}</td>
                                            <td class="font-bold text-right" style="padding:0.35rem 0 0.35rem 0.5rem;">{{ $formatMoney($totalAmount) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-slate-500 text-xs" style="margin-top:0.5rem;">Geen betaaltermijnen opgegeven.</p>
                        @endif
                    </div>
                </td>
            </tr>
        </table>
    </div>
@endsection
