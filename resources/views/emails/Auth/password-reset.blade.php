@extends('emails.Layout.index')

@section('content')
<h1 style="text-align:center;color:white;">{{ __('email.password_reset.subject', ['name' => $user->name]) }}</h1>

<p style="font-size:16px; text-align:center;color:white;">
    {{ __('email.password_reset.hello', ['name' => $user->name]) }},
    <br>
    {{ __('email.password_reset.line1')}}
</p>

<div style="text-align:center; margin-top:30px;">
    <a href="{{ config('app.frontend_url') }}/reset-password?token={{ $token }}&email={{ $user->email }}"
        style="padding:15px 30px; background-color:#4692e6; color:white; border-radius:6px; text-decoration:none; font-size:18px;">
        {{ __('email.password_reset.action') }}
    </a>
</div>


<p style="font-size:16px; text-align:center; color:white;">
    {{ __('email.password_reset.line2', ['name' => $user->name]) }}
</p>

<p style="font-size:14px; margin-top:40px; text-align:center;color:white;">
    {!! __('email.password_reset.thanks', ['name' => config('app.name')]) !!}
</p>

<p style="color:#f1eeee; font-size:12px; text-align:center;">
    {{ __('email.password_reset.ignore_if_not_you') }}
</p>
@endsection