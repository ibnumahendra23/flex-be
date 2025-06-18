@extends('emails.Layout.index')

@section('content')
<h1 style="text-align:center;color:white;">{{ __('email.verification.subject', ['name' => $user->name]) }}</h1>

<p style="font-size:16px; text-align:center;color:white;">
    {{ __('email.verification.hello', ['name' => $user->name]) }},
    <br>
    {{ __('email.verification.line1') }}
</p>

<div
    style="margin: 40px auto; text-align:center; background-color:#ffffff; padding:20px; border-radius:6px; width:fit-content;">
    <span style="font-size:22px; color:#333;"><strong>{{ $user->email_verification_code }}</strong></span>
</div>

<p style="font-size:14px; margin-top:40px; text-align:center;color:white;">
    {!! __('email.verification.thanks', ['name' => config('app.name')]) !!}
</p>
@endsection