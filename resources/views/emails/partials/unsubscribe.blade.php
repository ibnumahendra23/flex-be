<table align="center" cellpadding="0" cellspacing="0" class="es-content">
    <tr>
        <td align="center" class="es-info-area">
            <table cellpadding="0" cellspacing="0" width="600" bgcolor="rgba(0, 0, 0, 0)" align="center" class="es-content-body" style="background-color:transparent">
                <tr>
                    <td align="left" class="es-p20">
                        <table width="100%" cellpadding="0" cellspacing="0">
                            <tr>
                                <td align="center" valign="top" width="560">
                                    <table cellpadding="0" cellspacing="0" width="100%">
                                        <tr>
                                            <td align="center" class="es-infoblock">
                                                <p>
                                                    {{ __('email.footer.no_longer_want') }}
                                                    @if(!empty($unsubscribeUrl) && $unsubscribeUrl !== '#')
                                                        <a href="{{ $unsubscribeUrl }}" target="_blank">{{ __('email.footer.unsubscribe') }}</a>.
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
