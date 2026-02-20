<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreScheduleRequest extends FormRequest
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
          'order_id' => ['required','exists:orders,id'],
          'line_id' => ['required','exists:lines,id'],
          'start_date' => ['required','date'],
          'finish_date' => ['required','date'],
          'qty_total_target' => ['required','integer','min:1'],
        ];
    }
}
