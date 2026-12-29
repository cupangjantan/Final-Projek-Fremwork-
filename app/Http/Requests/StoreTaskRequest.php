<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'course_id'   => ['nullable', Rule::exists('courses', 'id')->where('user_id', $this->user()->id)],
            'deadline_at' => ['required', 'date'],
            'est_minutes' => ['nullable', 'integer', 'min:1', 'max:10080'],
            'priority'    => ['required', Rule::in(['rendah', 'sedang', 'tinggi'])],
            'status'      => ['required', Rule::in(['belum', 'dikerjakan', 'selesai'])],
        ];
    }
}