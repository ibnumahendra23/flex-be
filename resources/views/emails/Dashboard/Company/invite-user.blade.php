@extends('emails.layouts.base')

@php
    $companyName = config('app.name');
    $title = __('email.GLOBAL.INTRO-WITH-NAME', ['name' => $user->name]);
    $emailSubject = $emailTitle = $title;
    $intro = __('email.USER.EMAIL-VERIFICATION.CONTENT');
    $verificationCode = $user->email_verification_code ?? null;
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
                @if($verificationCode)
                    <tr>
                        <td align="center" style="padding:0;Margin:0;padding-top:10px;padding-bottom:20px">
                            <table cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-spacing:0px;width:100%;max-width:360px;background-color:#f3f4f6;border-radius:8px">
                                <tr>
                                    <td align="center" style="padding:15px;Margin:0">
                                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:2px;color:#111827;font-size:24px;font-weight:bold">
                                            {{ $verificationCode }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                @endif
                <tr>
                    <td align="left" style="padding:0;Margin:0;padding-top:10px">
                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                            {!! __('email.GLOBAL.OUTRO-WITH-NAME', ['name' => $companyName]) !!}
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
@endsection
