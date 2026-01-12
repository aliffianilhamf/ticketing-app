<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKategoriRequest extends FormRequest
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
        // Ambil ID kategori dari route parameter 'kategori'
        // Karena route model binding, $this->route('kategori') akan mengembalikan object model Kategori
        $kategoriId = $this->route('kategori')->id;

        return [
            'nama' => 'required|string|max:255|unique:kategoris,nama,' . $kategoriId,
        ];
    }
}
