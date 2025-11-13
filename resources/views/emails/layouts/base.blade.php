<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html dir="ltr" xmlns:o="urn:schemas-microsoft-com:office:office" xmlns="http://www.w3.org/1999/xhtml" lang="{{ $locale ?? app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1" name="viewport">
    <meta name="x-apple-disable-message-reformatting">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta content="telephone=no" name="format-detection">
    <title>{{ $emailSubject ?? $emailTitle ?? config('app.name') }}</title>
    <!--[if (mso 16)]>
    <style type="text/css">
    a {text-decoration: none;}
    </style>
    <![endif]-->
    <!--[if gte mso 9]><style>sup { font-size: 100% !important; }</style><![endif]-->
    <!--[if gte mso 9]>
    <noscript>
        <xml>
            <o:OfficeDocumentSettings>
                <o:AllowPNG></o:AllowPNG>
                <o:PixelsPerInch>96</o:PixelsPerInch>
            </o:OfficeDocumentSettings>
        </xml>
    </noscript>
    <![endif]-->
    <!--[if mso]><xml>
    <w:WordDocument xmlns:w="urn:schemas-microsoft-com:office:word">
        <w:DontUseAdvancedTypographyReadingMail/>
    </w:WordDocument>
    </xml><![endif]-->
    @include('emails.partials.styles')
</head>
<body class="body" style="width:100%;height:100%;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;padding:0;Margin:0">
@php
    $logoUrl ??= asset('assets/img/emails/logo.png');
    $viewOnlineUrl ??= url('/');
    $viewOnlineText ??= __('Bekijk online versie');
    $socialLinks ??= [];
    $companyName ??= config('app.name');
    $companyAddress ??= null;
    $visitUrl ??= url('/');
    $privacyUrl ??= url('/privacy');
    $termsUrl ??= url('/terms');
    $unsubscribeUrl ??= url('/unsubscribe');
@endphp
<div dir="ltr" class="es-wrapper-color" style="background-color:#FAFAFA">
    <table width="100%" cellspacing="0" cellpadding="0" class="es-wrapper" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-spacing:0px;padding:0;Margin:0;width:100%;height:100%;background-repeat:repeat;background-position:center top;background-color:#FAFAFA">
        <tr>
            <td valign="top" style="padding:0;Margin:0">
                @include('emails.partials.preheader', [
                    'viewOnlineUrl' => $viewOnlineUrl,
                    'viewOnlineText' => $viewOnlineText,
                ])

                <table cellpadding="0" cellspacing="0" align="center" class="es-content" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-spacing:0px;width:100%;table-layout:fixed !important">
                    <tr>
                        <td align="center" style="padding:0;Margin:0">
                            <table align="center" cellpadding="0" cellspacing="0" width="600" bgcolor="#ffffff" class="es-content-body" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-spacing:0px;background-color:#FFFFFF">
                                @hasSection('email-header')
                                    @yield('email-header')
                                @else
                                    @include('emails.partials.header', [
                                        'logoUrl' => $logoUrl,
                                        'title' => $emailTitle ?? $companyName,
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
                        'socialLinks' => $socialLinks,
                        'companyName' => $companyName,
                        'companyAddress' => $companyAddress,
                        'visitUrl' => $visitUrl,
                        'privacyUrl' => $privacyUrl,
                        'termsUrl' => $termsUrl,
                    ])
                @endif

                @include('emails.partials.unsubscribe', [
                    'unsubscribeUrl' => $unsubscribeUrl,
                ])
            </td>
        </tr>
    </table>
</div>
</body>
</html>
