<?php

namespace Database\Seeders;

use App\Enums\AgreementPaymentMethodEnum;
use App\Enums\AgreementPaymentStatusEnum;
use App\Enums\LeadStatusEnum;
use App\Enums\ProjectStatusEnum;
use App\Enums\RoleEnum;
use App\Helpers\CompanyRoleHelper;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use App\Models\Company;
use App\Models\CompanyAddress;
use App\Models\CompanyAgendaColor;
use App\Models\CompanyLead;
use App\Models\CompanyProductCategory;
use App\Models\CompanyReputation;
use App\Models\CompanyTeam;
use App\Models\CompanyTeamUser;
use App\Models\CompanyUser;
use App\Models\CompanyUserRole;
use App\Models\Lead;
use App\Models\PipelineCard;
use App\Models\Project;
use App\Models\WorkAgreement;
use App\Models\WorkAgreementExclusion;
use App\Models\WorkAgreementPayment;

class UserSeeder extends Seeder
{
    protected int $companyCounter = 1;
    protected int $employeeCounter = 1;
    protected int $customerCounter = 1;
    protected int $adminCounter = 1;

    public function run(): void
    {
        // Super admin
        if (!App::environment('production')) {
            User::factory()->verified()->create([
                'name' => 'Ibnu Mahendra',
                'email' => 'ibnumahendra23@gmail.com',
                'language' => 'en',
                'global_role_id' => Role::where('name', RoleEnum::Admin->value)->first()->id,
            ]);
        }

        $roles = Role::all();
        $companyCount = 0;

        for ($i = 0; $i < 10; $i++) {
            $role = $roles->random();

            $email = match ($role->name) {
                RoleEnum::Company->value => 'company' . $this->companyCounter++ . '@gmail.com',
                RoleEnum::Employee->value => 'employee' . $this->employeeCounter++ . '@gmail.com',
                RoleEnum::Customer->value => 'customer' . $this->customerCounter++ . '@gmail.com',
                RoleEnum::Admin->value => 'admin' . $this->adminCounter++ . '@gmail.com',
                default => fake()->unique()->safeEmail(),
            };

            $user = User::factory()->create(['email' => $email]);
            $user->role()->associate($role);
            $user->save();

            if ($role->name === RoleEnum::Company->value) {
                $this->createCompanyRelatedData($user);
                $companyCount++;
            }
        }

        while ($companyCount < 5) {
            $email = 'company' . $this->companyCounter++ . '@gmail.com';

            $user = User::factory()->create(['email' => $email]);
            $companyRole = $roles->firstWhere('name', RoleEnum::Company->value);
            $user->role()->associate($companyRole);
            $user->save();

            $this->createCompanyRelatedData($user);
            $companyCount++;
        }

        User::factory()->verified()->create([
            'name' => 'Frenzo',
            'email' => 'frenzo@gmail.com',
            'language' => 'nl',
            'global_role_id' => Role::where('name', RoleEnum::Admin->value)->first()->id,
        ]);
    }

    protected function createCompanyRelatedData(User $user): void
    {
        $company = Company::factory()->create();

        $company->stripeCreateCustomer();

        $company->company_user_roles()->createMany(
            CompanyRoleHelper::defaultRoles()
        );

        CompanyAddress::factory()->create([
            'company_id' => $company->id,
        ]);

        $companyUser = CompanyUser::factory()->create([
            'id' => fake()->uuid(),
            'company_id' => $company->id,
            'user_id' => $user->id,
            'is_owner' => true,
            'is_main' => true,
            'joined_at' => now(),
            'company_user_role_id' => CompanyUserRole::where('company_id', $company->id)
                ->where('name', 'administrator')
                ->first()
                ?->id,
        ]);

        $teams = CompanyTeam::where('company_id', $company->id)->get();
        if ($teams->count() === 0) {
            $teams = CompanyTeam::factory()->count(2)->create([
                'company_id' => $company->id,
            ]);
        }

        CompanyTeamUser::factory()->create([
            'company_team_id' => $teams->random()->id,
            'company_user_id' => $companyUser->id,
        ]);

        // Leads
        Lead::factory()->count(2)->create([
            'company_id' => $company->id,
            'status' => fake()->randomElement(LeadStatusEnum::values()),
        ]);

        static $projectCounter = 0;

        Project::factory()->count(2)->make()->each(function ($project) use ($company, &$projectCounter) {
            $projectCounter++;
            $year = date('Y');
            $projectNumber = "PRJ-{$year}-" . str_pad($projectCounter, 4, '0', STR_PAD_LEFT);

            while (Project::where('project_number', $projectNumber)->exists()) {
                $projectCounter++;
                $projectNumber = "PRJ-{$year}-" . str_pad($projectCounter, 4, '0', STR_PAD_LEFT);
            }

            $project->company_id = $company->id;
            $project->project_number = $projectNumber;
            $project->save();
        });

        $agendas = [
            [
                'company_id' => $company->id,
                'title' => 'morning',
                'start_time' => '08:00:00',
                'end_time' => '12:00:00',
                'sales_appointment' => '3',
                'executor_appointment' => '2',
            ],
            [
                'company_id' => $company->id,
                'title' => 'Dinner',
                'start_time' => '13:00:00',
                'end_time' => '18:00:00',
                'sales_appointment' => '3',
                'executor_appointment' => '2',
            ],
            [
                'company_id' => $company->id,
                'title' => 'Evening',
                'start_time' => '19:00:00',
                'end_time' => '24:00:00',
                'sales_appointment' => '3',
                'executor_appointment' => '2',
            ]
        ];
        $company->company_agendas()->createMany($agendas);

        $agendaColors = [
            [
                'company_id' => $company->id,
                'title' => 'Kleur voor lege agenda',
                'color' => '#E5DEFF',
            ],
            [
                'company_id' => $company->id,
                'title' => 'Kleur voor volle agenda',
                'color' => '#F97316',
            ]
        ];
        $company->agenda_colors()->createMany($agendaColors);

        $categoryProduct = [
            [
                'name' => 'Installation',
                'description' => 'All installation services',
                'company_id' => $company->id,
            ],
            [
                'name' => 'Maintenance',
                'description' => 'Maintenance services',
                'company_id' => $company->id,
            ]
        ];
        $categories = [];
        foreach ($categoryProduct as $value) {
            $created = CompanyProductCategory::create($value);
            $categories[$created->name] = $created->id;
        }

        $product = [
            [
                'company_id' => $company->id,
                'category_id' => $categories['Installation'],
                'title' => "Solar panel installation",
                'description' => "Complete installation of solar panels including mounting",
                'unit' => "piece",
                'price' => "45000",
                'btw_percentage' => "21",
                'color' => "#FF0000",
            ],
            [
                'company_id' => $company->id,
                'category_id' => $categories['Maintenance'],
                'title' => "Airconditioning",
                'description' => "Split unit air conditioning including installation",
                'unit' => "piece",
                'price' => "120000",
                'btw_percentage' => "21",
                'color' => "#FF0000",
            ],
            [
                'company_id' => $company->id,
                'category_id' => $categories['Installation'],
                'title' => "Maintenance of central heating boiler",
                'description' => "Annual maintenance of central heating system",
                'unit' => "piece",
                'price' => "45000",
                'btw_percentage' => "21",
                'color' => "#FF0000",
            ],
            [
                'company_id' => $company->id,
                'category_id' => $categories['Maintenance'],
                'title' => "Electrical installation",
                'description' => "Installation of electricity per m²",
                'unit' => "m²",
                'price' => "4600",
                'btw_percentage' => "21",
                'color' => "#FF0000",
            ],
            [
                'company_id' => $company->id,
                'category_id' => $categories['Maintenance'],
                'title' => "Heat pump installation",
                'description' => "Complete installation of a heat pump",
                'unit' => "piece",
                'price' => "470000",
                'btw_percentage' => "21",
                'color' => "#FF0000",
            ],
        ];
        $company->company_products()->createMany($product);

        $WorkAgreement = WorkAgreement::create([
            'company_id' => $company->id,
            'warranty' => 5,
            'terms_and_conditions' => 'All work is carried out according to the applicable regulations and standards. The warranty period is 5 years from the date of completion of the work. Exclusions apply for damage caused by external factors such as weather conditions, misuse, or lack of maintenance.',
        ]);

        $workAgreementExclusion = [
            "Removal of asbestos",
            "Painting work",
            "Plasterwork"
        ];
        foreach ($workAgreementExclusion as $value) {
            WorkAgreementExclusion::create([
                'company_id' => $company->id,
                'work_agreement_id' => $WorkAgreement->id,
                'description' => $value
            ]);
        };
        $workPayment = WorkAgreementPayment::create([
            'company_id' => $company->id,
            'work_agreement_id' => $WorkAgreement->id,
            'payment_method' => AgreementPaymentMethodEnum::BANK_TRANSFER->value,
            'total_cash' => fake()->randomFloat(2, 1000, 10000),
        ]);

        $paymentTerms = [
            [
                'payment_id' => $workPayment->id,
                'description' => 'When work starts',
                'status' => AgreementPaymentStatusEnum::AT_THE_START->value,
                'percentage' => 40,
                'total_price' => $workPayment->total_cash * 0.3,
            ],
            [
                'payment_id' => $workPayment->id,
                'description' => 'During work',
                'status' => AgreementPaymentStatusEnum::DURING_WORK->value,
                'percentage' => 50,
                'total_price' => $workPayment->total_cash * 0.7,
            ],
            [
                'payment_id' => $workPayment->id,
                'description' => 'Upon delivery',
                'status' => AgreementPaymentStatusEnum::UPON_DELIVERY->value,
                'percentage' => 10,
                'total_price' => $workPayment->total_cash * 0.7,
            ],
        ];
        $workPayment->terms()->createMany($paymentTerms);

        $mailTemplates = [
            [
                'company_id' => $company->id,
                'type' => 'agreement',
                'subject' => 'Werkovereenkomst [Referentie] - [Bedrijfsnaam]',
                'content' => 'Beste [Naam],

Hartelijk dank voor uw interesse in onze dienstverlening. In de bijlage vindt u de offerte voor het besproken project.

Mocht u nog vragen hebben over de offerte, dan horen wij dat graag.

Met vriendelijke groet,
[Bedrijfsnaam]',
            ],
            [
                'company_id' => $company->id,
                'type' => 'invoice',
                'subject' => 'Factuur [Referentie] - [Bedrijfsnaam]',
                'content' => 'Beste [Naam],

Hartelijk dank voor uw interesse in onze dienstverlening. In de bijlage vindt u de offerte voor het besproken project.

Mocht u nog vragen hebben over de offerte, dan horen wij dat graag.

Met vriendelijke groet,
[Bedrijfsnaam]',
            ],
            [
                'company_id' => $company->id,
                'type' => 'quotation',
                'subject' => 'Offerte [Referentie] - [Bedrijfsnaam]',
                'content' => 'Beste [Naam],
Hartelijk dank voor uw interesse in onze dienstverlening. In de bijlage vindt u de offerte voor het besproken project.

Mocht u nog vragen hebben over de offerte, dan horen wij dat graag.

Met vriendelijke groet,
[Bedrijfsnaam]',
            ],
            [
                'company_id' => $company->id,
                'type' => 'appointment',
                'subject' => 'Afspraak [Referentie] - [Bedrijfsnaam]',
                'content' => 'Beste [Naam],

Hartelijk dank voor uw interesse in onze dienstverlening. In de bijlage vindt u de offerte voor het besproken project.

Mocht u nog vragen hebben over de offerte, dan horen wij dat graag.

Met vriendelijke groet,
[Bedrijfsnaam]',
            ],
            [
                'company_id' => $company->id,
                'type' => 'review',
                'subject' => 'Hoe was uw ervaring met Mijn Dakbedrijf?',
                'content' => 'Beste Jan,

Bedankt voor het kiezen van Mijn Dakbedrijf voor uw recente project. We hopen dat u tevreden bent met het resultaat.

We zouden het zeer waarderen als u een moment neemt om uw ervaring met ons te delen. Uw feedback helpt ons onze service te verbeteren en helpt ook anderen bij het maken van een keuze.

U kunt een review achterlaten via de volgende link: https://example.com/review/123

Bedankt voor uw tijd en moeite!

Met vriendelijke groet,
Het team van [Bedrijfsnaam]',
            ],
        ];
        $company->company_mail_template()->createMany($mailTemplates);
        $company->company_signature()->create([
            'mail_signature' => 'Yours sincerely,
            
            [Name]
            
            [Function]
            
            [Company Name]
            
            T: [Phone number]
            
            E: [Email address]
            
            W: [Website]',
            'company_id' => $company->id,
            'signature_name' => 'admin'
        ]);

        $pipelines = [
            [
                'company_id' => $company->id,
                'color' => '#3b82f6',
                'title' => 'Still to call',
                'subject' => 'Still to call',
                'send_email_automatic' => true,
                'category' => 'new_lead',
                'mail_template' => 'Beste [Naam],
                
                Het item is verplaatst naar de fase: [Fase] op [Datum].
                
                Met vriendelijke groet,Jouw team'
            ],
            [
                'company_id' => $company->id,
                'color' => '#f59e0b',
                'title' => '1x GGH',
                'subject' => '1x GGH',
                'send_email_automatic' => true,
                'category' => 'new_lead',
                'mail_template' => 'Beste [Naam],
                
                Het item is verplaatst naar de fase: [Fase] op [Datum].
                
                Met vriendelijke groet,Jouw team'
            ],
            [
                'company_id' => $company->id,
                'color' => '#f59e0b',
                'title' => '2x GGH',
                'subject' => '2x GGH',
                'send_email_automatic' => true,
                'category' => 'new_lead',
                'mail_template' => 'Beste [Naam],
                
                Het item is verplaatst naar de fase: [Fase] op [Datum].
                
                Met vriendelijke groet,Jouw team'
            ],
            [
                'company_id' => $company->id,
                'color' => '#f59e0b',
                'title' => '3x GGH',
                'subject' => '3x GGH',
                'send_email_automatic' => true,
                'category' => 'new_lead',
                'mail_template' => 'Beste [Naam],
                
                Het item is verplaatst naar de fase: [Fase] op [Datum].
                
                Met vriendelijke groet,Jouw team'
            ],
            [
                'company_id' => $company->id,
                'color' => '#f59e0b',
                'title' => '4x GGH',
                'subject' => '4x GGH',
                'send_email_automatic' => true,
                'category' => 'new_lead',
                'mail_template' => 'Beste [Naam],
                
                Het item is verplaatst naar de fase: [Fase] op [Datum].
                
                Met vriendelijke groet,Jouw team'
            ],
            [
                'company_id' => $company->id,
                'color' => '#f59e0b',
                'title' => '5x GGH',
                'subject' => '5x GGH',
                'send_email_automatic' => true,
                'category' => 'new_lead',
                'mail_template' => 'Beste [Naam],
                
                Het item is verplaatst naar de fase: [Fase] op [Datum].
                
                Met vriendelijke groet,Jouw team'
            ],
            [
                'company_id' => $company->id,
                'color' => '#f59e0b',
                'title' => '6x GGH',
                'subject' => '6x GGH',
                'send_email_automatic' => true,
                'category' => 'new_lead',
                'mail_template' => 'Beste [Naam],
                
                Het item is verplaatst naar de fase: [Fase] op [Datum].
                
                Met vriendelijke groet,Jouw team'
            ],
            [
                'company_id' => $company->id,
                'color' => '#f59e0b',
                'title' => 'Planned',
                'subject' => 'Planned',
                'send_email_automatic' => true,
                'category' => 'new_lead',
                'mail_template' => 'Beste [Naam],
                
                Het item is verplaatst naar de fase: [Fase] op [Datum].
                
                Met vriendelijke groet,Jouw team'
            ],
            [
                'company_id' => $company->id,
                'color' => '#f59e0b',
                'title' => 'Cancelled',
                'subject' => 'Cancelled',
                'send_email_automatic' => true,
                'category' => 'new_lead',
                'mail_template' => 'Beste [Naam],
                
                Het item is verplaatst naar de fase: [Fase] op [Datum].
                
                Met vriendelijke groet,Jouw team'
            ],

        ];

        $categories = [
            'new_lead' => [
                ...$pipelines,
            ],
            'callback_list' => [
                ...$pipelines,
            ],
            'follow_up_quote' => [
                [
                    'title' => 'Still to call',
                    'subject' => 'Still to call',
                    'color' => '#3b82f6',
                    'mail_template' => 'Beste [Naam],
                    
                    Wij nemen binnenkort contact met u op om uw offerte verder te bespreken.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
                [
                    'title' => 'Re sent',
                    'subject' => 'Re sent',
                    'color' => '#10b981',
                    'mail_template' => 'Beste [Naam],
                    
                    Uw offerte is opnieuw verzonden. Gelieve deze te bekijken en ons te laten weten of alles in orde is.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
                [
                    'title' => 'Negotiation',
                    'subject' => 'Negotiation',
                    'color' => '#f59e0b',
                    'mail_template' => 'Beste [Naam],
                    
                    We bevinden ons momenteel in de onderhandelingsfase met betrekking tot uw offerte.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
                [
                    'title' => 'Accepted',
                    'subject' => 'Accepted',
                    'color' => '#22c55e',
                    'mail_template' => 'Beste [Naam],
                    
                    Bedankt! Uw offerte is geaccepteerd. We nemen spoedig contact met u op voor de volgende stappen.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
                [
                    'title' => 'Lost',
                    'subject' => 'Lost',
                    'color' => '#ef4444',
                    'mail_template' => 'Beste [Naam],
                    
                    Uw offerte is helaas niet geaccepteerd. Mocht u nog vragen hebben of een nieuwe offerte willen ontvangen, laat het ons gerust weten.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
            ],

            'follow_up_invoice' => [
                [
                    'title' => 'Still to call',
                    'subject' => 'Still to call',
                    'color' => '#3b82f6',
                    'mail_template' => 'Beste [Naam],
                    
                    We nemen binnenkort contact met u op over de openstaande factuur.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
                [
                    'title' => 'Payment Credited',
                    'subject' => 'Payment Credited',
                    'color' => '#10b981',
                    'mail_template' => 'Beste [Naam],
                    
                    Uw betaling is ontvangen. Hartelijk dank voor de snelle afhandeling.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
                [
                    'title' => 'Refuses to pay',
                    'subject' => 'Refuses to pay',
                    'color' => '#ef4444',
                    'mail_template' => 'Beste [Naam],
                    
                    We hebben begrepen dat u de betaling niet wilt uitvoeren. Mocht er iets mis zijn, neem dan gerust contact met ons op om dit te bespreken.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
                [
                    'title' => 'Pay appointment',
                    'subject' => 'Pay appointment',
                    'color' => '#f59e0b',
                    'mail_template' => 'Beste [Naam],
                    
                    We hebben een betalingsafspraak ingepland. Dank voor uw medewerking.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
                [
                    'title' => 'Paid',
                    'subject' => 'Paid',
                    'color' => '#22c55e',
                    'mail_template' => 'Beste [Naam],
                    
                    Uw factuur is volledig betaald. Bedankt voor uw betaling!
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
            ],

            'guaranteed_schedule' => [
                [
                    'title' => 'In te plannen',
                    'subject' => 'In te plannen',
                    'color' => '#3b82f6',
                    'mail_template' => 'Beste [Naam],
                    
                    We zullen binnenkort contact met u opnemen om een afspraak in te plannen voor uw garantieaanvraag.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
                [
                    'title' => 'Called',
                    'subject' => 'Called',
                    'color' => '#10b981',
                    'mail_template' => 'Beste [Naam],
                    
                    We hebben telefonisch contact met u opgenomen in verband met uw garantieaanvraag.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
                [
                    'title' => 'Scheduled',
                    'subject' => 'Scheduled',
                    'color' => '#f59e0b',
                    'mail_template' => 'Beste [Naam],
                    
                    Uw afspraak voor de garantie is ingepland. We zien u graag op de afgesproken datum.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
                [
                    'title' => 'Not resolved',
                    'subject' => 'Not resolved',
                    'color' => '#ef4444',
                    'mail_template' => 'Beste [Naam],
                    
                    Helaas is het probleem nog niet opgelost. We nemen opnieuw contact met u op om dit te verhelpen.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
                [
                    'title' => 'Solved',
                    'subject' => 'Solved',
                    'color' => '#22c55e',
                    'mail_template' => 'Beste [Naam],
                    
                    Uw garantieprobleem is succesvol opgelost. Bedankt voor uw geduld en vertrouwen.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
            ],
        ];
        foreach ($categories as $category => $cards) {
            foreach ($cards as $card) {
                PipelineCard::create([
                    'company_id' => $company->id,
                    'color' => $card['color'],
                    'title' => $card['title'],
                    'subject' => $card['subject'],
                    'send_email_automatic' => true,
                    'category' => $category,
                    'mail_template' => $card['mail_template'],
                ]);
            }
        }

        CompanyReputation::create([
            'company_id' => $company->id,
            'delay' => 3,
            'min_display_rating' => 3,
            'subject' => 'Feedback',
            'mail_template' => 'Beste [Naam],

Hartelijk dank voor uw feedback. We waarderen uw mening en nemen uw opmerkingen ter harte.

Met vriendelijke groet,
[Bedrijfsnaam]'
        ]);
    }
}
