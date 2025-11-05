@php
    $href ??= '#';
    $label ??= '';
    $align ??= 'center';
    $background ??= '#5C68E2';
@endphp
<tr>
    <td align="{{ $align }}" style="padding:0;Margin:0;padding-top:10px;padding-bottom:10px">
        <span class="es-button-border" style="border-style:solid;border-color:{{ $background }};background:{{ $background }};border-width:0px;display:inline-block;border-radius:6px;width:auto">
            <a href="{{ $href }}" target="_blank" class="es-button" style="mso-style-priority:100 !important;text-decoration:none !important;mso-line-height-rule:exactly;color:#FFFFFF;font-size:20px;padding:10px 30px 10px 30px;display:inline-block;background:{{ $background }};border-radius:6px;font-family:arial, 'helvetica neue', helvetica, sans-serif;font-weight:normal;font-style:normal;line-height:24px;width:auto;text-align:center;letter-spacing:0;mso-padding-alt:0;mso-border-alt:10px solid {{ $background }};border-left-width:30px;border-right-width:30px">
                {{ $label }}
            </a>
        </span>
    </td>
</tr>
