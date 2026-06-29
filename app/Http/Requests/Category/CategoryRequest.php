<?php

namespace App\Http\Requests\Category;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi untuk create & update kategori.
 * Rule `unique` pada kode otomatis mengabaikan diri sendiri saat edit.
 */
class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'nama' => ['required', 'string', 'max:255'],
            'kode' => [
                'required',
                'string',
                'max:50',
                Rule::unique('categories', 'kode')->ignore($id)->whereNull('deleted_at'),
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'nama' => 'Nama kategori',
            'kode' => 'Kode kategori',
        ];
    }
}
