@extends('emails.layouts.base')

@php
    $companyName = $companyName ?? config('app.name');
    $supportEmail = $supportEmail ?? config('mail.from.address');
    $supportPhone = $supportPhone ?? null;
    $logoUrl = $logoUrl ?? asset('assets/img/emails/logo.png');

    $resetUrl = $resetUrl
        ?? (function () use ($token, $user) {
            $frontend = config('app.frontend_url');
            if ($frontend) {
                return rtrim($frontend, '/') . '/reset-password?token=' . urlencode($token) . '&email=' . urlencode($user->email);
            }

            return url("/password/reset/{$token}?email=" . urlencode($user->email));
        })();

    $intro = __('email.password_reset.hello', ['name' => $user->name]) . '<br>' . __('email.password_reset.line1');
    $ctaDescription = __('email.password_reset.line2');
    $thanks = __('email.password_reset.thanks', ['name' => $companyName]);
    $ignore = __('email.password_reset.ignore_if_not_you');

    $supportEmailHtml = $supportEmail
        ? '<a href="mailto:' . e($supportEmail) . '">' . e($supportEmail) . '</a>'
        : null;

    $supportPhoneHtml = null;
    if ($supportPhone) {
        $supportPhoneHref = preg_replace('/[^+\d]/', '', $supportPhone);
        $supportPhoneHtml = '<a href="tel:' . e($supportPhoneHref) . '">' . e($supportPhone) . '</a>';
    }

    $supportLine = null;
    if ($supportEmailHtml && $supportPhoneHtml) {
        $supportLine = __('email.welcome_user.support_prompt', ['email' => $supportEmailHtml, 'phone' => $supportPhoneHtml]);
    } elseif ($supportEmailHtml) {
        $supportLine = __('email.welcome_user.support_prompt_email_only', ['email' => $supportEmailHtml]);
    }
@endphp

@section('email-header')
    @include('emails.partials.header', [
        'logoUrl' => $logoUrl,
        'title' => __('email.password_reset.subject'),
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
                                        <a href="{{ $resetUrl }}" target="_blank" class="es-button" style="mso-style-priority:100 !important;text-decoration:none !important;mso-line-height-rule:exactly;color:#FFFFFF;font-size:20px;padding:10px 30px 10px 30px;display:inline-block;background:#5C68E2;border-radius:6px;font-family:arial, 'helvetica neue', helvetica, sans-serif;font-weight:normal;font-style:normal;line-height:24px;width:auto;text-align:center;letter-spacing:0;mso-padding-alt:0;mso-border-alt:10px solid #5C68E2;border-left-width:30px;border-right-width:30px">
                                            {{ __('email.password_reset.action') }}
                                        </a>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td align="left" style="padding:0;Margin:0;padding-bottom:10px;padding-top:20px">
                                    <p style="Margin:0 0 15px 0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:21px;letter-spacing:0;color:#333333;font-size:14px">
                                        {{ $ctaDescription }}
                                    </p>

                                    @if($supportLine)
                                        <p style="Margin:0 0 15px 0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:21px;letter-spacing:0;color:#333333;font-size:14px">
                                            {!! $supportLine !!}
                                        </p>
                                    @endif

                                    <p style="Margin:0 0 15px 0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:21px;letter-spacing:0;color:#333333;font-size:14px">
                                        {!! $thanks !!}
                                    </p>

                                    <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:21px;letter-spacing:0;color:#333333;font-size:14px">
                                        {{ $ignore }}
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
