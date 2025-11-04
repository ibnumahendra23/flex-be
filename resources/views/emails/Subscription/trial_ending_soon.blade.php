@extends('emails.layouts.base')

@php
    $company = $body ?? null;
    $companyName = data_get($company, 'name') ?: config('app.name');
    $contactEmail = data_get($company, 'email');
    $trialEndsAt = data_get($company, 'trial_ends_at') ?: data_get($company, 'subscriptions.0.trial_ends_at');
    $formattedTrialEndsAt = null;

    if ($trialEndsAt instanceof \Illuminate\Support\Carbon) {
        $formattedTrialEndsAt = $trialEndsAt->translatedFormat('d F Y');
    } elseif (!empty($trialEndsAt)) {
        try {
            $formattedTrialEndsAt = \Illuminate\Support\Carbon::parse($trialEndsAt)->translatedFormat('d F Y');
        } catch (\Throwable $th) {
            $formattedTrialEndsAt = $trialEndsAt;
        }
    }

    $packageName = data_get($company, 'package_items.name') ?: data_get($company, 'subscriptions.0.name');
    $title = __('Masa Trial Akan Berakhir');
    $emailSubject = $emailTitle = $title;
    $intro = $formattedTrialEndsAt
        ? __('Halo, masa uji coba Anda akan berakhir pada :date.', ['date' => e($formattedTrialEndsAt)])
        : __('Halo, masa uji coba Anda akan segera berakhir.');
@endphp

@section('email-header')
    @include('emails.partials.header', [
        'title' => $title,
        'intro' => $intro,
    ])
@endsection

@section('email-body')
    <tr>
        <td align="left" style="padding:0;Margin:0;padding-right:20px;padding-left:20px;padding-bottom:30px">
            <table cellpadding="0" cellspacing="0" width="100%" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-spacing:0px">
                @if($packageName)
                    <tr>
                        <td align="left" style="padding:0;Margin:0;padding-bottom:15px">
                            <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                                Paket saat ini: <strong>{{ e($packageName) }}</strong>.
                            </p>
                        </td>
                    </tr>
                @endif
                <tr>
                    <td align="left" style="padding:0;Margin:0;padding-bottom:15px">
                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                            Untuk memastikan layanan tetap aktif, mohon pilih paket berbayar sebelum masa trial berakhir.
                        </p>
                    </td>
                </tr>
                @if($contactEmail)
                    <tr>
                        <td align="left" style="padding:0;Margin:0;padding-bottom:15px">
                            <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                                Jika Anda memerlukan bantuan, silakan hubungi kami di <a href="mailto:{{ e($contactEmail) }}">{{ e($contactEmail) }}</a>.
                            </p>
                        </td>
                    </tr>
                @endif
                <tr>
                    <td align="left" style="padding:0;Margin:0;padding-bottom:10px">
                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#333333;font-size:16px">
                            Terima kasih telah mencoba layanan {{ e($companyName) }}.
                        </p>
                    </td>
                </tr>
                <tr>
                    <td align="left" style="padding:0;Margin:0;padding-top:10px">
                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:24px;letter-spacing:0;color:#666666;font-size:14px">
                            {{ __('email.invitation.ignore_if_not_you') }}
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
@endsection
