<?php

namespace App\Http\Requests\Admin;

use App\Enums\EventStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class EventRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'sport_type' => ['required', 'string', 'max:60'],
            'description' => ['required', 'string', 'max:5000'],
            'location' => ['required', 'string', 'max:255'],
            'start_at' => ['required', 'date'],
            'end_at' => ['nullable', 'date', 'after:start_at'],
            'quota' => ['required', 'integer', 'min:1', 'max:100000'],
            'price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'bank_name' => ['nullable', 'string', 'max:100'],
            'bank_account_number' => ['nullable', 'string', 'max:50'],
            'bank_account_holder' => ['nullable', 'string', 'max:100'],
            'payment_instructions' => ['nullable', 'string', 'max:2000'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'status' => ['required', Rule::enum(EventStatus::class)],
        ];
    }

    /**
     * Configure additional validation after the base rules pass.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($this->isMethod('post') && $this->date('start_at')?->isPast()) {
                $validator->errors()->add('start_at', 'Waktu mulai event baru harus di masa depan.');
            }

            $price = (int) $this->input('price', 0);

            if ($price > 0) {
                foreach (['bank_name' => 'Nama bank', 'bank_account_number' => 'Nomor rekening', 'bank_account_holder' => 'Nama pemilik rekening'] as $field => $label) {
                    if (blank($this->input($field))) {
                        $validator->errors()->add($field, $label.' wajib diisi untuk event berbayar.');
                    }
                }
            }
        });
    }

    /**
     * Get custom attribute names for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'nama event',
            'sport_type' => 'cabang olahraga',
            'description' => 'deskripsi',
            'location' => 'lokasi',
            'start_at' => 'waktu mulai',
            'end_at' => 'waktu selesai',
            'quota' => 'kuota',
            'price' => 'harga',
            'status' => 'status',
            'poster' => 'poster',
        ];
    }
}
