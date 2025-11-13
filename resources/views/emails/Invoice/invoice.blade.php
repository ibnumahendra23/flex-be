@extends('emails.layouts.base')

@php
    $invoiceLink ??= url('/');
    $title = __('Factuur');
    $emailSubject = $emailTitle = $title;
    $messageBody = $body ?? null;
@endphp

@section('email-header')
    @include('emails.partials.header', [
        'title' => $title,
    ])
@endsection

@section('email-body')
    <tr>
        <td align="left" style="padding:0;Margin:0;padding-right:20px;padding-left:20px;padding-bottom:30px">
            <table cellpadding="0" cellspacing="0" width="100%" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-spacing:0px">
                @if(!empty($messageBody))
                    <tr>
                        <td align="left" style="padding:0;Margin:0;padding-bottom:15px">
                            <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                                {!! nl2br(e($messageBody)) !!}
                            </p>
                        </td>
                    </tr>
                @endif
                @if(!empty($portalUrl))
                    @include('emails.partials.button', [
                        'href' => $portalUrl,
                        'label' => __('Factuurportaal'),
                    ])
                @endif
                @include('emails.partials.button', [
                    'href' => $invoiceLink,
                    'label' => __('Link naar Stripe'),
                ])
            </table>
        </td>
    </tr>
@endsection
