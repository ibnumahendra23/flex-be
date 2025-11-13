@extends('emails.layouts.base')

@php
    $companyName = config('app.name');
    $title = __('email.invitation.subject', ['name' => $user->name]);
    if ($title === 'email.invitation.subject') {
        $title = __('Uitnodiging om mee te doen');
    }
    $emailSubject = $emailTitle = $title;
    $intro = __('email.invitation.hello', ['name' => e($user->name)]) . '<br>' . __('email.invitation.intro');
    $registrationUrl = config('app.frontend_url') . '/register/employee?token=' . $user->token;
@endphp

@section('email-header')
    @include('emails.partials.header', [
        'title' => $title,
        'intro' => $intro,
    ])
@endsection

@section('email-body')
    <tr>
        <td align="left" style="padding:0;Margin:0;padding-right:20px;padding-left:20px;padding-bottom:30px">
            <table cellpadding="0" cellspacing="0" width="100%" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-spacing:0px">
                @include('emails.partials.button', [
                    'href' => $registrationUrl,
                    'label' => __('email.invitation.button'),
                ])
                <tr>
                    <td align="left" style="padding:0;Margin:0;padding-top:20px">
                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                            {{ __('email.invitation.outro', ['app' => $companyName]) }}
                        </p>
                    </td>
                </tr>
                <tr>
                    <td align="left" style="padding:0;Margin:0;padding-top:10px">
                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#666666;font-size:14px">
                            {{ __('email.invitation.ignore_if_not_you') }}
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
@endsection
