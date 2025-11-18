@extends('emails.layouts.base')

@php
    $title = __('Nieuwe lead via WordPress');
    $emailTitle = $emailSubject = $title;
    $emailIntro = __('Er is zojuist een lead aangemaakt voor :company via het gekoppelde WordPress formulier.', [
        'company' => $company->name,
    ]);
@endphp

@section('email-body')
    <tr>
        <td align="left" style="padding:0;Margin:0;padding-right:20px;padding-left:20px;padding-bottom:30px">
            <table cellpadding="0" cellspacing="0" width="100%" role="none"
                   style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-spacing:0px">
                <tr>
                    <td align="left" style="padding:0;Margin:0;padding-bottom:20px">
                        <h3 style="Margin:0;font-family:arial,'helvetica neue',helvetica,sans-serif;font-size:18px;line-height:24px;color:#0f172a">
                            {{ __('Lead gegevens') }}
                        </h3>
                        <table cellpadding="0" cellspacing="0" width="100%" role="presentation"
                               style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-spacing:0px">
                            <tr>
                                <td style="padding:4px 0;font-family:arial,'helvetica neue',helvetica,sans-serif;font-size:15px;color:#334155">
                                    <strong>{{ __('Naam:') }}</strong> {{ $lead->name }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding:4px 0;font-family:arial,'helvetica neue',helvetica,sans-serif;font-size:15px;color:#334155">
                                    <strong>{{ __('Email:') }}</strong> {{ $lead->email ?? '—' }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding:4px 0;font-family:arial,'helvetica neue',helvetica,sans-serif;font-size:15px;color:#334155">
                                    <strong>{{ __('Telefoon:') }}</strong> {{ $lead->phone ?? '—' }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding:4px 0;font-family:arial,'helvetica neue',helvetica,sans-serif;font-size:15px;color:#334155">
                                    <strong>{{ __('Status:') }}</strong>
                                    {{ ucfirst(str_replace('_', ' ', $lead->status)) }}
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                @if ($lead->address)
                    <tr>
                        <td style="padding:15px;background:#f8fafc;border-radius:8px;Margin:0 0 20px">
                            <h4 style="Margin:0 0 8px;font-family:arial,'helvetica neue',helvetica,sans-serif;font-size:16px;color:#0f172a">
                                {{ __('Adres') }}
                            </h4>
                            <p style="Margin:0;font-family:arial,'helvetica neue',helvetica,sans-serif;font-size:15px;color:#475569;line-height:22px">
                                {{ $lead->address->street }}
                                {{ $lead->address->house_number }}{{ $lead->address->house_number_addition }}
                                <br>
                                {{ $lead->address->postal_code }} {{ $lead->address->city }}
                                @if ($lead->address->province)
                                    <br>
                                    {{ $lead->address->province }}
                                @endif
                            </p>
                        </td>
                    </tr>
                @endif

                @if ($messageContent)
                    <tr>
                        <td style="padding:0;Margin:0;padding-bottom:20px">
                            <h4 style="Margin:0 0 8px;font-family:arial,'helvetica neue',helvetica,sans-serif;font-size:16px;color:#0f172a">
                                {{ __('Bericht van klant') }}
                            </h4>
                            <div style="background:#eef2ff;border-radius:8px;padding:15px;font-family:arial,'helvetica neue',helvetica,sans-serif;font-size:15px;color:#4338ca;line-height:22px">
                                {!! nl2br(e($messageContent)) !!}
                            </div>
                        </td>
                    </tr>
                @endif

                <tr>
                    <td style="padding-top:10px;font-family:arial,'helvetica neue',helvetica,sans-serif;font-size:14px;color:#475569;line-height:22px">
                        {{ __('Deze lead is automatisch toegevoegd aan je pipeline in Flexavi.') }}
                    </td>
                </tr>
            </table>
        </td>
    </tr>
@endsection
