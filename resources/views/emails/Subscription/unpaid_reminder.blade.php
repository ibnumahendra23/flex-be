@extends('emails.Layout.index')

@section('content')
<h1 style="text-align:center;color:white;">email reminder if you have not paid / subscription
</h1>


<div style="text-align:center; margin-top:30px;">
    email reminder if you have not paid / subscription
</div>

<p style="font-size:14px; margin-top:40px; text-align:center;color:white;">
    {{ __('email.invitation.outro', ['app' => config('app.name')]) }}
</p>

<p style="color:#f1eeee; font-size:12px; text-align:center;">
    {{ __('email.invitation.ignore_if_not_you') }}
</p>
@endsection