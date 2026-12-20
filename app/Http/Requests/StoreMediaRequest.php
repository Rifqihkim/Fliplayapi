<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isPatch = $this->isMethod('PATCH');

        return [
            'title' => [$isPatch ? 'sometimes' : 'required', 'string', 'max:255'],
            'type' => [$isPatch ? 'sometimes' : 'required', 'string', 'max:100'],
            'genre' => [$isPatch ? 'sometimes' : 'required', 'string', 'max:100'],
            'release_year' => [$isPatch ? 'sometimes' : 'required', 'integer', 'min:1900', 'max:2030'],
            'description' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ];
    }
}
