<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'project_id' => 'required|exists:projects,id',
            'detail_description' => 'nullable|string',
            'environment' => 'nullable|string|max:255',
            'system_version' => 'nullable|string|max:255',
            'attachments' => 'nullable|file|mimes:json',
        ];
    }
}
