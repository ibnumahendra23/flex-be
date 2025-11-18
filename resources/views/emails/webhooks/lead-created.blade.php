<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Nieuwe lead via WordPress</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f7fafc; padding: 24px;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden;">
        <tr>
            <td style="background:#0f172a; padding: 24px; color: #ffffff;">
                <h2 style="margin: 0; font-size: 20px;">Nieuwe lead via WordPress</h2>
                <p style="margin: 8px 0 0;">Er is zojuist een lead aangemaakt voor {{ $company->name }} via het gekoppelde WordPress formulier.</p>
            </td>
        </tr>
        <tr>
            <td style="padding: 24px; color: #0f172a;">
                <h3 style="margin-top: 0;">Lead gegevens</h3>
                <ul style="padding-left: 18px; line-height: 1.6;">
                    <li><strong>Naam:</strong> {{ $lead->name }}</li>
                    <li><strong>Email:</strong> {{ $lead->email ?? '—' }}</li>
                    <li><strong>Telefoon:</strong> {{ $lead->phone ?? '—' }}</li>
                    <li><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $lead->status)) }}</li>
                </ul>

                @if ($lead->address)
                    <h4>Adres</h4>
                    <p style="margin: 0 0 12px;">
                        {{ $lead->address->street }} {{ $lead->address->house_number }}{{ $lead->address->house_number_addition }}
                        <br>
                        {{ $lead->address->postal_code }} {{ $lead->address->city }}
                        <br>
                        {{ $lead->address->province }}
                    </p>
                @endif

                @if ($messageContent)
                    <h4>Bericht van klant</h4>
                    <p style="background:#f1f5f9; padding:12px; border-radius:8px;">{{ $messageContent }}</p>
                @endif

                <p style="margin-top: 24px;">Deze lead is direct toegevoegd aan je pipeline in Flexavi.</p>
            </td>
        </tr>
        <tr>
            <td style="background:#f1f5f9; padding: 16px; text-align:center; color:#475569;">
                Roofer Apps – Flexavi Webhooks
            </td>
        </tr>
    </table>
</body>
</html>
