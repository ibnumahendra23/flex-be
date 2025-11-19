@extends('pdf.layouts.document')

@section('title', 'Agreement')

@section('content')
@php
    $company = data_get($content, 'company', []);
    if ($company instanceof \Illuminate\Database\Eloquent\Model) {
        $company = $company->toArray();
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

    $address = data_get($content, 'address', []);
    if ($address instanceof \Illuminate\Database\Eloquent\Model) {
        $address = $address->toArray();
    }

    $quotes = data_get($content, 'quotes', []);
    if ($quotes instanceof \Illuminate\Support\Collection) {
        $quotes = $quotes->toArray();
    }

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
    $statusKey = strtolower((string) data_get($content, 'status', ''));
    $createdAt = data_get($content, 'created_at');

    $exclusions = data_get($content, 'exclusions', data_get($content, 'agremeent_exclusions', []));
    if ($exclusions instanceof \Illuminate\Support\Collection) {
        $exclusions = $exclusions->toArray();
    }

    $payment = data_get($content, 'payment', []);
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

    $leadNames = implode(', ', array_filter(array_map(fn ($lead) => $lead['name'] ?? null, $leads)));
    $leadEmail = data_get($leads, '0.email');
    $leadPhone = data_get($leads, '0.phone');
    $quoteNumber = data_get($quotes, '0.quote_number');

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
    $paymentMethod = $paymentMethodLabels[$payment['payment_method'] ?? ''] ?? $safe($payment['payment_method'] ?? null);
    $paymentTerms = $payment['terms'] ?? [];
    $totalPercentage = array_reduce($paymentTerms, fn ($carry, $term) => $carry + $toFloat(data_get($term, 'percentage', 0)), 0);
    $totalAmount = array_reduce($paymentTerms, fn ($carry, $term) => $carry + $toFloat(data_get($term, 'total_price', 0)), 0);

    $formatPercentage = function ($value) use ($toFloat) {
        $number = $toFloat($value);
        if (abs($number - round($number)) < 0.00001) {
            return number_format($number, 0, ',', '.') . '%';
        }
        return rtrim(rtrim(number_format($number, 2, ',', '.'), '0'), ',') . '%';
    };
@endphp
    <div class="px-14 py-6">
        <div class="flex items-start justify-between">
            <div>
                @if(!empty($logoUrl))
                    <img src="{{ $logoUrl }}" class="h-12" alt="Company logo">
                @else
                    <p class="text-main font-bold" style="font-size: 1.5rem;">
                        {{ $safe(data_get($company, 'name'), config('app.name')) }}
                    </p>
                @endif
                <p class="text-slate-400 text-sm mt-2">Werkovereenkomst {{ $agreementNumber }}</p>
            </div>
            <div class="text-right text-sm text-neutral-600">
                <p class="font-bold text-main">Werkovereenkomst details</p>
                <p>Startdatum: {{ $formatDate($startDate) }}</p>
                <p>Garantie: {{ $safe($warranty) }} jaar</p>
                <p>Bewerkt op: {{ $formatDate($createdAt) }}</p>
            </div>
        </div>
    </div>

    <div class="px-14 grid grid-cols-1 lg:grid-cols-2 gap-6 text-sm">
        <div class="border rounded-xl px-6 py-5">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wide">Klant</p>
            <div class="mt-4 space-y-3">
                <div>
                    <p class="text-slate-400 text-xs uppercase">Klant</p>
                    <p class="font-bold text-main">{{ $leadNames ?: '-' }}</p>
                </div>
                <div>
                    <p class="text-slate-400 text-xs uppercase">Email</p>
                    <p class="font-medium">{{ $safe($leadEmail) }}</p>
                </div>
                <div>
                    <p class="text-slate-400 text-xs uppercase">Phone</p>
                    <p class="font-medium">{{ $safe($leadPhone) }}</p>
                </div>
                <div>
                    <p class="text-slate-400 text-xs uppercase">Address</p>
                    <p class="font-medium">{{ $formatAddress($address) }}</p>
                </div>
            </div>
        </div>

        <div class="border rounded-xl px-6 py-5">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wide">Werkovereenkomst details</p>
            <div class="mt-4 space-y-3">
                <div>
                    <p class="text-slate-400 text-xs uppercase">Status</p>
                    <p class="font-bold text-main">{{ $statusLabel }}</p>
                </div>
                <div>
                    <p class="text-slate-400 text-xs uppercase">Werkovereenkomst nummer</p>
                    <p class="font-medium">{{ $safe($quoteNumber) }}</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-slate-400 text-xs uppercase">Startdatum</p>
                        <p class="font-medium">{{ $formatDate($startDate) }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 text-xs uppercase">Garantie</p>
                        <p class="font-medium">{{ $safe($warranty) }} jaar</p>
                    </div>
                </div>
                <div>
                    <p class="text-slate-400 text-xs uppercase">Omschrijving</p>
                    <p class="font-medium whitespace-pre-line">{{ $safe($description) }}</p>
                </div>
                <div>
                    <p class="text-slate-400 text-xs uppercase">Omschrijving werk</p>
                    <p class="font-medium whitespace-pre-line">{{ $safe($descriptionWork) }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="px-14 py-6">
        <div class="border rounded-xl px-6 py-5">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wide">Algemene voorwaarden</p>
            <p class="mt-3 text-sm text-neutral-700 whitespace-pre-line">{{ $safe($generalTerms) }}</p>
        </div>
    </div>

    <div class="px-14 py-10 text-sm text-neutral-700">
        <table class="w-full border-collapse border-spacing-0">
            <thead>
                <tr>
                    <td class="border-b-2 border-main pb-3 pl-3 font-bold text-main">Aantal</td>
                    <td class="border-b-2 border-main pb-3 pl-2 font-bold text-main">Eenheid</td>
                    <td class="border-b-2 border-main pb-3 pl-2 font-bold text-main">Product/Dienst</td>
                    <td class="border-b-2 border-main pb-3 pl-2 text-right font-bold text-main">Eenheidsprijs</td>
                    <td class="border-b-2 border-main pb-3 pl-2 text-center font-bold text-main">BTW %</td>
                    <td class="border-b-2 border-main pb-3 pl-2 pr-3 text-right font-bold text-main">Regel totaal</td>
                </tr>
            </thead>
            <tbody>
                @forelse ($preparedItems as $item)
                    <tr>
                        <td class="border-b py-3 pl-3 text-center">{{ $formatQuantity($item['quantity']) }}</td>
                        <td class="border-b py-3 pl-2">{{ $safe($item['unit'] ?? '') }}</td>
                        <td class="border-b py-3 pl-2">
                            <p class="font-bold text-neutral-700">
                                {{ $safe($item['title'] ?? 'Item') }}
                                @if(!empty($item['product']))
                                    ({{ $item['product'] }})
                                @endif
                            </p>
                            @if(!empty($item['description']))
                                <p class="text-neutral-600">{{ $item['description'] }}</p>
                            @endif
                        </td>
                        <td class="border-b py-3 pl-2 text-right">{{ $formatMoney($item['unit_price']) }}</td>
                        <td class="border-b py-3 pl-2 text-center">{{ rtrim(rtrim(number_format($item['vat_rate'], 2, ',', '.'), '0'), ',') }}%</td>
                        <td class="border-b py-3 pl-2 pr-3 text-right">{{ $formatMoney($item['line_total']) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="border-b py-3 pl-3 text-center text-slate-400">Geen items</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="max-width: 280px; margin-left: auto; margin-top: 1.5rem;">
            <table class="w-full border-collapse border-spacing-0 text-sm">
                <tbody>
                    <tr>
                        <td class="py-1 text-neutral-600">Subtotaal (excl. BTW)</td>
                        <td class="py-1 text-right font-bold text-main">{{ $formatMoney($subtotal) }}</td>
                    </tr>
                    @foreach ($vatGroups as $rate => $group)
                        <tr>
                            <td class="py-1 text-neutral-600">BTW {{ rtrim(rtrim(number_format((float) $rate, 2, ',', '.'), '0'), ',') }}%</td>
                            <td class="py-1 text-right font-bold text-main">{{ $formatMoney($group['vat']) }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td class="py-1 text-neutral-600">Totaal incl. BTW</td>
                        <td class="py-1 text-right font-bold text-main">{{ $formatMoney($subTotalWithVat) }}</td>
                    </tr>
                    @if ($discountValue > 0)
                        <tr>
                            <td class="py-1 text-neutral-600">Korting
                                @if(in_array(strtolower((string) $discountType), ['percentage', 'percent'], true))
                                    ({{ rtrim(rtrim(number_format($toFloat($discountRaw), 2, ',', '.'), '0'), ',') }}%)
                                @endif
                            </td>
                            <td class="py-1 text-right font-bold text-main">- {{ $formatMoney($discountValue) }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td class="py-1 font-bold text-neutral-700">Grand Total</td>
                        <td class="py-1 text-right font-bold text-neutral-700">{{ $formatMoney($grandTotal) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="px-14 grid grid-cols-1 lg:grid-cols-2 gap-6 text-sm text-neutral-700">
        <div class="border rounded-xl px-6 py-5">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wide">Uitsluitingen</p>
            <div class="mt-4">
                @if(!empty($exclusions))
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($exclusions as $exclusion)
                            <li>{{ data_get($exclusion, 'description') }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-sm text-slate-500">Er zijn geen uitsluitingen van toepassing op deze werkovereenkomst.</p>
                @endif
            </div>
        </div>

        <div class="border rounded-xl px-6 py-5">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wide">Betaalvoorwaarden</p>
            <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <p class="text-slate-400 text-xs uppercase">Betaalmethode</p>
                    <p class="font-medium">{{ $paymentMethod }}</p>
                </div>
                <div>
                    <p class="text-slate-400 text-xs uppercase">Contant totaal</p>
                    <p class="font-medium">{{ $formatMoney(data_get($payment, 'total_cash', 0)) }}</p>
                </div>
                <div>
                    <p class="text-slate-400 text-xs uppercase">Aantal termijnen</p>
                    <p class="font-medium">{{ count($paymentTerms) }}</p>
                </div>
            </div>

            <div class="mt-4 w-full overflow-hidden rounded-lg border">
                <table class="w-full text-sm">
                    <thead class="bg-slate-100 text-slate-600">
                        <tr>
                            <th class="px-3 py-2 text-left font-semibold">Omschrijving</th>
                            <th class="px-3 py-2 text-left font-semibold">Vervaldatum</th>
                            <th class="px-3 py-2 text-right font-semibold">Percentage</th>
                            <th class="px-3 py-2 text-right font-semibold">Bedrag</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($paymentTerms as $term)
                            <tr class="border-t">
                                <td class="px-3 py-2">
                                    <p class="font-medium">{{ data_get($term, 'description', '-') }}</p>
                                </td>
                                <td class="px-3 py-2">
                                    <span class="inline-flex rounded-full border px-2 py-0.5 text-xs text-slate-500">
                                        {{ $dueTypeLabels[strtolower((string) data_get($term, 'status', ''))] ?? $safe(data_get($term, 'status')) }}
                                    </span>
                                </td>
                                <td class="px-3 py-2 text-right">{{ $formatPercentage(data_get($term, 'percentage', 0)) }}</td>
                                <td class="px-3 py-2 text-right">{{ $formatMoney(data_get($term, 'total_price', 0)) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-3 py-4 text-center text-slate-500">Geen betaaltermijnen</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if(!empty($paymentTerms))
                        <tfoot>
                            <tr class="border-t bg-slate-50">
                                <td colspan="2" class="px-3 py-2 text-right font-semibold">Totaal</td>
                                <td class="px-3 py-2 text-right font-semibold">{{ $formatPercentage($totalPercentage) }}</td>
                                <td class="px-3 py-2 text-right font-semibold">{{ $formatMoney($totalAmount) }}</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <footer class="fixed bottom-0 left-0 bg-slate-100 w-full text-neutral-600 text-center text-xs py-3">
        {{ $safe(data_get($company, 'name'), config('app.name')) }}
        <span class="text-slate-300 px-2">|</span>
        {{ $safe(data_get($company, 'email'), config('mail.from.address')) }}
        <span class="text-slate-300 px-2">|</span>
        {{ $safe(data_get($company, 'phone')) }}
    </footer>
@endsection
