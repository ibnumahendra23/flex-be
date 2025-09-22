@extends('emails.Layout.index')

@section('content')
<h1 style="text-align:center;color:white;">Review</h1>


<div style="text-align:center; margin-top:30px;">
    {{$body}}
     <a href="{{ $linkReview }}"
        style="padding:15px 30px; background-color:#4692e6; color:white; border-radius:6px; text-decoration:none; font-size:18px;">
        Link To Review
    </a>
</div>

<p style="font-size:14px; margin-top:40px; text-align:center;color:white;">
    {{ __('email.invitation.outro', ['app' => config('app.name')]) }}
</p>

<p style="color:#f1eeee; font-size:12px; text-align:center;">
    {{ __('email.invitation.ignore_if_not_you') }}
</p>
@endsection