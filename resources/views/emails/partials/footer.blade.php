@php
    $defaults = [
        'facebook' => 'https://www.facebook.com/flexavi',
        'instagram' => 'https://www.instagram.com/flexavi.app/',
        'whatsapp' => 'https://wa.me/1234567890',
        'location' => 'https://www.google.com/maps?q=Flexavi',
    ];
    $socialLinks = array_merge($defaults, $socialLinks ?? []);
    $companyName ??= config('app.name');
    $companyAddress ??= null;
    $visitUrl ??= url('/');
    $privacyUrl ??= url('/privacy');
    $termsUrl ??= url('/terms');
@endphp
<table cellpadding="0" cellspacing="0" align="center" class="es-footer" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-spacing:0px;width:100%;table-layout:fixed !important;background-color:transparent;background-repeat:repeat;background-position:center top">
    <tr>
        <td align="center" style="padding:0;Margin:0">
            <table cellspacing="0" align="center" cellpadding="0" class="es-footer-body" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-spacing:0px;background-color:transparent;width:640px">
                <tr>
                    <td align="left" style="Margin:0;padding-right:20px;padding-left:20px;padding-top:20px;padding-bottom:20px">
                        <table cellpadding="0" cellspacing="0" width="100%" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-spacing:0px">
                            <tr>
                                <td align="left" style="padding:0;Margin:0;width:600px">
                                    <table cellpadding="0" cellspacing="0" width="100%" role="presentation" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-spacing:0px">
                                        <tr>
                                            <td align="center" style="padding:0;Margin:0;padding-top:15px;padding-bottom:15px;font-size:0">
                                                <table cellpadding="0" cellspacing="0" class="es-table-not-adapt es-social" role="presentation" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-spacing:0px">
                                                    <tr>
                                                        <td align="center" valign="top" style="padding:0;Margin:0;padding-right:40px">
                                                            <a href="{{ $socialLinks['facebook'] }}" target="_blank" style="display:inline-block">
                                                                <img alt="Facebook" width="32" height="32" src="https://eupxaet.stripocdn.email/content/assets/img/social-icons/logo-colored-bordered/facebook-logo-colored-bordered.png" style="display:block;font-size:14px;border:0;outline:none;text-decoration:none;margin:0">
                                                            </a>
                                                        </td>
                                                        <td align="center" valign="top" style="padding:0;Margin:0;padding-right:40px">
                                                            <a href="{{ $socialLinks['instagram'] }}" target="_blank" style="display:inline-block">
                                                                <img alt="Instagram" width="32" height="32" src="https://eupxaet.stripocdn.email/content/assets/img/social-icons/logo-colored-bordered/instagram-logo-colored-bordered.png" style="display:block;font-size:14px;border:0;outline:none;text-decoration:none;margin:0">
                                                            </a>
                                                        </td>
                                                        <td align="center" valign="top" style="padding:0;Margin:0;padding-right:40px">
                                                            <a href="{{ $socialLinks['whatsapp'] }}" target="_blank" style="display:inline-block">
                                                                <img alt="Whatsapp" width="32" height="32" src="https://eupxaet.stripocdn.email/content/assets/img/messenger-icons/logo-colored-bordered/whatsapp-logo-colored-bordered.png" style="display:block;font-size:14px;border:0;outline:none;text-decoration:none;margin:0">
                                                            </a>
                                                        </td>
                                                        <td align="center" valign="top" style="padding:0;Margin:0">
                                                            <a href="{{ $socialLinks['location'] }}" target="_blank" style="display:inline-block">
                                                                <img alt="Location" width="32" height="32" src="https://eupxaet.stripocdn.email/content/assets/img/other-icons/logo-colored-bordered/location-logo-colored-bordered.png" style="display:block;font-size:14px;border:0;outline:none;text-decoration:none;margin:0">
                                                            </a>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td align="center" style="padding:0;Margin:0;padding-bottom:35px">
                                                <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:18px;letter-spacing:0;color:#333333;font-size:12px">
                                                    {{ $companyName }} © {{ now()->year }} {{ $companyName }}, {{ __('email.footer.rights_reserved') }}
                                                </p>
                                                @if($companyAddress)
                                                    <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:18px;letter-spacing:0;color:#333333;font-size:12px">
                                                        {{ $companyAddress }}
                                                    </p>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding:0;Margin:0">
                                                <table cellpadding="0" cellspacing="0" width="100%" class="es-menu" role="presentation" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-spacing:0px">
                                                    <tr class="links">
                                                        <td valign="top" width="33.33%" align="center" style="Margin:0;border:0;padding-top:5px;padding-bottom:5px;padding-right:5px;padding-left:5px">
                                                            <div style="vertical-align:middle;display:block">
                                                                <a target="_blank" href="{{ $visitUrl }}" style="mso-line-height-rule:exactly;text-decoration:none;font-family:arial, 'helvetica neue', helvetica, sans-serif;display:block;color:#999999;font-size:12px">
                                                                    {{ __('email.footer.visit_us') }}
                                                                </a>
                                                            </div>
                                                        </td>
                                                        <td align="center" valign="top" width="33.33%" style="Margin:0;border:0;padding-top:5px;padding-bottom:5px;padding-right:5px;padding-left:5px;border-left:1px solid #cccccc">
                                                            <div style="vertical-align:middle;display:block">
                                                                <a target="_blank" href="{{ $privacyUrl }}" style="mso-line-height-rule:exactly;text-decoration:none;font-family:arial, 'helvetica neue', helvetica, sans-serif;display:block;color:#999999;font-size:12px">
                                                                    {{ __('email.footer.privacy_policy') }}
                                                                </a>
                                                            </div>
                                                        </td>
                                                        <td valign="top" width="33.33%" align="center" style="Margin:0;border:0;padding-top:5px;padding-bottom:5px;padding-right:5px;padding-left:5px;border-left:1px solid #cccccc">
                                                            <div style="vertical-align:middle;display:block">
                                                                <a target="_blank" href="{{ $termsUrl }}" style="mso-line-height-rule:exactly;text-decoration:none;font-family:arial, 'helvetica neue', helvetica, sans-serif;display:block;color:#999999;font-size:12px">
                                                                    {{ __('email.footer.terms_of_use') }}
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
