<x-mail::message>

# {{ __('email.GLOBAL.INTRO-WITH-NAME', ['name' => $user->name]) }}

{{ __('email.USER.EMAIL-VERIFICATION.CONTENT') }}

<x-mail::panel>
[{{ __('Klik di sini untuk mendaftar') }}](http://127.0.0.1:3000/auth/register?token={{ $user->token }})
</x-mail::panel>

{!! __('email.GLOBAL.OUTRO-WITH-NAME', ['name' => config('app.name')]) !!}

</x-mail::message>