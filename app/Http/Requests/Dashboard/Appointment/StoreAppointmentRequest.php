<?php

namespace App\Http\Requests\Dashboard\Appointment;

use App\Enums\AppointmentStatusEnum;
use App\Enums\AppointmentTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAppointmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'leads' => ['required', 'array', 'min:1', 'exists:leads,id'],
            'leads.*' => ['uuid'],
            'dates.*' => ['required', 'array', 'min:1'],
            'dates.*.date' => 'required|date',
            'dates.*.company_agenda_id' => ['required', 'uuid'],
            'dates.*.company_team_id' => ['nullable', 'uuid'],

            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', Rule::enum(AppointmentStatusEnum::class)],
            'appointment_type' => ['required', Rule::enum(AppointmentTypeEnum::class)],
            'assigned_user_id' => ['nullable', 'uuid'],
            'priority' => ['nullable', 'integer', 'min:1', 'max:5'],
            'estimated_duration' => ['nullable', 'numeric', 'min:0.5', 'max:24'],
            'pipeline_id' => ['nullable', 'uuid'],

            'address.street' => ['required', 'string', 'max:255'],
            'address.postal_code' => ['required', 'string', 'max:10'],
            'address.house_number' => ['required', 'string', 'max:10'],
            'address.house_number_addition' => ['nullable', 'string', 'max:10'],
            'address.city' => ['required', 'string', 'max:255'],
            'address.province' => ['required', 'string', 'max:255'],

            'invoices' => ['required_if:appointment_type,' . AppointmentTypeEnum::WARRANTY->value . '|' . AppointmentTypeEnum::CREDIT->value, 'array', 'min:1', 'exists:invoices,id'],
            'invoices.*' => ['uuid'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    // public function messages(): array
    // {
    //     return [
    //         'lead_id.required' => 'Lead is required for appointment.',
    //         'lead_id.exists' => 'Selected lead does not exist.',
    //         'title.required' => 'Appointment title is required.',
    //         'date.required' => 'Appointment date is required.',
    //         'date.after_or_equal' => 'Appointment cannot be scheduled in the past.',
    //         'start_time.required' => 'Start time is required.',
    //         'end_time.required' => 'End time is required.',
    //         'end_time.after' => 'End time must be after start time.',
    //         'team_type.required' => 'Team type is required.',
    //         'team_type.in' => 'Team type must be sales or installation.',
    //         'team_id.exists' => 'Selected team does not exist.',
    //         'assigned_user_id.exists' => 'Selected user does not exist.',
    //         'coordinates.lat.between' => 'Latitude must be between -90 and 90.',
    //         'coordinates.lng.between' => 'Longitude must be between -180 and 180.',
    //         'priority.min' => 'Priority must be at least 1.',
    //         'priority.max' => 'Priority cannot be more than 5.',
    //         'estimated_duration.min' => 'Duration must be at least 0.5 hours.',
    //         'estimated_duration.max' => 'Duration cannot exceed 24 hours.',
    //     ];
    // }

    /**
 * Prepare the data for validation.
 */
    // protected function prepareForValidation(): void
    // {
    //     // Set default values
    //     $this->merge([
    //         'status' => $this->status ?? 'scheduled',
    //         'priority' => $this->priority ?? 3,
    //         'estimated_duration' => $this->estimated_duration ?? 1.0,
    //     ]);
    // }

    /**
 * Configure the validator instance.
 */
    // public function withValidator($validator): void
    // {
    //     $validator->after(function ($validator) {
    //         // Validate that team belongs to user's company
    //         if ($this->team_id) {
    //             $userCompanyId = auth()->user()->company->id;
    //             $teamExists = \App\Models\CompanyTeam::where('id', $this->team_id)
    //                 ->where('company_id', $userCompanyId)
    //                 ->exists();

    //             if (!$teamExists) {
    //                 $validator->errors()->add('team_id', 'Selected team does not belong to your company.');
    //             }
    //         }

    //         // Validate that assigned user belongs to user's company
    //         if ($this->assigned_user_id) {
    //             $userCompanyId = auth()->user()->company->id;
    //             $userExists = \Illuminate\Support\Facades\DB::table('company_users')
    //                 ->where('user_id', $this->assigned_user_id)
    //                 ->where('company_id', $userCompanyId)
    //                 ->exists();

    //             if (!$userExists) {
    //                 $validator->errors()->add('assigned_user_id', 'Selected user does not belong to your company.');
    //             }
    //         }

    //         // Validate that lead belongs to user's company
    //         if ($this->lead_id) {
    //             $userCompanyId = auth()->user()->company->id;
    //             $leadExists = \App\Models\Lead::where('id', $this->lead_id)
    //                 ->where('company_id', $userCompanyId)
    //                 ->exists();

    //             if (!$leadExists) {
    //                 $validator->errors()->add('lead_id', 'Selected lead does not belong to your company.');
    //             }
    //         }
    //     });
    // }
}
