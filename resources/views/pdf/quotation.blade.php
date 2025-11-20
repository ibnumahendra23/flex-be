@extends('pdf.layouts.document')

@section('title', 'Quotation')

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

    $customer = data_get($content, 'leads.0', []);
    if ($customer instanceof \Illuminate\Database\Eloquent\Model) {
        $customer = $customer->toArray();
    }

    $customerAddress = data_get($customer, 'address', []);
    if ($customerAddress instanceof \Illuminate\Database\Eloquent\Model) {
        $customerAddress = $customerAddress->toArray();
    }

    $items = data_get($content, 'quote_items', []);
    $quoteNumber = data_get($content, 'quote_number', '-');
    $plannedStart = data_get($content, 'planned_start_date');
    $expirationDate = data_get($content, 'expiration_date') ?? data_get($content, 'valid_until');
    $description = data_get($content, 'description');
    $notes = data_get($content, 'notes');
    $logoUrl = data_get($company, 'logo_url');
    $discountType = data_get($content, 'discount_type');
    $discountRaw = data_get($content, 'discount_amount', 0);
    $signatureUrl = data_get($content, 'customer_signature');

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
    $appEmail = env('APP_EMAIL');
    $appPhone = env('APP_PHONE');
    $appAddress = env('APP_ADDRESS');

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
@endphp
    <div class="px-10 py-4">
        <table class="w-full">
            <tr>
                <td class="align-top">
                    @if($logoBase64)
                        <img src="{{ $logoBase64 }}" style="height:48px;width:auto;" alt="Company logo">
                    @elseif(!empty($logoUrl))
                        <img src="{{ $logoUrl }}" style="height:48px;width:auto;" alt="Company logo">
                    @else
                        <p class="text-main font-bold" style="font-size: 1.25rem;">
                            {{ $safe(data_get($company, 'name'), $appName) }}
                        </p>
                    @endif
                </td>
                <td class="text-right align-top">
                    <p class="text-xl font-bold text-main tracking-wide">{{ $quoteNumber }}</p>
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
                            <p class="font-medium">{{ $formatAddress($customerAddress) }}</p>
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
                        <p class="font-medium">{{ $formatDate($plannedStart) }}</p>
                    </td>
                    <td class="align-top">
                        <p class="text-slate-500 text-xs font-bold">Vervaldatum</p>
                        <p class="font-medium">{{ $formatDate($expirationDate) }}</p>
                    </td>
                </tr>
                <tr>
                    <td class="align-top" style="padding-top:0.5rem;padding-right:0.5rem;">
                        <p class="text-slate-500 text-xs font-bold">Omschrijving</p>
                        <p class="font-medium whitespace-pre-line">{{ $safe($description) }}</p>
                    </td>
                    <td class="align-top" style="padding-top:0.5rem;">
                        <p class="text-slate-500 text-xs font-bold">Notities</p>
                        <p class="font-medium whitespace-pre-line">{{ $safe($notes) }}</p>
                    </td>
                </tr>
            </table>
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
                    <td></td>
                    <td class="signature-container">
                        <p class="text-main font-bold">Handtekening klant</p>
                        <div style="margin-top: 0.5rem;">
                            <img src="{{ $signatureBase64 ?: $signatureUrl }}" alt="Handtekening">
                            <p class="mt-2 font-medium">{{ $safe(data_get($customer, 'name')) }}</p>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    @endif

    <footer class="fixed bottom-0 left-0 bg-slate-100 w-full text-neutral-600 text-center text-xs py-3">
        {{ $safe($appName) }}
        @if($appEmail)
            <span class="text-slate-300 px-2">|</span>{{ $appEmail }}
        @endif
        @if($appPhone)
            <span class="text-slate-300 px-2">|</span>{{ $appPhone }}
        @endif
        @if($appAddress)
            <span class="text-slate-300 px-2">|</span>{{ $appAddress }}
        @endif
    </footer>
@endsection
