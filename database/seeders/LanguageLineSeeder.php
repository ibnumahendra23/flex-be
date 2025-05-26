<?php

namespace Database\Seeders;

use App\Services\LanguageLineService;
use Illuminate\Database\Seeder;

class LanguageLineSeeder extends Seeder
{
    /**
     * Array of language lines to be created.
     *
     * @var array<string, array<string, array<string, string>>>
     */
    private array $languageLines = [
        'api' => [
            'ERROR.SOMETHING_WENT_WRONG' => [
                'en'    => 'Something went wrong! Try again later.',
                'nl' => 'Er is iets mis gegaan! Probeer het later opnieuw.',
            ],
            'ERROR.CURRENT_PASSWORD_DOES_NOT_MATCH' => [
                'en'    => 'The provided password does not match your current password.',
                'nl' => 'Het opgegeven wachtwoord komt niet overeen met uw huidige wachtwoord.',
            ],
            'ERROR.PASSWORD-RESET.INVALID-INPUT' => [
                'en'    => 'The provided email or token are not valid.',
                'nl' => 'De opgegeven e-mail of token is niet geldig.',
            ],
            'ERROR.EMAIL.NOT_VERIFIED' => [
                'en'    => 'Please verify your email address.',
                'nl' => 'Bevestig alstublieft uw e-mailadres.',
            ],
            'ERROR.EMAIL.ALREADY_VERIFIED' => [
                'en'    => 'This email was already verified.',
                'nl' => 'Dit e-mailadres is al geverifieerd.',
            ],
            'ERROR.EMAIL.VERIFICATION_CODE_EXPIRED' => [
                'en'    => 'The verification code has expired. A new code was sent to your email.',
                'nl' => 'De verificatiecode is verlopen. Een nieuwe code is naar uw e-mail verzonden.',
            ],
            'ERROR.EMAIL.VERIFICATION_CODE_MISMATCH' => [
                'en'    => 'The verification code is invalid.',
                'nl' => 'De verificatiecode is ongeldig.',
            ],
            'ERROR.MAINTENANCE' => [
                'en'    => 'We\'re under maintanance and will be back shortly.',
                'nl' => 'We zijn in onderhoud en zijn binnenkort weer terug.',
            ],
            'ERROR.AUTH.INVALID_CREDENTIALS' => [
                'en'    => 'Check your credentials and try again.',
                'nl' => 'Controleer uw referenties en probeer het opnieuw.',
            ],
            'ERROR.AUTH.UNAUTHENTICATED' => [
                'en'    => 'You are not authenticated. Login and try again.',
                'nl' => 'U bent niet geverifieerd. Log in en probeer het opnieuw.',
            ],
            'ERROR.AUTH.UNAUTHORIZED' => [
                'en'    => 'You don\'t have permissions to access this resource.',
                'nl' => 'U heeft geen toestemming om deze bron te openen.',
            ],
            'ERROR.MODEL_NOT_FOUND' => [
                'en'    => 'We couldn\'t find what you are looking for.',
                'nl' => 'We konden niet vinden waar u naar op zoek was.',
            ],
            'ERROR.ROUTE_NOT_FOUND' => [
                'en'    => 'We couldn\'t the what you are looking for.',
                'nl' => 'We konden niet vinden waar u naar op zoek was.',
            ],
            'ERROR.VALIDATION ' => [
                'en'    => 'The provided data is not valid.',
                'nl' => 'De opgegeven gegevens zijn niet geldig.',
            ],
            'ERROR.STRIPE' => [
                'en'    => 'Something went wrong with Stripe. Please try again later.',
                'nl' => 'Er is iets mis gegaan met Stripe. Probeer het later opnieuw.',
            ],

        ],
        'email' => [
            'GLOBAL.INTRO-WITH-NAME' => [
                'en'    => 'Hi :name,',
                'nl' => 'Hallo :name,',
            ],
            'GLOBAL.INTRO-WITHOUT-NAME' => [
                'en'    => 'Hi,',
                'nl' => 'Hallo,',
            ],
            'GLOBAL.OUTRO-WITH-NAME' => [
                'en'    => 'Thanks,<br>:name',
                'nl' => 'Bedankt,<br>:name',
            ],
            // Mail\User\EmailVerification
            'USER.EMAIL-VERIFICATION.SUBJECT' => [
                'en'    => 'Welcome! Use :code to confirm your email address',
                'nl' => 'Hallo! Gebruik :code om uw e-mailadres te bevestigen',
            ],
            'USER.EMAIL-VERIFICATION.CONTENT' => [
                'en'    => 'Use the following code to confirm your email address:',
                'nl' => 'Gebruik de onderstaande code om uw e-mailadres te bevestigen:',
            ],
            // Mail\User\PasswordReset
            'USER.PASSWORD-RESET.SUBJECT' => [
                'en'    => 'Forgot your password?',
                'nl' => 'Vergeten uw wachtwoord?',
            ],
            'USER.PASSWORD-RESET.CONTENT' => [
                'en'    => 'Use the token below to change your password.',
                'nl' => 'Gebruik de onderstaande token om uw wachtwoord te wijzigen.',
            ],
            'USER.PASSWORD-RESET.DISCLAIMER' => [
                'en'    => 'The token expires after one hour. If you have not requested this email, you do not need to do anything else, your password will remain the same.',
                'nl' => 'De token verloopt na een uur. Als u deze e-mail niet hebt aangevraagd, hoeft u verder niets te doen, uw wachtwoord blijft hetzelfde.',
            ],
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LanguageLineService::createLanguageLines($this->languageLines);
    }
}
