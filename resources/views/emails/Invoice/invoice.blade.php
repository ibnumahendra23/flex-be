@extends('emails.layouts.base')

@php
    $companyName ??= config('app.name');
    $portalUrl ??= url('/');
    $invoiceLink ??= url('/');
    $title = __('Invoice');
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
                @include('emails.partials.button', [
                    'href' => $portalUrl,
                    'label' => __('Portal Invoice'),
                ])
                @include('emails.partials.button', [
                    'href' => $invoiceLink,
                    'label' => __('Link ke Stripe'),
                ])
                <tr>
                    <td align="left" style="padding:0;Margin:0;padding-top:20px">
                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                            {{ __('email.invitation.outro', ['app' => $companyName]) }}
                        </p>
                    </td>
                </tr>
                <tr>
                    <td align="left" style="padding:0;Margin:0;padding-top:10px;padding-bottom:10px">
                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#666666;font-size:14px">
                            {{ __('email.invitation.ignore_if_not_you') }}
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
@endsection
