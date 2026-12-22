<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePrintRequest extends FormRequest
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
            'id' => 'required',
            'title' => 'required|min:1|max:15',
            'photo' => 'required|min:43',
            'date' => 'required|min:10|max:10',
            'parents' => 'required|min:1',
            'task_id' => 'required|numeric',
            'exp_number' => 'required|numeric',
        ];
    }
}
