<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateServiceRequest extends FormRequest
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
            'name'           => ['required', 'string', 'max:255'],
            'price'          => ['required', 'numeric', 'min:5000'],
            'estimated_days' => ['required', 'integer', 'min:1'],
            'status'         => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'           => 'Nama layanan wajib diisi.',
            'name.string'             => 'Nama layanan harus berupa teks.',
            'name.max'                => 'Nama layanan maksimal 255 karakter.',

            'price.required'          => 'Harga wajib diisi.',
            'price.numeric'           => 'Harga harus berupa angka.',
            'price.min'               => 'Harga minimal Rp 5.000.',

            'estimated_days.required' => 'Estimasi hari wajib diisi.',
            'estimated_days.integer'  => 'Estimasi hari harus berupa bilangan bulat.',
            'estimated_days.min'      => 'Estimasi hari minimal 1 hari.',

            'status.boolean'          => 'Status layanan tidak valid.',
        ];
    }
}
