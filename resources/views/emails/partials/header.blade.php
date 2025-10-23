@php
    $title ??= config('app.name');
    $intro ??= '';
    $logoUrl ??= asset('assets/img/emails/logo.png');
    $introStyle ??= 'font-size:16px';
@endphp
<tr>
    <td align="left" class="es-p15t es-p20r es-p20l">
        <table cellpadding="0" cellspacing="0" width="100%">
            <tr>
                <td align="center" valign="top" width="560">
                    <table width="100%" cellpadding="0" cellspacing="0">
                        <tr>
                            <td align="center" class="es-p10t es-p10b" style="font-size:0px">
                                <amp-img width="100" height="98" src="{{ $logoUrl }}" alt="{{ $title }}" style="display:block"></amp-img>
                            </td>
                        </tr>
                        <tr>
                            <td align="center" class="es-p15t es-p15b">
                                <h1 class="es-m-txt-c">{{ $title }}</h1>
                            </td>
                        </tr>
                        @if($intro !== '')
                            <tr>
                                <td align="left" class="es-p10t es-p10b">
                                    <p style="{{ $introStyle }}">{!! $intro !!}</p>
                                </td>
                            </tr>
                        @endif
                    </table>
                </td>
            </tr>
        </table>
    </td>
</tr>
