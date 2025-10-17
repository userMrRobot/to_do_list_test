<?php

namespace App\Http\Requests\Tasks;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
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
            'title' => 'required|string',
            'description' => 'nullable|string',
            'status' => 'required|in:0,1',
        ];
    }

    public function messages() : array
    {
        return [
            'title.required' => 'Поле обязательно к заполнению',
            'status.required' => 'Поле обязательно к заполнению',
            'status.int' => 'Может быть 0 или 1',

        ];
    }
}
