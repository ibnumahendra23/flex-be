<x-mail::message>

# {{ __('email.GLOBAL.INTRO-WITH-NAME', ['name' => $user->name]) }}

{{ __('email.USER.EMAIL-VERIFICATION.CONTENT') }}

<x-mail::panel>
[{{ __('Klik di sini untuk mendaftar') }}]({{ config('app.frontend_url') }}/register/employee?token={{ $user->token }})
</x-mail::panel>

{!! __('email.GLOBAL.OUTRO-WITH-NAME', ['name' => config('app.name')]) !!}
ssdserwr
</x-mail::message>