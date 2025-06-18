@extends('emails.Layout.index')

@section('content')
<h1 style="text-align:center;color:white;">{{ __('email.password_reset.subject', ['name' => $user->name]) }}</h1>

<p style="font-size:16px; text-align:center;color:white;">
    {{ __('email.verification.hello', ['name' => $user->name]) }},
    <br>
    {{ __('email.password_reset.line1')}}
</p>

<div
    style="margin: 40px auto; text-align:center; background-color:#ffffff; padding:20px; border-radius:6px; width:fit-content;">
    <span style="font-size:22px; color:#333;"><strong>{{ $token }}</strong></span>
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