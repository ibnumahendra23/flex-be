@component('mail::message')
    # {{ $greeting ?? 'Hello!' }}

    {{ $introLines[0] }}

    @isset($actionText)
        @component('mail::button', ['url' => $actionUrl, 'color' => $color ?? 'primary'])
            {{ $actionText }}
        @endcomponent
    @endisset

    {{ $outroLines[0] }}

    Thanks,<br>
    {{ config('app.name') }}
@endcomponent
