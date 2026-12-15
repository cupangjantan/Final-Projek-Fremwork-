<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrganizationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $organization = $this->route('organization'); // null saat store

        return $organization ? $this->user()->can('update', $organization) : true;
    }
    public function rules(): array
    {
        return [
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('organizations', 'name')
                    ->where('user_id', $this->user()->id)
                    ->ignore($this->route('organization')),
            ],
            'position' => ['nullable', 'string', 'max:100'],
            'color'    => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name'     => 'nama organisasi',
            'position' => 'jabatan',
            'color'    => 'warna label',
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique'  => 'Anda sudah memiliki organisasi dengan nama tersebut.',
            'color.regex'  => 'Format warna harus kode hex, contoh: #3b82f6.',
        ];
    }
}
