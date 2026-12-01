<?php

namespace App\Http\Requests;

use App\Models\Salle;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSalleRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'salle' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'in:ouverte,fermee'],
            'motif' => ['nullable', 'required_if:status,fermee', 'string', 'max:255'],
        ];
    }
}
