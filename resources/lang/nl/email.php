<?php

declare(strict_types=1);


return [
    'welcome' => 'Welkom bij onze applicatie!',
    'welcome_user' => [
        'subject' => 'Welkom bij :app, :name!',
        'title' => 'Fijn dat je er bent, :name!',
        'intro' => 'Hallo :name, bedankt dat je je hebt aangemeld bij :app. Je omgeving staat klaar en is gekoppeld aan :email zodat je meteen kunt starten.',
        'verification_label' => 'Verificatiecode:',
        'verification_value' => ':code',
        'verification_note' => 'Gebruik deze code om je e-mailadres te bevestigen en alle functies vrij te spelen.',
        'action' => 'Open mijn dashboard',
        'cta_description' => 'Log nu in om je ervaring te personaliseren en je bedrijfsprofiel af te ronden.',
        'support_prompt' => 'Hulp nodig? Mail ons via :email of bel ons op :phone.',
        'support_prompt_email_only' => 'Hulp nodig? Mail ons via :email.',
        'signoff' => 'Hartelijke groet,',
        'team' => 'Het :app-team',
    ],
    'footer' => [
        'visit_us' => 'Bezoek ons',
        'privacy_policy' => 'Privacyverklaring',
        'terms_of_use' => 'Gebruiksvoorwaarden',
        'rights_reserved' => 'Alle rechten voorbehouden.',
        'no_longer_want' => 'Wil je deze e-mails niet meer ontvangen?',
        'unsubscribe' => 'Afmelden',
    ],
    'password_reset' => [
        'subject' => 'Wachtwoord reset aanvraag',
        'hello' => 'Hallo, :name!',
        'line1' => 'We hebben een verzoek ontvangen om uw wachtwoord te resetten.',
        'line2' => 'Als u dit verzoek niet heeft gedaan, negeer dan deze e-mail.',
        'action' => 'Wachtwoord resetten',
        'thanks' => 'Bedankt voor het gebruiken van onze applicatie!',
        'ignore_if_not_you' => 'Als u dit verzoek niet heeft gedaan, kunt u deze e-mail veilig negeren.',
    ],
    'verification' => [
        'subject' => 'E-mail verificatie',
        'hello' => 'Hallo, :name!',
        'line1' => 'Verifieer alstublieft uw e-mailadres door op de onderstaande knop te klikken.',
        'action' => 'E-mailadres verifiëren',
        'thanks' => 'Bedankt voor het gebruiken van onze applicatie!',
        'ignore_if_not_you' => 'Als u deze verificatie niet verwachtte, kunt u deze e-mail veilig negeren.',
    ],
    'failed' => [
        'already_verified' => 'Uw e-mailadres is al geverifieerd.',
    ],
    'invitation' => [
        'subject' => 'Uitnodiging voor medewerkers',
        'hello' => 'Hallo :name,',
        'intro' => 'Je bent uitgenodigd om lid te worden van ons team. Klik op onderstaande knop om je account te activeren.',
        'button' => 'Uitnodiging accepteren',
        'outro' => 'Met vriendelijke groeten, :app',
        'ignore_if_not_you' => 'Als je deze uitnodiging niet verwachtte, kun je deze e-mail veilig negeren.',
    ],
    'invoice' => [
        'subject' => 'Je factuur is klaar',
        'reminder_subject' => 'Factuurherinnering',
    ],
    'agreement' => [
        'subject' => 'Je overeenkomst is klaar',
    ],
    'quote' => [
        'subject' => 'Je offerte is klaar',
    ],
    'appointment' => [
        'subject' => 'Afspraakdetails',
    ],
    'pipeline' => [
        'subject' => 'Pipeline-update',
    ],
    'lead' => [
        'subject' => 'Beoordelingsverzoek',
    ],
    'reserved' => 'Alle rechten voorbehouden.',
    'subscription' => [
        'unpaid_reminder_subject' => 'Onbetaalde abonnementherinnering',
        'invoice_payment_failed_subject' => 'Abonnementsbetaling mislukt',
        'trial_ending_subject' => 'Proefperiode loopt af',
    ],
];
