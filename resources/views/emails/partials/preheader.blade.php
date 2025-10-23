<table cellspacing="0" align="center" cellpadding="0" class="es-content">
    <tr>
        <td align="center" class="es-info-area">
            <table align="center" cellpadding="0" cellspacing="0" width="600" bgcolor="rgba(0, 0, 0, 0)" class="es-content-body" style="background-color:transparent">
                <tr>
                    <td align="left" class="es-p20">
                        <table width="100%" cellpadding="0" cellspacing="0">
                            <tr>
                                <td width="560" align="center" valign="top">
                                    <table cellpadding="0" cellspacing="0" width="100%">
                                        <tr>
                                            <td align="center" class="es-infoblock">
                                                @if(!empty($viewOnlineUrl))
                                                    <p><a href="{{ $viewOnlineUrl }}" target="_blank">{{ $viewOnlineText }}</a></p>
                                                @else
                                                    <p>{{ $viewOnlineText }}</p>
                                                @endif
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
