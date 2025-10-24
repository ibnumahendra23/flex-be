@php
    $title ??= config('app.name');
    $intro ??= '';
    $logoUrl ??= asset('assets/img/emails/logo.png');
@endphp
<tr>
    <td align="left" style="padding:0;Margin:0;padding-right:20px;padding-left:20px;padding-top:15px;padding-bottom:10px">
        <table cellpadding="0" cellspacing="0" width="100%" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-spacing:0px">
            <tr>
                <td align="center" valign="top" style="padding:0;Margin:0;width:560px">
                    <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-spacing:0px">
                        <tr>
                            <td align="center" style="padding:0;Margin:0;padding-top:10px;padding-bottom:10px;font-size:0">
                                <img src="{{ $logoUrl }}" alt="{{ $title }}" width="auto" height="90" style="display:block;border:0;outline:none;text-decoration:none;margin:0;font-size:14px">
                            </td>
                        </tr>
                        <tr>
                            <td align="center" style="padding:0;Margin:0;padding-top:15px;padding-bottom:15px">
                                <h1 class="es-m-txt-c" style="Margin:0;font-family:arial, 'helvetica neue', helvetica, sans-serif;font-weight:bold;line-height:120%;color:#333333;font-size:32px">
                                    {{ $title }}
                                </h1>
                            </td>
                        </tr>
                        @if($intro !== '')
                            <tr>
                                <td align="left" style="padding:0;Margin:0;padding-top:10px;padding-bottom:10px">
                                    <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                                        {!! $intro !!}
                                    </p>
                                </td>
                            </tr>
                        @endif
                    </table>
                </td>
            </tr>
        </table>
    </td>
</tr>
