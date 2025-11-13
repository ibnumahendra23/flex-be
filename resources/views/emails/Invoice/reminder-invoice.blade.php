@extends('emails.layouts.base')

@php
    $defaultCompanyName = config('app.name');
    $companyName = data_get($mainCompany ?? null, 'name') ?: $defaultCompanyName;
    $customerName = data_get($lead ?? null, 'name') ?: data_get($lead ?? null, 'contact_name');
    $customerName = $customerName ?: __('Klant');
    $invoiceNumber = data_get($invoice ?? null, 'invoice_number');
    $paymentLink = $paymentUrl ?? data_get($invoice ?? null, 'hosted_invoice_url');
    $dueDate = data_get($invoice ?? null, 'payment_date') ?: data_get($invoice ?? null, 'expiration_date');
    $formattedDueDate = null;

    if ($dueDate instanceof \Illuminate\Support\Carbon) {
        $formattedDueDate = $dueDate->translatedFormat('d F Y');
    } elseif (!empty($dueDate)) {
        try {
            $formattedDueDate = \Illuminate\Support\Carbon::parse($dueDate)->translatedFormat('d F Y');
        } catch (\Throwable $th) {
            $formattedDueDate = $dueDate;
        }
    }

    $title = __('Factuurherinnering');
    $emailSubject = $emailTitle = $title;
    $intro = 'Hallo ' . e($customerName) . ',';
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
                <tr>
                    <td align="left" style="padding:0;Margin:0;padding-bottom:15px">
                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                            We willen je eraan herinneren dat je factuur{{ $invoiceNumber ? ' met nummer ' . e($invoiceNumber) : '' }} binnenkort vervalt{{ $formattedDueDate ? ' op ' . e($formattedDueDate) : '' }}.
                        </p>
                    </td>
                </tr>
                <tr>
                    <td align="left" style="padding:0;Margin:0;padding-bottom:15px">
                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                            Je kunt alle details bekijken en direct betalen via de link hieronder.
                        </p>
                    </td>
                </tr>
                @if(!empty($paymentLink))
                    @include('emails.partials.button', [
                        'href' => $paymentLink,
                        'label' => __('Factuur bekijken'),
                    ])
                @else
                    <tr>
                        <td align="left" style="padding:0;Margin:0;padding-bottom:15px">
                            <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                                Neem contact met ons op om een nieuwe betaallink te ontvangen.
                            </p>
                        </td>
                    </tr>
                @endif
                <tr>
                    <td align="left" style="padding:0;Margin:0;padding-bottom:15px">
                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                            Heb je al betaald, negeer deze e-mail dan.
                        </p>
                    </td>
                </tr>
                <tr>
                    <td align="left" style="padding:0;Margin:0;padding-bottom:15px">
                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                            Bedankt voor je vertrouwen!
                        </p>
                    </td>
                </tr>
                <tr>
                    <td align="left" style="padding:0;Margin:0;padding-bottom:10px">
                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                            Met vriendelijke groet,<br>
                            Team {{ e($companyName) }}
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
