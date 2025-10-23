<!doctype html>
<html ⚡4email data-css-strict>
<head>
    <meta charset="utf-8">
    <style amp4email-boilerplate>body{visibility:hidden}</style>
    <script async src="https://cdn.ampproject.org/v0.js"></script>
    @include('emails.partials.styles')
</head>
<body class="body">
@php
    $locale ??= app()->getLocale();
    $logoUrl ??= asset('assets/img/emails/logo.png');
    $viewOnlineUrl ??= url('/');
    $viewOnlineText ??= __('View online version');
@endphp
<div dir="ltr" class="es-wrapper-color" lang="{{ $locale }}">
    <!--[if gte mso 9]>
    <v:background xmlns:v="urn:schemas-microsoft-com:vml" fill="t">
        <v:fill type="tile" color="#fafafa"></v:fill>
    </v:background>
    <![endif]-->
    <table width="100%" cellspacing="0" cellpadding="0" class="es-wrapper">
        <tr>
            <td valign="top">
                @include('emails.partials.preheader', [
                    'viewOnlineUrl' => $viewOnlineUrl,
                    'viewOnlineText' => $viewOnlineText,
                ])

                <table cellpadding="0" cellspacing="0" align="center" class="es-content">
                    <tr>
                        <td align="center">
                            <table align="center" cellpadding="0" cellspacing="0" width="600" bgcolor="#ffffff" class="es-content-body">
                                @hasSection('email-header')
                                    @yield('email-header')
                                @else
                                    @include('emails.partials.header', [
                                        'logoUrl' => $logoUrl,
                                        'title' => $emailTitle ?? config('app.name'),
                                        'intro' => $emailIntro ?? '',
                                    ])
                                @endif

                                @yield('email-body')
                            </table>
                        </td>
                    </tr>
                </table>

                @hasSection('email-footer')
                    @yield('email-footer')
                @else
                    @include('emails.partials.footer', [
                        'socialLinks' => $socialLinks ?? [],
                        'companyName' => $companyName ?? config('app.name'),
                        'companyAddress' => $companyAddress ?? null,
                        'visitUrl' => $visitUrl ?? url('/'),
                        'privacyUrl' => $privacyUrl ?? url('/privacy'),
                        'termsUrl' => $termsUrl ?? url('/terms'),
                    ])
                @endif

                @include('emails.partials.unsubscribe', [
                    'unsubscribeUrl' => $unsubscribeUrl ?? '#',
                ])
            </td>
        </tr>
    </table>
</div>
</body>
</html>
