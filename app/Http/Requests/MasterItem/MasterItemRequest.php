<?php

namespace App\Http\Requests\MasterItem;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi create & update Master Item (kode di-generate otomatis di service).
 */
class MasterItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama'         => ['required', 'string', 'max:255'],
            'harga_beli'   => ['required', 'integer', 'min:0'],
            'laba'         => ['required', 'integer', 'min:0', 'max:100000'],
            'supplier'     => ['required', 'string', 'max:100'],
            'jenis'        => ['required', 'string', 'max:100'],
            // Keamanan upload: hanya image yang diizinkan, maksimal 2MB.
            'foto'         => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'categories'   => ['nullable', 'array'],
            'categories.*' => [Rule::exists('categories', 'id')->whereNull('deleted_at')],
        ];
    }

    public function attributes(): array
    {
        return [
            'harga_beli' => 'Harga beli',
            'foto'       => 'Foto',
            'categories' => 'Kategori',
        ];
    }
}
