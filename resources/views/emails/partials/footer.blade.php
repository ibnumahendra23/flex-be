@php
    $defaults = [
        'facebook' => '#',
        'instagram' => '#',
        'whatsapp' => '#',
        'location' => '#',
    ];
    $socialLinks = array_merge($defaults, $socialLinks ?? []);
    $facebookUrl = $socialLinks['facebook'];
    $instagramUrl = $socialLinks['instagram'];
    $whatsappUrl = $socialLinks['whatsapp'];
    $locationUrl = $socialLinks['location'];
    $companyName ??= config('app.name');
    $companyAddress ??= null;
    $visitUrl ??= url('/');
    $privacyUrl ??= url('/privacy');
    $termsUrl ??= url('/terms');
@endphp
<table cellpadding="0" cellspacing="0" align="center" class="es-footer">
    <tr>
        <td align="center">
            <table cellspacing="0" width="640" align="center" cellpadding="0" class="es-footer-body" style="background-color:transparent">
                <tr>
                    <td align="left" class="es-p20t es-p20b es-p20r es-p20l">
                        <table cellpadding="0" cellspacing="0" width="100%">
                            <tr>
                                <td width="600" align="left">
                                    <table cellpadding="0" cellspacing="0" width="100%">
                                        <tr>
                                            <td align="center" class="es-p15t es-p15b" style="font-size:0">
                                                <table cellpadding="0" cellspacing="0" class="es-table-not-adapt es-social">
                                                    <tr>
                                                        <td align="center" valign="top" class="es-p40r">
                                                            <a href="{{ $facebookUrl }}" target="_blank">
                                                                <amp-img alt="Facebook" width="32" title="Facebook" src="https://eupxaet.stripocdn.email/content/assets/img/social-icons/logo-colored-bordered/facebook-logo-colored-bordered.png" height="32"></amp-img>
                                                            </a>
                                                        </td>
                                                        <td align="center" valign="top" class="es-p40r">
                                                            <a href="{{ $instagramUrl }}" target="_blank">
                                                                <amp-img title="Instagram" src="https://eupxaet.stripocdn.email/content/assets/img/social-icons/logo-colored-bordered/instagram-logo-colored-bordered.png" alt="Instagram" width="32" height="32"></amp-img>
                                                            </a>
                                                        </td>
                                                        <td align="center" valign="top" class="es-p40r">
                                                            <a href="{{ $whatsappUrl }}" target="_blank">
                                                                <amp-img title="Whatsapp" src="https://eupxaet.stripocdn.email/content/assets/img/messenger-icons/logo-colored-bordered/whatsapp-logo-colored-bordered.png" alt="Whatsapp" width="32" height="32"></amp-img>
                                                            </a>
                                                        </td>
                                                        <td align="center" valign="top">
                                                            <a href="{{ $locationUrl }}" target="_blank">
                                                                <amp-img title="Map Marker" src="https://eupxaet.stripocdn.email/content/assets/img/other-icons/logo-colored-bordered/location-logo-colored-bordered.png" alt="Location" width="32" height="32"></amp-img>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td align="center" class="es-p35b">
                                                <p>{{ $companyName }} © {{ now()->year }} {{ $companyName }}, {{ __('email.footer.rights_reserved') }}</p>
                                                @if($companyAddress)
                                                    <p>{{ $companyAddress }}</p>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <table cellpadding="0" cellspacing="0" width="100%" class="es-menu">
                                                    <tr class="links">
                                                        <td valign="top" width="33.33%" align="center" class="es-p10t es-p10b es-p5r es-p5l" style="padding-top:5px;padding-bottom:5px">
                                                            <div>
                                                                <a target="_blank" href="{{ $visitUrl }}" style="color:#999999">{{ __('email.footer.visit_us') }}</a>
                                                            </div>
                                                        </td>
                                                        <td align="center" valign="top" width="33.33%" class="es-p10t es-p10b es-p5r es-p5l" style="padding-top:5px;padding-bottom:5px;border-left:1px solid #cccccc">
                                                            <div>
                                                                <a target="_blank" href="{{ $privacyUrl }}" style="color:#999999">{{ __('email.footer.privacy_policy') }}</a>
                                                            </div>
                                                        </td>
                                                        <td valign="top" width="33.33%" align="center" class="es-p10t es-p10b es-p5r es-p5l" style="padding-top:5px;padding-bottom:5px;border-left:1px solid #cccccc">
                                                            <div>
                                                                <a target="_blank" href="{{ $termsUrl }}" style="color:#999999">{{ __('email.footer.terms_of_use') }}</a>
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
