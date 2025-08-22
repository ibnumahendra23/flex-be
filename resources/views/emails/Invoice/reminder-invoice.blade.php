@extends('emails.Layout.index')

@section('content')
<h1 style="text-align:center;color:white;">Invoice
</h1>

<div style="text-align:center; margin-top:30px;">
    Halo [Nama Pelanggan],

Kami ingin mengingatkan bahwa invoice Anda dengan nomor [Nomor Invoice] akan segera jatuh tempo pada [Tanggal Jatuh Tempo].

Anda dapat melihat detail lengkap dan melakukan pembayaran dengan cepat melalui tautan di bawah ini:

[Tautan Pembayaran]

Jika Anda sudah melakukan pembayaran, mohon abaikan email ini.

Terima kasih atas bisnis Anda!

Hormat kami,
Tim [Nama Perusahaan Anda]
</div>

<p style="font-size:14px; margin-top:40px; text-align:center;color:white;">
    {{ __('email.invitation.outro', ['app' => config('app.name')]) }}
</p>

<p style="color:#f1eeee; font-size:12px; text-align:center;">
    {{ __('email.invitation.ignore_if_not_you') }}
</p>
@endsection