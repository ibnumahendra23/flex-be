<?php

/**
 * API routes for Flexavi SAAS
 *
 * Onboarding & Billing Flow:
 * 1. User registers and logs in.
 * 2. If user has no company, redirect to company setup.
 * 3. After company setup, user is redirected to dashboard (email verification required for management actions).
 * 4. User is prompted to add a payment method (Stripe via Laravel Cashier).
 * 5. Once a payment method is added, user can activate a trial (trial is only available ONCE per company).
 * 6. After trial, Stripe will auto-bill the company based on the selected/default package.
 * 7. All billing, payment, and subscription logic is company-based (not user-based).
 *
 * Notes:
 * - Trial activation endpoint is POST /setting/trial. Backend enforces one trial per company. Frontend should provide user feedback if trial is unavailable.
 * - Stripe webhook endpoint should be enabled and robust for production (see PaymentController).
 * - See backend services/controllers for detailed logic and docblocks.
 */

use App\Http\Controllers\Dashboard\AdminController;
use App\Http\Controllers\Dashboard\AgreementController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\CompanyController;
use App\Http\Controllers\Dashboard\PackageController;
use App\Http\Controllers\Dashboard\PaymentController;
use App\Http\Controllers\Dashboard\ProjectController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\Dashboard\SettingController;
use App\Http\Controllers\Dashboard\SubscriptionController;
use App\Http\Controllers\Dashboard\LeadController;
use App\Http\Controllers\Dashboard\InvoiceController;
use App\Http\Controllers\Dashboard\QuoteController;
use App\Http\Controllers\Dashboard\AppointmentController;
use App\Http\Controllers\Dashboard\CalculatorController;
use App\Http\Controllers\Dashboard\CostController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\PipelineCardController;
use App\Http\Controllers\Dashboard\PipelineController;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\Dashboard\RequestFeatureController;
use App\Http\Controllers\Dashboard\StaffController;
use App\Http\Controllers\Integration\WebhookController;
use App\Http\Controllers\Integration\WebhookIngressController;
use App\Http\Controllers\Integration\WebhookLogController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// ----------------------
// Public endpoints
// ----------------------
// Packages: List and show available subscription packages
Route::apiResource('package', PackageController::class)->only(['index', 'show']);

//webhook untuk stripe
Route::post('stripe/webhooks', [PaymentController::class, 'handleWebhook']);
Route::post('public/webhooks/{company}/wordpress-lead', [WebhookIngressController::class, 'handleWordpressLead']);
// ----------------------
// Protected endpoints (require authentication, localization)
// ----------------------
Route::middleware(['api', 'auth:sanctum', 'localize'])->group(function () {

    // Onboarding: Only allow company/project/team management after email verification
    Route::middleware(['verified'])->group(function () { // add middleware for subscription activation 'subscribed'

        // Company management (CRUD)
        Route::apiResource('company', CompanyController::class)->only(['index', 'show', 'store', 'update', 'destroy']);
        // Project management (CRUD)
        Route::prefix('projects')->group(function () {
            Route::get('/', [ProjectController::class, 'index']);
            Route::get('/list-summary', [ProjectController::class, 'listSummary']);
            Route::post('/', [ProjectController::class, 'store']);
            Route::delete('/', [ProjectController::class, 'destroy']);
            Route::put('/{data}', [ProjectController::class, 'update']);
            Route::get('/{data}/lists/sells', [ProjectController::class, 'listSells']);

            Route::get('/overview/{data}', [ProjectController::class, 'overviewProject']);
            Route::get('/detail-summary/{data}', [ProjectController::class, 'detailSummary']);

            Route::post('/create/{data}/notes', [ProjectController::class, 'storeProjectNote']);
            Route::get('/list/{data}/notes', [ProjectController::class, 'listProjectNote']);

            // Task
            Route::get('/list/{data}/tasks', [ProjectController::class, 'listProjectTasks']);
            Route::post('/create/{data}/tasks', [ProjectController::class, 'storeProjectTasks']);
            Route::patch('/update/{data}/tasks', [ProjectController::class, 'updateProjectTasks']);
            Route::delete('/destroy/{data}/tasks', [ProjectController::class, 'destroyProjectTasks']);

            // User / Personil
            Route::get('/list/{data}/users', [ProjectController::class, 'listProjectUsers']);
            Route::post('/create/{data}/users', [ProjectController::class, 'storeProjectUsers']);
            Route::delete('/destroy/{data}/users', [ProjectController::class, 'destroyProjectUsers']);

            // Photo
            Route::get('/list/{data}/photos', [ProjectController::class, 'listProjectPhotos']);
            Route::post('/create/{data}/photos', [ProjectController::class, 'storeProjectPhotos']);
            Route::delete('/destroy/{data}/photos', [ProjectController::class, 'destroyProjectPhotos']);

            // Document
            Route::get('/list/{data}/documents', [ProjectController::class, 'listProjectDocuments']);
            Route::post('/create/{data}/documents', [ProjectController::class, 'storeProjectDocuments']);
            Route::delete('/destroy/{data}/documents', [ProjectController::class, 'destroyProjectDocuments']);

            // Appointment
            Route::get('/list/{data}/appointments', [ProjectController::class, 'listProjectAppointments']);
            Route::post('/create/{data}/appointments', [ProjectController::class, 'storeProjectAppointments']);
            Route::delete('/destroy/{data}/appointments', [ProjectController::class, 'destroyProjectAppointments']);

            // Cost
            Route::get('/list/{data}/costs', [ProjectController::class, 'listProjectCosts']);
            Route::post('/create/{data}/costs', [ProjectController::class, 'storeProjectCosts']);
            Route::delete('/destroy/{data}/costs', [ProjectController::class, 'destroyProjectCosts']);

            // Lead
            Route::get('/list/{data}/leads', [ProjectController::class, 'listProjectLeads']);
            Route::post('/create/{data}/leads', [ProjectController::class, 'storeProjectLeads']);
            Route::delete('/destroy/{data}/leads', [ProjectController::class, 'destroyProjectLeads']);

            // Profit Calculation
            Route::get('/profit-calculation/{data}', [ProjectController::class, 'profitCalculation']);
        });
        // Invoice management (CRUD)
        Route::get('invoices/summary', [InvoiceController::class, 'summary']);
        Route::apiResource('invoices', InvoiceController::class)->only(['index', 'show', 'store', 'update']);
        Route::delete('invoices', [InvoiceController::class, 'destroy']);
        Route::post('invoices/{id}/send', [InvoiceController::class, 'sendInvoice']);
        Route::post('invoices/open-ai', [InvoiceController::class, 'createInvoiceFromAi']);
        Route::put('invoices/{id}/status', [InvoiceController::class, 'updateStatus']);
        Route::post('invoices/{id}/create-stripe-invoice', [InvoiceController::class, 'createStripeInvoice']);

        // Quote management (CRUD)
        Route::get('quotes/statistics', [QuoteController::class, 'statistics']);
        Route::get('quotes/by-status', [QuoteController::class, 'byStatus']);
        Route::get('quotes/expired', [QuoteController::class, 'expired']);
        Route::get('quotes/search', [QuoteController::class, 'search']);
        Route::apiResource('quotes', QuoteController::class)->only(['index', 'show', 'store', 'update']);
        Route::delete('quotes', [QuoteController::class, 'destroy']);
        Route::post('quotes/{data}/send', [QuoteController::class, 'send']);
        Route::put('quotes/{data}/status', [QuoteController::class, 'updateStatus']);
        Route::post('quotes/{id}/convert', [QuoteController::class, 'convertToInvoice']);

        // Appointment management (CRUD)
        Route::get('appointments/calendar', [AppointmentController::class, 'calendar']);
        Route::get('appointments/dashboard', [AppointmentController::class, 'dashboard']);
        Route::get('appointments/team-availability', [AppointmentController::class, 'teamAvailability']);
        Route::post('appointments/optimize-route', [AppointmentController::class, 'optimizeRoute']);
        Route::get('appointments/list-day', [AppointmentController::class, 'listAppointmentDays']);

        // Appointment Task management (CRUD)
        Route::get('appointments/{team_id}/task', [AppointmentController::class, 'listAppointmentTasks']);
        Route::post('appointments/{team_id}/task', [AppointmentController::class, 'storeAppointmentTasks']);
        Route::patch('appointments/{team_id}/task', [AppointmentController::class, 'updateAppointmentTasks']);
        Route::delete('appointments/{team_id}/task', [AppointmentController::class, 'destroyAppointmentTasks']);
        Route::get('appointments/{team_id}/download-pdf', [AppointmentController::class, 'downloadPdf']);

        // Appointment Team management
        Route::get('appointment-team/{team_id}/list', [AppointmentController::class, 'listAppointmentTeams']);

        // Appointment Note management (CRUD)
        Route::get('appointments/{data}/notes', [AppointmentController::class, 'listAppointmentNotes']);
        Route::post('appointments/{data}/notes', [AppointmentController::class, 'storeAppointmentNote']);
        Route::delete('appointments/{data}/notes', [AppointmentController::class, 'destroyAppointmentNotes']);

        Route::put('appointments/auto-assign', [AppointmentController::class, 'appointmentAutoAssign']);

        Route::apiResource('appointments', AppointmentController::class)->only(['index', 'show', 'store', 'update']);
        Route::delete('appointments', [AppointmentController::class, 'destroy']);
        Route::post('appointments/{appointment}/confirm', [AppointmentController::class, 'confirm']);
        Route::post('appointments/{appointment}/reschedule', [AppointmentController::class, 'reschedule']);

        // Team management (CRUD, under settings, add team)
        Route::prefix('setting')->group(function () {
            Route::post('/team', [SettingController::class, 'storeTeam']);
            Route::get('/team', [SettingController::class, 'indexTeam']);
            Route::get('/team/{data}', [SettingController::class, 'showTeam']);
            Route::put('/team/{data}', [SettingController::class, 'updateTeam']);
            Route::delete('/team/{data}', [SettingController::class, 'destroyTeam']);
            Route::post('/team/employee', [SettingController::class, 'addTeamEmployee']);
            Route::delete('/team/{data}/employee', [SettingController::class, 'removeTeamEmployee']);
        });

        // Product management (CRUD)
        Route::prefix('/products')->group(function () {
            // Product Management (CRUD)
            Route::get('/list', [ProductController::class, 'listProduct']);
            Route::get('/show/{data}', [ProductController::class, 'showProduct']);
            Route::post('/create', [ProductController::class, 'storeProduct']);
            Route::patch('/update/{data}', [ProductController::class, 'updateProduct']);
            Route::delete('/delete', [ProductController::class, 'destroyProduct']);

            // Category Management (CRUD)
            Route::prefix('/category')->group(function () {
                Route::get('/list', [ProductController::class, 'listCategoryProduct']);
                Route::post('/create', [ProductController::class, 'storeCategoryProduct']);
                Route::patch('/update/{data}', [ProductController::class, 'updateCategoryProduct']);
                Route::delete('/delete', [ProductController::class, 'destroyCategoryProduct']);
            });
        });

        // Agreement management (CRUD)
        Route::prefix('agreements')->group(function () {
            Route::get('/', [AgreementController::class, 'listAgreements']);
            Route::post('/', [AgreementController::class, 'storeAgreement']);
            Route::get('/{data}', [AgreementController::class, 'showAgreement']);
            Route::patch('/{data}', [AgreementController::class, 'updateAgreement']);
            Route::delete('/', [AgreementController::class, 'destroyAgreement']);
            Route::post('/{data}/send', [AgreementController::class, 'send']);
        });

        // Cost management (CRUD)
        Route::prefix('costs')->group(function () {
            Route::get('/export', [CostController::class, 'export']);
            Route::get('/', [CostController::class, 'index']);
            Route::post('/', [CostController::class, 'store']);
            Route::get('/{data}', [CostController::class, 'show']);
            Route::patch('/{data}', [CostController::class, 'update']);
            Route::delete('/', [CostController::class, 'destroy']);
            Route::put('/remove-project/{data}', [CostController::class, 'removeProject']);
            Route::post('/attachments/{data}', [CostController::class, 'attachments']);
            Route::post('/create-by-ai', [CostController::class, 'storeCostByAi']);
            Route::get('/attachments/{data}', [CostController::class, 'listAttachments']);
        });

        // Pipeline card management (CRUD)
        Route::prefix('pipeline-cards')->group(function () {
            Route::get('/', [PipelineController::class, 'listPipelineCard']);
            Route::post('/', [PipelineController::class, 'storePipelineCard']);
            Route::put('/{data}', [PipelineController::class, 'updatePipelineCard']);
            Route::delete('/', [PipelineController::class, 'destroyPipelineCard']);
        });

        // Pipeline management (CRUD)
        Route::prefix('pipelines')->group(function () {
            Route::get('/category', [PipelineController::class, 'categoryPipelines']);

            // Pipeline Note management (CRUD)
            Route::get('/{data}/notes', [PipelineController::class, 'listNotesPipelines']);
            Route::post('/{data}/notes', [PipelineController::class, 'storeNotesPipelines']);
            Route::delete('/{data}/notes', [PipelineController::class, 'destroyNotesPipelines']);

            // Pipeline Document management (CRUD)
            Route::get('/{data}/documents', [PipelineController::class, 'listDocumentsPipelines']);
            Route::post('/{data}/documents', [PipelineController::class, 'storeDocumentsPipelines']);
            Route::delete('/{data}/documents', [PipelineController::class, 'destroyDocumentsPipelines']);


            Route::get('/{data}', [PipelineController::class, 'showPipelines']);
            Route::get('/card/{data}', [PipelineController::class, 'listPipelines']);
            Route::post('/', [PipelineController::class, 'storePipelines']);
            Route::put('/{data}', [PipelineController::class, 'updatePipelines']);
            Route::delete('/', [PipelineController::class, 'destroyPipelines']);
        });

        // Lead management (for marketing/sales, company-based)
        Route::get('lead/{data}/summary', [LeadController::class, 'detailSummary']);
        Route::get('lead/{data}/activities', [LeadController::class, 'listActivities']);

        // Lead note management (CRUD)
        Route::get('lead/{data}/notes', [LeadController::class, 'listLeadNotes']);
        Route::post('lead/{data}/notes', [LeadController::class, 'storeLeadNote']);
        Route::delete('lead/{data}/notes', [LeadController::class, 'destroyLeadNotes']);

        // Lead document management (CRUD)
        Route::get('lead/{data}/documents', [LeadController::class, 'listLeadDocuments']);
        Route::post('lead/{data}/documents', [LeadController::class, 'storeLeadDocument']);
        Route::delete('lead/{data}/documents', [LeadController::class, 'destroyLeadDocuments']);

        Route::apiResource('lead', LeadController::class)
            ->only(['index', 'show', 'store', 'update'])
            ->parameters(['lead' => 'data']);
        Route::delete('/lead', [LeadController::class, 'destroy']);

        Route::get('/lead/{data}/review', [LeadController::class, 'listReview']);

        Route::prefix('calculator')->group(function () {
            Route::get('/', [CalculatorController::class, 'listCalculators']);
            Route::get('/{calculator_id}/tabs', [CalculatorController::class, 'tabsCalculator']);
            Route::get('/{calculator_id}', [CalculatorController::class, 'showCalculator']);
            Route::post('/', [CalculatorController::class, 'storeCalculator']);
            Route::patch('/{calculator_id}', [CalculatorController::class, 'updateCalculator']);
            Route::delete('/', [CalculatorController::class, 'destroyCalculator']);
        });
    });

    // ----------------------
    // Profile management (view/update/delete, email verification)
    // ----------------------
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'show']);
        Route::patch('/', [ProfileController::class, 'update']);
        Route::delete('/', [ProfileController::class, 'destroy']);
        Route::post('/email', [ProfileController::class, 'requestEmail']); // Request email verification
        Route::put('/email', [ProfileController::class, 'verifyEmail']);   // Verify email
        Route::get('/permissions', [SettingController::class, 'listUserRolePermissions']); // Get company permissions from package used where auth
    });

    // ----------------------
    // Company settings, payment, and subscription endpoints
    // ----------------------
    Route::middleware('owner-company')->prefix('setting')->group(function () {
        // Stripe payment method setup and trial activation
        Route::post('/intent', [SettingController::class, 'createIntent']); // Create Stripe SetupIntent for payment method
        Route::put('/package', [SettingController::class, 'updatePackage']); // Update company subscription package
        Route::put('/payment', [SettingController::class, 'updatePayment']); // Add or update payment method (Stripe)
        Route::post('/trial', [SettingController::class, 'createTrial']); // Activate free trial (only once per company, enforced in backend)
        Route::get('/package', [AdminController::class, 'listPackage']);

        Route::post('/customer-session', [SettingController::class, 'createCustomerSession']);

        // Company setup and management (for onboarding and settings)
        // Route::get('/', [SettingController::class, 'listUserCompany']);   // list roles employee
        Route::post('/company', [SettingController::class, 'setupCompany']); // Initial company setup after registration
        Route::get('/company', [SettingController::class, 'showCompany']);   // Get current company info
        Route::put('/company', [SettingController::class, 'updateCompany']); // Update company info
        Route::delete('/company', [SettingController::class, 'destroyCompany']); // Delete company
        Route::post('/company/exist-email', [SettingController::class, 'existEmail']);   // check email is exist on company
        Route::post('/company/exist-phone', [SettingController::class, 'existPhone']);   // check phone is exist on company
        Route::get('/company/work-days', [SettingController::class, 'listWorkDayEmployee']);   // list work days

        // Employee invitation management (invite, accept, reject, resend, cancel)
        Route::prefix('/company')->group(function () {
            Route::get('/package-permissions', [SettingController::class, 'listPermissions']); // Get company permissions from package used
            Route::get('/role-permissions', [SettingController::class, 'listCompanyRolePermissions']); // Get company permissions from package used

            Route::prefix('/roles')->group(function () {
                Route::get('/permission', [SettingController::class, 'listRolePermission']);  // get role permission
                Route::put('/permission', [SettingController::class, 'updateRolePermission']);  // give role permission

                Route::get('/', [SettingController::class, 'listRoleEmployee']);   // list roles
                Route::post('/', [SettingController::class, 'storeRoleEmployee']);   // create role
                Route::put('/{data}', [SettingController::class, 'updateRoleEmployee']);   // update role
                Route::delete('/', [SettingController::class, 'destroyRoleEmployee']);   // delete role
            });

            Route::get('/employee', [SettingController::class, 'listEmployee']); // List employees in the company
            // Route::get('/employee/{data}', [SettingController::class, 'showEmployee']);
            Route::put('/employee/{data}', [SettingController::class, 'updateEmployee']);
            Route::delete('/employee', [SettingController::class, 'destroyEmployee']);

            Route::prefix('/invitation')->group(function () {
                Route::prefix('/employee')->group(function () {
                    Route::get('/', [SettingController::class, 'listEmployeeInvitation']);
                    Route::post('/', [SettingController::class, 'inviteEmployee']);
                    Route::put('/{data}', [SettingController::class, 'resendEmployeeInvitation']);
                    Route::delete('/{data}', [SettingController::class, 'cancelEmployeeInvitation']);
                });

                // Customer invitation management
            });
        });

        Route::prefix('/agenda')->group(function () {
            Route::get('/list', [SettingController::class, 'listCompanyAgenda'])->withoutMiddleware('owner-company');
            Route::post('/create', [SettingController::class, 'createCompanyAgenda']);

            Route::prefix('/color')->group(function () {
                Route::get('/list', [SettingController::class, 'listCompanyAgendaColor']);
                Route::put('/update', [SettingController::class, 'updateCompanyAgendaColor']);
            });
        });

        Route::prefix('/work-agreement')->group(function () {
            Route::get('/', [SettingController::class, 'showCompanyWorkAgreements']);
            Route::patch('/', [SettingController::class, 'updateCompanyWorkAgreements']);
        });

        Route::prefix('/attachments')->group(function () {
            Route::get('/', [SettingController::class, 'listAttachments']);
            Route::post('/', [SettingController::class, 'storeAttachments']);
            Route::delete('/', [SettingController::class, 'destroyAttachments']);
        });
        Route::prefix('/mail-template')->group(function () {
            Route::get('/', [SettingController::class, 'listMailTemplates']);
            Route::patch('/', [SettingController::class, 'updateMailTemplates']);
        });
        Route::prefix('/signature')->group(function () {
            Route::get('/', [SettingController::class, 'listSignature']);
            Route::patch('/', [SettingController::class, 'updateSignature']);
        });
        Route::prefix('/reputation')->group(function () {
            Route::get('/', [SettingController::class, 'listReputation']);
            Route::patch('/', [SettingController::class, 'updateReputation']);
        });

        // Legacy webhook routes (deprecated while rebuilding webhook system)
        // Route::prefix('/webhook')->group(function () {
        //     Route::get('/', [SettingController::class, 'listWebhook']);
        //     Route::put('/{webhook}', [SettingController::class, 'updateWebhook']);
        //     Route::delete('/', [SettingController::class, 'destroyWebhook']);
        //     Route::post('/', [SettingController::class, 'storeWebhook']);
        // });

        Route::prefix('/setting/integrations/webhooks')->group(function () {
            Route::get('/', [WebhookController::class, 'index']);
            Route::post('/', [WebhookController::class, 'store']);
            Route::put('/{webhook}', [WebhookController::class, 'update']);
            Route::delete('/{webhook}', [WebhookController::class, 'destroy']);
            Route::post('/{webhook}/regenerate-secret', [WebhookController::class, 'regenerateSecret']);
            Route::get('/logs', [WebhookLogController::class, 'index']);
        });
    });

    // Employee List
    // Route::post('/accept', [SettingController::class, 'acceptEmployeeInvitation']);
    // Route::put('/update', [SettingController::class, 'updateEmployeeUser']);
    // Route::delete('/delete/{data}', [SettingController::class, 'deleteEmployeeUser']);
    // ----------------------
    // Subscription and lead management
    // ----------------------
    // Subscription: View current and available subscriptions (company-based)
    Route::apiResource('subscription', SubscriptionController::class)
        ->only(['index', 'show']);



    Route::prefix('admin')->middleware('admin')->group(function () {
        // Overview Dashboard for admin
        Route::prefix('overview')->group(function () {
            Route::get('/member', [AdminController::class, 'overviewMember']);
            Route::get('/profit', [AdminController::class, 'overviewProfit']);
        });

        // Members
        Route::prefix('members')->group(function () {
            Route::get('/', [AdminController::class, 'listMembers']);
            Route::put('{company_id}/status', [AdminController::class, 'statusMember']); // active / inactive / suspended
            Route::put('{company_id}/add-periode', [AdminController::class, 'memberAddPeriode']);
        });

        // Subscription
        Route::prefix('subscription')->group(function () {
            Route::get('/', [AdminController::class, 'listSubscriptions']);
        });

        // Package
        Route::prefix('package')->group(function () {
            Route::get('/', [AdminController::class, 'listPackage']);
            Route::patch('/', [AdminController::class, 'updatePackage']);
            Route::get('features', [AdminController::class, 'listPackageFeatures']);
            Route::get('features/category', [AdminController::class, 'listPackageFeaturesCategory']);
            Route::post('features/status', [AdminController::class, 'updateFeatureStatus']);
        });

        // FAQ
        Route::prefix('faq')->group(function () {
            // Category
            Route::get('/categories', [AdminController::class, 'listFaqCategory']);
            Route::post('categories', [AdminController::class, 'storeFaqCategory']);
            Route::put('categories/{data}', [AdminController::class, 'updateFaqCategory']);
            Route::delete('categories', [AdminController::class, 'destroyFaqCategory']);

            // FAQ
            Route::get('/', [AdminController::class, 'listFaq']);
            Route::get('/{data}', [AdminController::class, 'showFaq']);
            Route::post('/', [AdminController::class, 'storeFaq']);
            Route::patch('/{data}', [AdminController::class, 'updateFaq']);
            Route::delete('/', [AdminController::class, 'destroyFaq']);
        });

        // Partners
        Route::prefix('partners')->group(function () {
            Route::get('/', [AdminController::class, 'listPartners']);
            Route::get('/{data}', [AdminController::class, 'showPartners']);
            Route::post('/', [AdminController::class, 'storePartners']);
            Route::patch('{data}', [AdminController::class, 'updatePartners']);
            Route::delete('/', [AdminController::class, 'destroyPartners']);
        });

        // Support
        Route::prefix('supports')->group(function () {
            Route::get('/', [AdminController::class, 'listTicket']);
            Route::get('/{support_id}', [AdminController::class, 'showTicket']);
            // Route::post('/', [AdminController::class, 'storeTicket']); // ticket must create from owner company
            Route::put('/{support_id}', [AdminController::class, 'updateTicket']);
            Route::get('/{support_id}/messages', [AdminController::class, 'getMessage']);
            Route::post('/{support_id}/messages', [AdminController::class, 'storeMessage']);
        });

        // Request Feature
        Route::prefix('request-feature')->group(function () {
            Route::get('/{data}', [StaffController::class, 'showRequestFeature']);
            Route::get('/', [StaffController::class, 'listRequestFeatures']);
            Route::get('/{data}/comments', [StaffController::class, 'listRequestFeatureComments']);
            Route::put('/{data}', [StaffController::class, 'updateStatusRequestFeature']);
            Route::delete('/', [StaffController::class, 'destroyRequestFeature']);
        });
    });



    Route::prefix('community')->group(function () {

        Route::prefix('posts')->group(function () {
            Route::get('/', [AdminController::class, 'listPostsCommunity']);
            Route::get('/{community_id}', [AdminController::class, 'showPostsCommunity']);
            Route::post('/', [AdminController::class, 'storePostsCommunity']);
        });

        Route::prefix('group')->group(function () {
            Route::get('/', [AdminController::class, 'listGroup']);
        });
    });

    // Dashboard for company
    Route::prefix('overview')->group(function () {
        Route::get('/agreement', [DashboardController::class, 'overviewAgreement']);
        Route::get('/total-profit', [DashboardController::class, 'totalProfit']);
        Route::get('/total-quote', [DashboardController::class, 'totalQuote']);
        Route::get('/customer-review', [DashboardController::class, 'customerReviews']);
        Route::get('/best-selling-services', [DashboardController::class, 'bestSellingService']);
        Route::get('/conversion-rate', [DashboardController::class, 'conversionRate']);
        Route::get('/reviews', [DashboardController::class, 'reviews']);
        Route::get('/upcoming-appointment', [DashboardController::class, 'upcomingAppointment']);

        // Dashboard for employee
        Route::prefix('employee')->group(function () {
            Route::get('/agreement', [DashboardController::class, 'employeeOverviewAgreement']);
            Route::get('/total-profit', [DashboardController::class, 'employeeTotalProfit']);
            Route::get('/total-quote', [DashboardController::class, 'employeeTotalQuote']);
            // Route::get('/customer-review', [DashboardController::class, 'customerReviews']);
            // Route::get('/best-selling-services', [DashboardController::class, 'bestSellingService']);
            // Route::get('/conversion-rate', [DashboardController::class, 'employeeConversionRate']);
            // Route::get('/reviews', [DashboardController::class, 'reviews']);
            Route::get('/upcoming-appointment', [DashboardController::class, 'employeeUpcomingAppointment']);
        });

        Route::prefix('employee-administrator')->group(function () {
            Route::get('/agreement', [DashboardController::class, 'overviewAgreement']);
            Route::get('/total-profit', [DashboardController::class, 'totalProfit']);
            Route::get('/total-quote', [DashboardController::class, 'totalQuote']);
            Route::get('/customer-review', [DashboardController::class, 'customerReviews']);
            Route::get('/best-selling-services', [DashboardController::class, 'bestSellingService']);
            Route::get('/conversion-rate', [DashboardController::class, 'conversionRate']);
            Route::get('/reviews', [DashboardController::class, 'reviews']);
            Route::get('/upcoming-appointment', [DashboardController::class, 'upcomingAppointment']);
        });
    });


    Route::prefix('staff')->group(function () {

        // Feature Request
        Route::prefix('request-feature')->group(function () {
            Route::get('/', [StaffController::class, 'listRequestFeatures']);
            Route::get('/{data}/comments', [StaffController::class, 'listRequestFeatureComments']);
            Route::post('/{data}/comments', [StaffController::class, 'storeRequestFeatureComments']);
            Route::get('/{data}', [StaffController::class, 'showRequestFeature']);
            Route::post('/{data}', [StaffController::class, 'reactionRequestFeature']);
            Route::post('/', [StaffController::class, 'storeRequestFeature']);
            Route::put('/{data}', [StaffController::class, 'updateRequestFeature']);
        });

        // FAQ
        Route::prefix('faq')->group(function () {
            // Category
            Route::get('/categories', [AdminController::class, 'listFaqCategory']);

            // FAQ
            Route::get('/', [AdminController::class, 'listFaq']);
            Route::get('/{data}', [AdminController::class, 'showFaq']);
        });

        // Support
        Route::prefix('supports')->group(function () {
            Route::get('/', [AdminController::class, 'listTicket']);
            Route::get('/{support_id}', [AdminController::class, 'showTicket']);
            Route::post('/', [AdminController::class, 'storeTicket']);
            Route::get('/{support_id}/messages', [AdminController::class, 'getMessage']);
            Route::post('/{support_id}/messages', [AdminController::class, 'storeMessage']);
        });
    });

    Route::get('partners', [AdminController::class, 'listPartners']);
});

// ----------------------
// Authentication routes (register, login, etc.)
// ----------------------
require __DIR__ . '/auth.php';
require __DIR__ . '/portal.php';
