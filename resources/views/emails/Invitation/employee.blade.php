@extends('emails.Layout.index')

@section('content')
<h1 style="text-align:center;color:white;">{{ __('email.invitation.subject', ['name' => $user->name]) }}
</h1>

<p style="font-size:16px; text-align:center;color:white;">
    {{ __('email.invitation.hello', ['name' => $user->name]) }},
    <br>
    {{ __('email.invitation.intro') }}
</p>


<div style="text-align:center; margin-top:30px;">
    <a href="{{ config('app.frontend_url') }}/register/employee?token={{ $user->token }}"
        style="padding:15px 30px; background-color:#4692e6; color:white; border-radius:6px; text-decoration:none; font-size:18px;">
        {{ __('email.invitation.button') }}
    </a>
</div>

<p style="font-size:14px; margin-top:40px; text-align:center;color:white;">
    {{ __('email.invitation.outro', ['app' => config('app.name')]) }}
</p>

<p style="color:#f1eeee; font-size:12px; text-align:center;">
    {{ __('email.invitation.ignore_if_not_you') }}
</p>
@endsection