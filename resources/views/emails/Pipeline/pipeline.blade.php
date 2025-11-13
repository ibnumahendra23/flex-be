@extends('emails.layouts.base')

@php
    $title = __('email.pipeline.subject');
    if ($title === 'email.pipeline.subject') {
        $title = __('Pipeline-update');
    }
    $emailSubject = $emailTitle = $title;
    $messageBody = $body ?? '';
@endphp

@section('email-header')
    @include('emails.partials.header', [
        'title' => $title,
    ])
@endsection

@section('email-body')
    <tr>
        <td align="left" style="padding:0;Margin:0;padding-right:20px;padding-left:20px;padding-bottom:30px">
            <table cellpadding="0" cellspacing="0" width="100%" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-spacing:0px">
                @if(!empty($messageBody))
                    <tr>
                        <td align="left" style="padding:0;Margin:0;padding-bottom:10px">
                            <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                                {!! $messageBody !!}
                            </p>
                        </td>
                    </tr>
                @endif
                <tr>
                    <td align="left" style="padding:0;Margin:0;padding-top:20px">
                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#666666;font-size:14px">
                            {{ __('Negeer deze e-mail als jij dit niet hebt aangevraagd.') }}
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
@endsection
