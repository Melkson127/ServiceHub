<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'initial_date' => 'required|date',
            'finish_date' => 'required|date|after_or_equal:initial_date',
            'company_id' => 'required|exists:companies,id',
        ];
    }
}
