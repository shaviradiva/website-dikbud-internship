<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class InternshipApplicantRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Handle a failed validation attempt for AJAX requests.
     */
    protected function failedValidation(Validator $validator)
    {
        if ($this->ajax() || $this->wantsJson()) {
            throw new HttpResponseException(response()->json([
                'success' => false,
                'message' => 'Validasi gagal. Silakan periksa kembali data Anda.',
                'errors' => $validator->errors()
            ], 422));
        }

        parent::failedValidation($validator);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Simplified validation - removed strict regex for debugging
            'name' => ['required', 'string', 'max:100'],
            'nim' => ['required', 'string', 'max:30'],
            'university' => ['required', 'string', 'max:150'],
            'major' => ['required', 'string', 'max:100'],
            'semester' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'skills' => ['required', 'string', 'max:500'],
            'expected_skills' => ['required', 'string', 'max:500'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'duration' => ['required', 'string', 'max:50'],
            'document' => [
                'required',
                File::types(['pdf', 'doc', 'docx'])
                    ->max(2 * 1024), // 2MB max
            ],
            // Honeypot field - must be empty
            'website' => 'nullable|max:0',
            'honeypot_time' => 'nullable|numeric',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.regex' => 'Nama hanya boleh berisi huruf dan spasi.',
            'nim.regex' => 'NIM/NIS hanya boleh berisi huruf dan angka.',
            'phone.regex' => 'Nomor telepon tidak valid.',
            'email.email' => 'Format email tidak valid.',
            'start_date.after_or_equal' => 'Tanggal mulai harus hari ini atau setelahnya.',
            'end_date.after' => 'Tanggal selesai harus setelah tanggal mulai.',
            'document.max' => 'Ukuran dokumen maksimal 2MB.',
            'document.mimes' => 'Dokumen harus berformat PDF, DOC, atau DOCX.',
        ];
    }

    /**
     * Prepare the data for validation.
     * TEMPORARILY DISABLED FOR DEBUGGING
     */
    // protected function prepareForValidation(): void
    // {
    //     // Sanitize all string inputs
    //     $this->merge([
    //         'name' => $this->sanitizeString($this->name),
    //         'nim' => $this->sanitizeString($this->nim),
    //         'university' => $this->sanitizeString($this->university),
    //         'major' => $this->sanitizeString($this->major),
    //         'semester' => $this->sanitizeString($this->semester),
    //         'email' => filter_var(strtolower(trim($this->email)), FILTER_SANITIZE_EMAIL),
    //         'phone' => preg_replace('/[^0-9\+\-\s]/', '', $this->phone),
    //         'skills' => $this->sanitizeString($this->skills),
    //         'expected_skills' => $this->sanitizeString($this->expected_skills),
    //         'duration' => $this->sanitizeString($this->duration),
    //     ]);
    // }

    /**
     * Sanitize string input
     */
    private function sanitizeString(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        // Remove HTML tags
        $value = strip_tags($value);

        // Remove potential SQL injection characters
        $value = str_replace(['--', '/*', '*/', 'xp_', 'sp_'], '', $value);

        // Trim whitespace
        $value = trim($value);

        // Don't use htmlspecialchars here - it corrupts the data for validation
        // Laravel will escape it automatically when displaying in views

        return $value;
    }

    /**
     * Handle a passed validation attempt.
     */
    protected function passedValidation(): void
    {
        // Check honeypot time (form should take at least 3 seconds to fill)
        // Only check if honeypot_time is provided
        if ($this->honeypot_time) {
            $submissionTime = time() - (int) $this->honeypot_time;
            if ($submissionTime < 3) {
                abort(403, 'Submission too fast. Please try again.');
            }
        }
    }
}
