<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RecordActualRequest extends FormRequest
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
          'work_date' => ['required','date'],
          'actual_qty' => ['required','integer','min:0'],
        ];
    }
}
