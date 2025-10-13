<?php

namespace App\Http\Requests\Dashboard\Appointment;

use App\Enums\AppointmentStatusEnum;
use App\Enums\AppointmentTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAppointmentRequest extends FormRequest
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
            'leads' => ['nullable', 'array', 'min:1', 'exists:leads,id'],
            'leads.*' => ['uuid'],
            'date' => 'nullable|date',
            'company_agenda_id' => ['nullable', 'uuid'],
            'company_team_id' => ['nullable', 'uuid'],

            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['nullable', Rule::enum(AppointmentStatusEnum::class)],
            'appointment_type' => ['nullable', 'string', 'max:255'],
            'pipeline_id' => ['nullable', 'uuid'],

            'address.street' => ['nullable', 'string', 'max:255'],
            'address.postal_code' => ['nullable', 'string', 'max:10'],
            'address.house_number' => ['nullable', 'string', 'max:10'],
            'address.house_number_addition' => ['nullable', 'string', 'max:10'],
            'address.city' => ['nullable', 'string', 'max:255'],
            'address.province' => ['nullable', 'string', 'max:255'],

            'invoices' => ['required_if:appointment_type,' . AppointmentTypeEnum::WARRANTY->value, 'array', 'min:1', 'exists:invoices,id'],
            'invoices.*' => ['uuid'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    // public function messages(): array
    // {
    //     return [
    //         'lead_id.exists' => 'Selected lead does not exist.',
    //         'date.after_or_equal' => 'Appointment cannot be scheduled in the past.',
    //         'end_time.after' => 'End time must be after start time.',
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

    //         // Validate appointment ownership
    //         $appointment = $this->route('appointment');
    //         if ($appointment) {
    //             $userCompanyId = auth()->user()->company->id;
    //             $appointmentCompanyId = $appointment->lead->company_id;

    //             if ($userCompanyId !== $appointmentCompanyId) {
    //                 $validator->errors()->add('appointment', 'You do not have permission to update this appointment.');
    //             }
    //         }
    //     });
    // }
}
