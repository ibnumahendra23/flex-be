@extends('pdf.layouts.document')

@section('title', $title ?? 'Appointment')

@section('content')
@php
    $payload = is_array($content ?? null) ? $content : [];
    $company = data_get($payload, 'company', []);
    if ($company instanceof \Illuminate\Database\Eloquent\Model) {
        $company = $company->toArray();
    }

    $contact = data_get($payload, 'customer', []);
    if ($contact instanceof \Illuminate\Database\Eloquent\Model) {
        $contact = $contact->toArray();
    }

    $contactAddress = data_get($contact, 'address', []);
    if ($contactAddress instanceof \Illuminate\Database\Eloquent\Model) {
        $contactAddress = $contactAddress->toArray();
    }

    $agendaItems = data_get($payload, 'agenda', data_get($payload, 'items', []));
    $appointmentNumber = data_get($payload, 'reference', data_get($payload, 'number', '-'));
    $appointmentDate = data_get($payload, 'date') ?? now();
    $location = data_get($payload, 'location');
    $status = data_get($payload, 'status');
    $logoUrl = data_get($company, 'logo_url');
    $notes = is_string($content ?? null) ? $content : (data_get($payload, 'notes') ?? data_get($payload, 'description'));

    $formatDate = function ($date) {
        if ($date instanceof \Illuminate\Support\Carbon) {
            return $date->format('d F Y');
        }

        return $date ? \Illuminate\Support\Carbon::parse($date)->format('d F Y') : '-';
    };

    $safe = function ($value, $fallback = '-') {
        return $value !== null && $value !== '' ? $value : $fallback;
    };
@endphp
    <div class="px-14 py-6">
        <table class="w-full border-collapse border-spacing-0">
            <tbody>
                <tr>
                    <td class="w-full align-top">
                        <div>
                            @if(!empty($logoUrl))
                                <img src="{{ $logoUrl }}" class="h-12" alt="Company logo">
                            @else
                                <p class="text-main font-bold" style="font-size: 1.25rem;">
                                    {{ $safe(data_get($company, 'name'), config('app.name')) }}
                                </p>
                            @endif
                        </div>
                    </td>
                    <td class="align-top">
                        <div class="text-sm">
                            <table class="border-collapse border-spacing-0">
                                <tbody>
                                    <tr>
                                        <td class="border-r pr-4">
                                            <div>
                                                <p class="whitespace-nowrap text-slate-400 text-right">Appointment date</p>
                                                <p class="whitespace-nowrap font-bold text-main text-right">{{ $formatDate($appointmentDate) }}</p>
                                            </div>
                                        </td>
                                        <td class="pl-4">
                                            <div>
                                                <p class="whitespace-nowrap text-slate-400 text-right">Reference #</p>
                                                <p class="whitespace-nowrap font-bold text-main text-right">{{ $appointmentNumber }}</p>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="border-r pr-4">
                                            <div>
                                                <p class="whitespace-nowrap text-slate-400 text-right">Location</p>
                                                <p class="whitespace-nowrap font-bold text-main text-right">{{ $safe($location) }}</p>
                                            </div>
                                        </td>
                                        <td class="pl-4">
                                            <div>
                                                <p class="whitespace-nowrap text-slate-400 text-right">Status</p>
                                                <p class="whitespace-nowrap font-bold text-main text-right">
                                                    {{ strtoupper((string) $status) ?: '-' }}
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="bg-slate-100 px-14 py-6 text-sm">
        <table class="w-full border-collapse border-spacing-0">
            <tbody>
                <tr>
                    <td class="w-1/2 align-top">
                        <div class="text-sm text-neutral-600">
                            <p class="font-bold text-main">Organized by</p>
                            <p>{{ $safe(data_get($company, 'name'), config('app.name')) }}</p>
                            <p>{{ $safe(data_get($company, 'email'), config('mail.from.address')) }}</p>
                            <p>{{ $safe(data_get($company, 'phone')) }}</p>
                        </div>
                    </td>
                    <td class="w-1/2 align-top text-right">
                        <div class="text-sm text-neutral-600">
                            <p class="font-bold text-main">Attendee</p>
                            <p>{{ $safe(data_get($contact, 'name')) }}</p>
                            <p>{{ $safe(data_get($contact, 'email')) }}</p>
                            <p>{{ $safe(data_get($contact, 'phone')) }}</p>
                            <p>{{ $safe(data_get($contactAddress, 'street')) }} {{ $safe(data_get($contactAddress, 'house_number')) }}</p>
                            <p>{{ $safe(data_get($contactAddress, 'postal_code')) }} {{ $safe(data_get($contactAddress, 'city')) }}</p>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="px-14 py-10 text-sm text-neutral-700">
        <table class="w-full border-collapse border-spacing-0">
            <thead>
                <tr>
                    <td class="border-b-2 border-main pb-3 pl-3 font-bold text-main">#</td>
                    <td class="border-b-2 border-main pb-3 pl-2 font-bold text-main">Agenda</td>
                    <td class="border-b-2 border-main pb-3 pl-2 text-right font-bold text-main">Owner</td>
                    <td class="border-b-2 border-main pb-3 pl-2 text-center font-bold text-main">Start</td>
                    <td class="border-b-2 border-main pb-3 pl-2 text-center font-bold text-main">End</td>
                    <td class="border-b-2 border-main pb-3 pl-2 pr-3 text-right font-bold text-main">Status</td>
                </tr>
            </thead>
            <tbody>
                @forelse ($agendaItems as $index => $item)
                    @php
                        $owner = data_get($item, 'owner');
                        if ($owner instanceof \Illuminate\Database\Eloquent\Model) {
                            $owner = $owner->toArray();
                        }
                    @endphp
                    <tr>
                        <td class="border-b py-3 pl-3">{{ $index + 1 }}.</td>
                        <td class="border-b py-3 pl-2">
                            <p class="font-bold text-neutral-700">{{ data_get($item, 'title', 'Agenda item') }}</p>
                            <p class="text-neutral-600">{{ data_get($item, 'description', 'No description provided') }}</p>
                        </td>
                        <td class="border-b py-3 pl-2 text-right">{{ $safe(data_get($owner, 'name')) }}</td>
                        <td class="border-b py-3 pl-2 text-center">{{ $formatDate(data_get($item, 'start')) }}</td>
                        <td class="border-b py-3 pl-2 text-center">{{ $formatDate(data_get($item, 'end')) }}</td>
                        <td class="border-b py-3 pl-2 pr-3 text-right">{{ strtoupper((string) data_get($item, 'status', '-')) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="border-b py-3 pl-3 text-center text-slate-400">No appointment agenda available.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-14 text-sm text-neutral-700">
        <p class="text-main font-bold">Notes</p>
        <p class="italic">{{ $notes ?? 'Appointment outline will be shared soon.' }}</p>
    </div>

    <footer class="fixed bottom-0 left-0 bg-slate-100 w-full text-neutral-600 text-center text-xs py-3">
        {{ $safe(data_get($company, 'name'), config('app.name')) }}
        <span class="text-slate-300 px-2">|</span>
        {{ $safe(data_get($company, 'email'), config('mail.from.address')) }}
        <span class="text-slate-300 px-2">|</span>
        {{ $safe(data_get($company, 'phone')) }}
    </footer>
@endsection
