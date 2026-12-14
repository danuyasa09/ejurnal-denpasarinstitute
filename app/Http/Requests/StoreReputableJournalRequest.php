<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreReputableJournalRequest extends FormRequest
{
    protected $errorBag = 'reputableJournal';

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('code')) {
            $this->merge([
                'code' => trim((string) $this->input('code')),
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', 'unique:journals,code'],
            'issn' => ['nullable', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'official_email' => ['nullable', 'email', 'max:255'],
            'indexing_links' => ['nullable', 'array'],
            'indexing_links.garuda' => ['nullable', 'url:http,https', 'max:2048'],
            'indexing_links.sinta' => ['nullable', 'url:http,https', 'max:2048'],
            'indexing_links.scopus' => ['nullable', 'url:http,https', 'max:2048'],
            'indexing_links.wos' => ['nullable', 'url:http,https', 'max:2048'],
            'indexing_links.copernicus' => ['nullable', 'url:http,https', 'max:2048'],
            'indexing_links.others' => ['nullable', 'url:http,https', 'max:2048'],
            'journal_url' => ['nullable', 'url:http,https', 'max:2048'],
            'ojs_url' => ['nullable', 'url:http,https', 'max:2048'],
            'cover' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'description' => ['required', 'string', 'max:10000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'Nama jurnal',
            'code' => 'Singkatan jurnal',
            'issn' => 'E-ISSN',
            'publisher' => 'Penerbit',
            'official_email' => 'Email resmi',
            'indexing_links.garuda' => 'Link Garuda',
            'indexing_links.sinta' => 'Link SINTA',
            'indexing_links.scopus' => 'Link Scopus',
            'indexing_links.wos' => 'Link Web of Science',
            'indexing_links.copernicus' => 'Link Copernicus',
            'indexing_links.others' => 'Link Others',
            'journal_url' => 'Link jurnal',
            'ojs_url' => 'Link current jurnal',
            'cover' => 'Cover jurnal',
            'description' => 'Deskripsi jurnal',
        ];
    }
}
