<?php

namespace App\Services\Auth;

use App\Enums\CompanyStatusEnum;
use App\Enums\RoleEnum;
use App\Exceptions\TranslatableException;
use App\Helpers\ResponseHelper;
use App\Mail\Auth\EmailVerification;
use App\Models\CompanyInvitation;
use App\Models\Role;
use App\Models\User;
use App\Repositories\Auth\AuthRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Laravel\Sanctum\NewAccessToken;
use Illuminate\Http\Request;
use App\Enums\CompanyInvitationStatusEnum;

class AuthService
{
    protected $repository;

    public function __construct(AuthRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function login($request): NewAccessToken
    {
        $credentials = $request->only(['email', 'password']);

        if (!Auth::attempt($credentials)) {
            throw new TranslatableException(
                401,
                '',
                'api.ERROR.AUTH.INVALID_CREDENTIALS'
            );
        }

        $user = Auth::user();

        if ($user->mainCompany()) {
            if ($user->company_user->status === CompanyStatusEnum::SUSPENDED->value) {
                throw new TranslatableException(
                    403,
                    'api.ERROR.AUTH.SUSPENDED_COMPANY_USER',
                    'api.ERROR.AUTH.SUSPENDED_COMPANY_USER'
                );
            }
        }

        $expiresAt = now()->addDay();

        $isRemembered = filter_var($request->input('remember_me'), FILTER_VALIDATE_BOOLEAN);

        if ($isRemembered) {
            $expiresAt = now()->addDays(30);
        }

        $token = $user->createToken('api', [], $expiresAt);

        return $token;
    }

    /**
     * Create a new user.
     *
     * @param array<string, string> $input
     *
     * @return User
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function register($request): User
    {
        $normalizedEmail = strtolower($request->email);

        $verificationData = [
            'email_verified_at' => null,
            'email_verification_code' => rand(100000, 999999),
            'email_verification_code_expires_at' => now()->addHour(),
            'remember_token' => Str::random(10),
        ];

        $data = [
            'name' => $request->name,
            'email' => $normalizedEmail,
            'phone' => $request->phone,
            'language' => $request->language,
            'password' => Hash::make($request->password),
            'global_role_id' => Role::where('name', RoleEnum::Company->value)->first()->id,
            ...$verificationData
        ];

        $user = $this->repository->store($data);
        Mail::to($user)->queue(new EmailVerification($user));
        return $user;
    }

    public function registerEmployee($request): User
    {
        $invitation = CompanyInvitation::where('token', $request->token)->firstOrFail();

        $allowedStatuses = [
            CompanyInvitationStatusEnum::INVITED->value,
            CompanyInvitationStatusEnum::RESENT->value,
        ];

        if (!in_array($invitation->status, $allowedStatuses, true)) {
            throw new TranslatableException(
                422,
                'api.ERROR.INVITATION.ALREADY_ACCEPTED',
                'api.ERROR.INVITATION.ALREADY_ACCEPTED'
            );
        }

        $verificationData = [
            'email_verified_at' => null,
            'email_verification_code' => rand(100000, 999999),
            'email_verification_code_expires_at' => now()->addHour(),
        ];

        $data = [
            'language' => $request->language,
            'password' => Hash::make($request->password),
            ...$verificationData
        ];

        return $this->repository->registerEmployee($invitation, $data);
    }

    /**
     * Check if the invitation token for employee registration is valid.
     * 
     */
    public function checkInvitationToken(Request $request): CompanyInvitation
    {
        $token = $request->query('token');

        $invitation = CompanyInvitation::where('token', $token)
            ->with('company')
            ->first();

        if (!$invitation) {
            throw new TranslatableException(
                404,
                'api.ERROR.INVITATION.NOT_FOUND',
                'api.ERROR.INVITATION.NOT_FOUND'
            );
        }

        $allowedStatuses = [
            CompanyInvitationStatusEnum::INVITED->value,
            CompanyInvitationStatusEnum::RESENT->value,
        ];

        if (!in_array($invitation->status, $allowedStatuses, true)) {
            throw new TranslatableException(
                422,
                'api.ERROR.INVITATION.ALREADY_ACCEPTED',
                'api.ERROR.INVITATION.ALREADY_ACCEPTED'
            );
        }

        return $invitation;
    }

    /**
     * Revoke the current user access token, logging the user out from the current device.
     *
     * @param User $user
     *
     * @return void
     */
    public function logout(): void
    {
        $user = Auth::user();
        $user->currentAccessToken()->delete();
    }

    // /**
    //  * Revoke all user access tokens, logging the user out from all devices.
    //  *
    //  * @param User $user
    //  *
    //  * @return void
    //  */
    // public function revokeAllAccessTokens(User $user): void
    // {
    //     $user->tokens()->delete();
    // }

    // /**
    //  * Change the user password.
    //  *
    //  * @param User                  $user
    //  * @param array<string, string> $input
    //  *
    //  * @return void
    //  *
    //  * @throws \Illuminate\Validation\ValidationException
    //  */
    // public function changePassword(User $user, array $input): void
    // {
    //     // Validate input
    //     Validator::make($input, [
    //         'current_password' => [
    //             'required',
    //             'string',
    //             'current_password',
    //         ],
    //         'new_password' => [
    //             'required',
    //             'string',
    //             Rules\Password::defaults(),
    //         ],
    //     ])->validate();

    //     // Update password
    //     $user->password = Hash::make($input['new_password']);
    //     $user->save();

    //     /**
    //      * @var PersonalAccessToken $currentAccessToken
    //      */
    //     $currentAccessToken = $user->currentAccessToken();

    //     // Revoke other tokens
    //     $user->tokens()->whereNot('id', $currentAccessToken->id)->delete();
    // }

    // /**
    //  * Update certain user fields.
    //  *
    //  * @param User                  $user
    //  * @param array<string, string> $input
    //  *
    //  * @return User
    //  *
    //  * @throws \Illuminate\Validation\ValidationException
    //  */
    // public function patchUser(User $user, array $input): User
    // {
    //     // Validate input
    //     $validated = Validator::make($input, [
    //         'name' => [
    //             'sometimes',
    //             'required',
    //             'string',
    //             'min:3',
    //             'max:255',
    //         ],
    //         'language' => [
    //             'sometimes',
    //             'required',
    //             'string',
    //             new Rules\Enum(Language::class),
    //         ],
    //     ])->validate();

    //     $user->update($validated);

    //     return $user;
    // }

    // /**
    //  * Upsert a user device.
    //  *
    //  * @param User                  $user
    //  * @param string                $uuid
    //  * @param array<string, string> $input
    //  *
    //  * @return Device
    //  *
    //  * @throws \Illuminate\Validation\ValidationException
    //  */
    // public function upsertUserDevice(User $user, string $uuid, array $input): Device
    // {
    //     // Validate input
    //     $validated = Validator::make($input, [
    //         'name'             => ['present', 'nullable', 'string', 'max:255'],
    //         'platform'         => ['required', 'string', 'max:255'],
    //         'operating_system' => ['required', 'string', 'max:255'],
    //         'os_version'       => ['required', 'string', 'max:255'],
    //         'manufacturer'     => ['required', 'string', 'max:255'],
    //         'model'            => ['required', 'string', 'max:255'],
    //         'web_view_version' => ['present', 'nullable', 'string', 'max:255'],
    //         'app_version'      => ['present', 'nullable', 'string', 'max:255'],
    //         'is_virtual'       => ['present', 'nullable', 'boolean'],
    //         'push_token'       => ['present', 'nullable', 'string', 'max:255'],
    //     ])->validate();

    //     // Assuming that only one user can be logged in at the same time on a device, this
    //     // will ensure that pushes will be sent to the user who last used the device.
    //     Device::where('uuid', $uuid)->update([
    //         'is_active' => false,
    //     ]);

    //     return $user->devices()->updateOrCreate(['uuid' => $uuid], [
    //         'name'             => $validated['name'],
    //         'platform'         => $validated['platform'],
    //         'operating_system' => $validated['operating_system'],
    //         'os_version'       => $validated['os_version'],
    //         'manufacturer'     => $validated['manufacturer'],
    //         'model'            => $validated['model'],
    //         'web_view_version' => $validated['web_view_version'],
    //         'app_version'      => $validated['app_version'],
    //         'is_virtual'       => $validated['is_virtual'],
    //         'push_token'       => $validated['push_token'],
    //         'is_active'        => true,
    //     ]);
    // }

    // /**
    //  * Request user email verification code.
    //  *
    //  * @param User $user
    //  *
    //  * @return void
    //  *
    //  * @throws TranslatableException
    //  */
    // public function requestEmailVerificationCode(User $user): void
    // {
    //     if ($user->email_verified_at !== null) {
    //         throw new TranslatableException(
    //             422,
    //             'Email already verified.',
    //             'api.ERROR.EMAIL.ALREADY_VERIFIED'
    //         );
    //     }

    //     $user->update([
    //         'email_verification_code'            => rand(100000, 999999),
    //         'email_verification_code_expires_at' => now()->addHour(),
    //     ]);

    //     Mail::to($user)->queue(new EmailVerification($user));
    // }

    // // /**
    // //  * Verify the user email.
    // //  *
    // //  * @param User                  $user
    // //  * @param array<string, string> $input
    // //  *
    // //  * @return void
    // //  *
    // //  * @throws TranslatableException
    // //  * @throws \Illuminate\Validation\ValidationException
    // //  */
    // // public function verifyEmail(User $user, array $input): void
    // // {
    // //     // Validate input
    // //     $validated = Validator::make($input, [
    // //         'email_verification_code' => ['required', 'integer'],
    // //     ])->validate();

    // //     if ($user->email_verified_at !== null) {
    // //         return;
    // //     }

    // //     // Expired code
    // //     if (is_null($user->email_verification_code_expires_at) || now()->gt($user->email_verification_code_expires_at)) {
    // //         $this->requestEmailVerificationCode($user);

    // //         throw new TranslatableException(
    // //             422,
    // //             'Verification code expired. A new code was sent.',
    // //             'api.ERROR.EMAIL.VERIFICATION_CODE_EXPIRED'
    // //         );
    // //     }

    // //     // Code mismatch
    // //     if ($user->email_verification_code !== intval($validated['email_verification_code'])) {
    // //         throw new TranslatableException(
    // //             422,
    // //             'Invalid verification code.',
    // //             'api.ERROR.EMAIL.VERIFICATION_CODE_MISMATCH'
    // //         );
    // //     }

    // //     $user->update([
    // //         'email_verification_code'            => null,
    // //         'email_verification_code_expires_at' => null,
    // //         'email_verified_at'                  => now(),
    // //     ]);
    // // }

    // // /**
    // //  * Sends a password-reset token to the user email.
    // //  *
    // //  * @param array<string, string> $input
    // //  *
    // //  * @return void
    // //  *
    // //  * @throws \Illuminate\Validation\ValidationException
    // //  */
    // // public function requestPasswordResetToken(array $input): void
    // // {
    // //     // Validate input
    // //     $validated = Validator::make($input, [
    // //         'email' => ['required', 'email:filter'],
    // //     ])->validate();

    // //     $user = User::firstWhere('email', $validated['email']);

    // //     if ($user === null) {
    // //         return;
    // //     }

    // //     // TODO: Send the email with the token
    // //     // $token = Password::broker()->createToken($user);
    // //     // Mail::to($user)->queue(new PasswordReset($user, $token));

    // //     Password::broker()->sendResetLink(['email' => $user->email]);
    // // }

    /**
     * Resets the user password.
     *
     * @param array<string, string> $input
     *
     * @return void
     *
     * @throws TranslatableException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function resetPassword(array $input): void
    {
        // Validate input
        $validated = Validator::make($input, [
            'token'        => ['required'],
            'email'        => ['required', 'email:filter'],
            'new_password' => ['required', 'string', Rules\Password::defaults()],
        ])->validate();

        $reset = Password::broker()->reset(
            [
                'token'                 => $validated['token'],
                'email'                 => $validated['email'],
                'password'              => $validated['new_password'],
                'password_confirmation' => $validated['new_password'],
            ],
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->setRememberToken(Str::random(60));
                $user->save();

                $user->tokens()->delete();
            }
        );

        if ($reset !== Password::PASSWORD_RESET) {
            throw new TranslatableException(
                422,
                'Invalid input for resetting the password.',
                'api.ERROR.PASSWORD-RESET.INVALID-INPUT'
            );
        }
    }
}
