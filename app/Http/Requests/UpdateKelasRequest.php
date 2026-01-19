<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKelasRequest extends FormRequest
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
            'namaKelas' => 'nullable|string|max:50',
            'waliKelas' => 'nullable|string|max:50',
            'ketuaKelas' => 'nullable|string|max:50',
            'kursi' => 'nullable|integer',
            'meja' => 'nullable|integer',
            'gambarKelas' => 'nullable|string',
        ];
    }
}
