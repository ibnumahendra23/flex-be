@extends('emails.layouts.base')

@php
    $dashboardLink = $dashboardUrl ?: config('app.frontend_url');

    if (empty($dashboardLink)) {
        $dashboardLink = url('/');
    }

    $verificationCode = $verificationCode ?? null;
    $supportEmail = $supportEmail ?? config('mail.from.address');
    $supportPhone = $supportPhone ?? null;
    $companyName = $companyName ?? config('app.name');
    $logoUrl = $logoUrl ?? asset('assets/img/emails/logo.png');

    $intro = __('email.welcome_user.intro', [
        'name' => $user->name,
        'app' => $companyName,
        'email' => $user->email,
    ]);

    if ($verificationCode) {
        $intro .= '<br><br><strong>' . __('email.welcome_user.verification_label') . '</strong> '
            . __('email.welcome_user.verification_value', ['code' => $verificationCode])
            . '<br>' . __('email.welcome_user.verification_note');
    }

    $supportEmailHtml = $supportEmail
        ? '<a href="mailto:' . e($supportEmail) . '">' . e($supportEmail) . '</a>'
        : null;

    $supportPhoneHtml = null;
    if ($supportPhone) {
        $supportPhoneHref = preg_replace('/[^+\d]/', '', $supportPhone);
        $supportPhoneHtml = '<a href="tel:' . e($supportPhoneHref) . '">' . e($supportPhone) . '</a>';
    }

    $supportLine = $supportPhoneHtml
        ? __('email.welcome_user.support_prompt', ['email' => $supportEmailHtml, 'phone' => $supportPhoneHtml])
        : __('email.welcome_user.support_prompt_email_only', ['email' => $supportEmailHtml]);
@endphp

@section('email-header')
    @include('emails.partials.header', [
        'logoUrl' => $logoUrl,
        'title' => __('email.welcome_user.title', ['name' => $user->name]),
        'intro' => $intro,
    ])
@endsection

@section('email-body')
    <tr>
        <td align="left" style="padding:0;Margin:0;padding-right:20px;padding-left:20px;padding-bottom:10px">
            <table cellpadding="0" cellspacing="0" width="100%" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-spacing:0px">
                <tr>
                    <td align="center" valign="top" style="padding:0;Margin:0;width:560px">
                        <table cellpadding="0" cellspacing="0" width="100%" role="presentation" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-spacing:0px;border-radius:5px;border-collapse:separate">
                            <tr>
                                <td align="center" style="padding:0;Margin:0;padding-top:10px;padding-bottom:10px">
                                    <span class="es-button-border" style="border-style:solid;border-color:#2CB543;background:#5C68E2;border-width:0px;display:inline-block;border-radius:6px;width:auto">
                                        <a href="{{ $dashboardLink }}" target="_blank" class="es-button" style="mso-style-priority:100 !important;text-decoration:none !important;mso-line-height-rule:exactly;color:#FFFFFF;font-size:20px;padding:10px 30px 10px 30px;display:inline-block;background:#5C68E2;border-radius:6px;font-family:arial, 'helvetica neue', helvetica, sans-serif;font-weight:normal;font-style:normal;line-height:24px;width:auto;text-align:center;letter-spacing:0;mso-padding-alt:0;mso-border-alt:10px solid #5C68E2;border-left-width:30px;border-right-width:30px">
                                            {{ __('email.welcome_user.action') }}
                                        </a>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td align="left" style="padding:0;Margin:0;padding-bottom:10px;padding-top:20px">
                                    <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:21px;letter-spacing:0;color:#333333;font-size:16px">
                                        {{ __('email.welcome_user.cta_description') }}
                                    </p>
                                    <p style="Margin:15px 0 0 0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:21px;letter-spacing:0;color:#333333;font-size:16px">
                                        {!! $supportLine !!}
                                    </p>
                                    <p style="Margin:25px 0 0 0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:21px;letter-spacing:0;color:#333333;font-size:16px">
                                        {{ __('email.welcome_user.signoff') }}
                                    </p>
                                    <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:21px;letter-spacing:0;color:#333333;font-size:16px">
                                        {{ __('email.welcome_user.team', ['app' => $companyName]) }}
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
@endsection
