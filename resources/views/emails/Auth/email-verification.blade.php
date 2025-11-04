@extends('emails.layouts.base')

@php
    $companyName = config('app.name');
    $title = __('email.verification.subject');
    $emailSubject = $emailTitle = $title;
    $intro = __('email.verification.hello', ['name' => e($user->name)]);
    $verificationCode = $user->email_verification_code ?? null;
    $verifyUrl = $verifyUrl ?? config('app.frontend_url');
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
                            {{ __('email.verification.line1') }}
                        </p>
                    </td>
                </tr>
                @if(!empty($verifyUrl))
                    @include('emails.partials.button', [
                        'href' => $verifyUrl,
                        'label' => __('email.verification.action'),
                    ])
                @endif
                @if($verificationCode)
                    <tr>
                        <td align="center" style="padding:0;Margin:0;padding-top:20px;padding-bottom:20px">
                            <table cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-spacing:0px;width:100%;max-width:360px;background-color:#f3f4f6;border-radius:8px">
                                <tr>
                                    <td align="center" style="padding:15px;Margin:0">
                                        <p style="Margin:0 0 10px 0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#4b5563;font-size:14px;text-transform:uppercase;font-weight:700">
                                            {{ __('email.welcome_user.verification_label') }}
                                        </p>
                                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:2px;color:#111827;font-size:24px;font-weight:bold">
                                            {{ $verificationCode }}
                                        </p>
                                        <p style="Margin:10px 0 0 0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:20px;letter-spacing:0;color:#333333;font-size:14px">
                                            {{ __('email.welcome_user.verification_note') }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                @endif
                <tr>
                    <td align="left" style="padding:0;Margin:0;padding-bottom:15px">
                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                            {{ __('email.verification.line2') }}
                        </p>
                    </td>
                </tr>
                <tr>
                    <td align="left" style="padding:0;Margin:0;padding-bottom:15px">
                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                            {{ __('email.verification.thanks') }}
                        </p>
                    </td>
                </tr>
                <tr>
                    <td align="left" style="padding:0;Margin:0;padding-top:10px">
                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#666666;font-size:14px">
                            {{ __('email.verification.ignore_if_not_you') }}
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
@endsection
