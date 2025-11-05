@extends('emails.layouts.base')

@php
    $company = $body ?? null;
    $companyName = data_get($company, 'name') ?: config('app.name');
    $contactEmail = data_get($company, 'email');
    $subscriptionPlan = data_get($subscription ?? null, 'stripe_price');
    $subscriptionStatus = data_get($subscription ?? null, 'stripe_status');
    $title = __('Pengingat Pembayaran Langganan');
    $emailSubject = $emailTitle = $title;
    $intro = __('Halo, pembayaran langganan Anda belum kami terima.');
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
                            Kami belum menerima pembayaran terbaru untuk langganan{{ $subscriptionPlan ? ' dengan paket ' . e($subscriptionPlan) : '' }}.
                        </p>
                    </td>
                </tr>
                @if($subscriptionStatus)
                    <tr>
                        <td align="left" style="padding:0;Margin:0;padding-bottom:15px">
                            <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                                Status langganan saat ini: <strong>{{ e(strtoupper($subscriptionStatus)) }}</strong>.
                            </p>
                        </td>
                    </tr>
                @endif
                <tr>
                    <td align="left" style="padding:0;Margin:0;padding-bottom:15px">
                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                            Mohon selesaikan pembayaran Anda secepatnya agar layanan tetap aktif.
                        </p>
                    </td>
                </tr>
                @if($contactEmail)
                    <tr>
                        <td align="left" style="padding:0;Margin:0;padding-bottom:15px">
                            <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                                Butuh bantuan? Hubungi kami di <a href="mailto:{{ e($contactEmail) }}">{{ e($contactEmail) }}</a>.
                            </p>
                        </td>
                    </tr>
                @endif
                <tr>
                    <td align="left" style="padding:0;Margin:0;padding-bottom:10px">
                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                            Terima kasih atas perhatian Anda.
                        </p>
                    </td>
                </tr>
                <tr>
                    <td align="left" style="padding:0;Margin:0;padding-top:10px">
                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#666666;font-size:14px">
                            {{ __('email.invitation.ignore_if_not_you') }}
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
@endsection
