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
        <td align="left" class="es-p10b es-p20r es-p20l">
            <table cellpadding="0" cellspacing="0" width="100%">
                <tr>
                    <td width="560" align="center" valign="top">
                        <table cellpadding="0" cellspacing="0" width="100%" style="border-radius:5px;border-collapse:separate">
                            <tr>
                                <td align="center" class="es-p10t es-p10b">
                                    <span class="es-button-border" style="border-radius:6px">
                                        <a href="{{ $dashboardLink }}" target="_blank" class="es-button" style="border-left-width:30px;border-right-width:30px;border-radius:6px">
                                            {{ __('email.welcome_user.action') }}
                                        </a>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td align="left" class="es-p20t es-p10b">
                                    <p style="line-height:150%">{{ __('email.welcome_user.cta_description') }}</p>
                                    <p style="line-height:150%;margin-top:15px;">
                                        {!! $supportLine !!}
                                    </p>
                                    <p style="margin-top:25px;">{{ __('email.welcome_user.signoff') }}</p>
                                    <p>{{ __('email.welcome_user.team', ['app' => $companyName]) }}</p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
@endsection
