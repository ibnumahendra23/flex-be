<table align="center" cellpadding="0" cellspacing="0" class="es-content" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-spacing:0px;width:100%;table-layout:fixed !important">
    <tr>
        <td align="center" class="es-info-area" style="padding:0;Margin:0">
            <table cellpadding="0" cellspacing="0" bgcolor="#00000000" align="center" class="es-content-body" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-spacing:0px;background-color:transparent;width:600px">
                <tr>
                    <td align="left" style="padding:20px;Margin:0">
                        <table width="100%" cellpadding="0" cellspacing="0" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-spacing:0px">
                            <tr>
                                <td align="center" valign="top" style="padding:0;Margin:0;width:560px">
                                    <table cellpadding="0" cellspacing="0" width="100%" role="presentation" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-spacing:0px">
                                        <tr>
                                            <td align="center" class="es-infoblock" style="padding:0;Margin:0">
                                                <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:18px;letter-spacing:0;color:#CCCCCC;font-size:12px">
                                                    {{ __('email.footer.no_longer_want') }}
                                                    @if(!empty($unsubscribeUrl) && $unsubscribeUrl !== '#')
                                                        <a href="{{ $unsubscribeUrl }}" target="_blank" style="mso-line-height-rule:exactly;text-decoration:underline;color:#CCCCCC;font-size:12px">
                                                            {{ __('email.footer.unsubscribe') }}
                                                        </a>.
                                                    @endif
                                                </p>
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
