<?php

namespace App\Http\Requests;

use App\Models\JournalManagerApplication;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreJournalManagerApplicationRequest extends FormRequest
{
    protected $errorBag = 'managerApplication';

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
            'full_name' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:50'],
            'affiliation' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'field_of_study' => ['nullable', 'string', 'max:255'],
            'has_editorial_experience' => ['nullable', 'boolean'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['string', Rule::in(JournalManagerApplication::ROLE_OPTIONS)],
            'journals' => ['nullable', 'array'],
            'journals.*' => ['integer', Rule::exists('journals', 'id')->where('is_published', true)],
            'short_profile' => ['nullable', 'string', 'max:5000'],
            'photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:9216'],
            'orcid_id' => ['nullable', 'string', 'max:100'],
            'sinta_id' => ['nullable', 'string', 'max:100'],
            'scopus_id' => ['nullable', 'string', 'max:100'],
            'google_scholar_id' => ['nullable', 'string', 'max:100'],
            'willing_to_be_listed' => ['required', 'boolean'],
            'statement_letter' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:10240'],
            'cv' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'full_name' => 'Nama Lengkap dengan Gelar',
            'whatsapp' => 'HP/ Whatsapp',
            'affiliation' => 'Afiliasi/Institusi',
            'email' => 'E-MAIL',
            'address' => 'Alamat',
            'field_of_study' => 'Bidang Ilmu',
            'has_editorial_experience' => 'Pengalaman sebagai Editor atau Reviewer',
            'roles' => 'Daftar Sebagai',
            'journals' => 'Daftar pada Jurnal',
            'short_profile' => 'Profil Singkat',
            'photo' => 'Foto Setengah Badan',
            'orcid_id' => 'ORCID ID',
            'sinta_id' => 'SINTA ID',
            'scopus_id' => 'SCOPUS ID',
            'google_scholar_id' => 'Google Scholar ID',
            'willing_to_be_listed' => 'Kesediaan menjadi anggota tim editors dan/atau reviewers',
            'statement_letter' => 'Surat Pernyataan',
            'cv' => 'CV',
        ];
    }
}
