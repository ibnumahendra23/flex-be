@extends('emails.layouts.base')

@php
    $company = $body ?? null;
    $companyName = data_get($company, 'name') ?: config('app.name');
    $contactEmail = data_get($company, 'email');
    $title = __('Pembayaran Invoice Gagal');
    $emailSubject = $emailTitle = $title;
    $intro = __('Halo, kami mengalami kendala saat memproses pembayaran terbaru Anda.');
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
                            Pembayaran langganan tidak berhasil diproses. Mohon perbarui metode pembayaran Anda untuk menghindari gangguan layanan.
                        </p>
                    </td>
                </tr>
                @if($contactEmail)
                    <tr>
                        <td align="left" style="padding:0;Margin:0;padding-bottom:15px">
                            <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                                Jika Anda membutuhkan bantuan, balas email ini atau hubungi kami di <a href="mailto:{{ e($contactEmail) }}">{{ e($contactEmail) }}</a>.
                            </p>
                        </td>
                    </tr>
                @endif
                <tr>
                    <td align="left" style="padding:0;Margin:0;padding-bottom:10px">
                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                            Terima kasih telah menggunakan layanan {{ e($companyName) }}.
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
