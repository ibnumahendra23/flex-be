@extends('emails.layouts.base')

@php
    $company = $body ?? null;
    $companyName = data_get($company, 'name') ?: config('app.name');
    $contactEmail = data_get($company, 'email');
    $trialEndsAt = data_get($company, 'trial_ends_at') ?: data_get($company, 'subscriptions.0.trial_ends_at');
    $formattedTrialEndsAt = null;

    if ($trialEndsAt instanceof \Illuminate\Support\Carbon) {
        $formattedTrialEndsAt = $trialEndsAt->translatedFormat('d F Y');
    } elseif (!empty($trialEndsAt)) {
        try {
            $formattedTrialEndsAt = \Illuminate\Support\Carbon::parse($trialEndsAt)->translatedFormat('d F Y');
        } catch (\Throwable $th) {
            $formattedTrialEndsAt = $trialEndsAt;
        }
    }

    $packageName = data_get($company, 'package_items.name') ?: data_get($company, 'subscriptions.0.name');
    $title = __('Proefperiode verloopt binnenkort');
    $emailSubject = $emailTitle = $title;
    $intro = $formattedTrialEndsAt
        ? __('Hallo, je proefperiode eindigt op :date.', ['date' => e($formattedTrialEndsAt)])
        : __('Hallo, je proefperiode loopt binnenkort af.');
@endphp

@section('email-header')
    @include('emails.partials.header', [
        'title' => $title,
        'intro' => $intro,
    ])
@endsection

@section('email-body')
    <tr>
        <td align="left" style="padding:0;Margin:0;padding-right:20px;padding-left:20px;padding-bottom:30px">
            <table cellpadding="0" cellspacing="0" width="100%" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-spacing:0px">
                @if($packageName)
                    <tr>
                        <td align="left" style="padding:0;Margin:0;padding-bottom:15px">
                            <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                                Huidig pakket: <strong>{{ e($packageName) }}</strong>.
                            </p>
                        </td>
                    </tr>
                @endif
                <tr>
                    <td align="left" style="padding:0;Margin:0;padding-bottom:15px">
                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                            Kies een betaald pakket voordat de proefperiode afloopt om de dienst actief te houden.
                        </p>
                    </td>
                </tr>
                @if($contactEmail)
                    <tr>
                        <td align="left" style="padding:0;Margin:0;padding-bottom:15px">
                            <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                                Heb je hulp nodig? Neem contact met ons op via <a href="mailto:{{ e($contactEmail) }}">{{ e($contactEmail) }}</a>.
                            </p>
                        </td>
                    </tr>
                @endif
                <tr>
                    <td align="left" style="padding:0;Margin:0;padding-bottom:10px">
                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                            Bedankt dat je {{ e($companyName) }} hebt uitgeprobeerd.
                        </p>
                    </td>
                </tr>
                <tr>
                    <td align="left" style="padding:0;Margin:0;padding-top:10px">
                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#666666;font-size:14px">
                            {{ __('Negeer deze e-mail als deze niet voor jou bedoeld is.') }}
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
@endsection
