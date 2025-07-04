<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;

class UniqueAcrossUsersAndInvitations implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, string): void  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $existsInUsers = DB::table('users')->where($attribute, $value)->exists();
        $existsInInvitations = DB::table('company_invitations')->where($attribute, $value)->exists();

        if ($existsInUsers || $existsInInvitations) {
            $fail("The :attribute has already been taken.");
        }
    }
}