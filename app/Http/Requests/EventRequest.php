<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EventRequest extends FormRequest
{
    public function authorize(): bool
    {
        $event = $this->route('event'); // null saat store

        return $event ? $this->user()->can('update', $event) : true;
    }
    public function rules(): array
    {
        return [
            // organisasi harus milik pengguna yang sedang login
            'organization_id' => [
                'required',
                Rule::exists('organizations', 'id')->where('user_id', $this->user()->id),
            ],
            'title'      => ['required', 'string', 'max:150'],
            'event_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time'   => ['required', 'date_format:H:i', 'after:start_time'],
            'location'   => ['nullable', 'string', 'max:150'],
            'notes'      => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'organization_id' => 'organisasi',
            'title'           => 'nama kegiatan',
            'event_date'      => 'tanggal',
            'start_time'      => 'jam mulai',
            'end_time'        => 'jam selesai',
            'location'        => 'lokasi',
            'notes'           => 'catatan',
        ];
    }

    public function messages(): array
    {
        return [
            'end_time.after'            => 'Jam selesai harus lebih akhir dari jam mulai.',
            'organization_id.exists'    => 'Organisasi tidak valid.',
        ];
    }
}
