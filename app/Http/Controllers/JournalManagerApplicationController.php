<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJournalManagerApplicationRequest;
use App\Models\Journal;
use App\Models\JournalManagerApplication;
use Illuminate\Http\RedirectResponse;

class JournalManagerApplicationController extends Controller
{
    public function __invoke(StoreJournalManagerApplicationRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $selectedJournalIds = $validated['journals'] ?? [];
        $selectedJournals = $selectedJournalIds !== []
            ? Journal::whereIn('id', $selectedJournalIds)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->map(fn (Journal $journal): string => JournalManagerApplication::formatJournalOption($journal))
                ->values()
                ->all()
            : [];

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('manager-applications/photos', 'local')
            : null;

        $statementLetterPath = $request->hasFile('statement_letter')
            ? $request->file('statement_letter')->store('manager-applications/statement-letters', 'local')
            : null;

        $cvPath = $request->hasFile('cv')
            ? $request->file('cv')->store('manager-applications/cvs', 'local')
            : null;

        JournalManagerApplication::create([
            'full_name' => $validated['full_name'],
            'whatsapp' => $validated['whatsapp'],
            'affiliation' => $validated['affiliation'] ?? null,
            'email' => $validated['email'] ?? null,
            'address' => $validated['address'] ?? null,
            'field_of_study' => $validated['field_of_study'] ?? null,
            'has_editorial_experience' => array_key_exists('has_editorial_experience', $validated) && $validated['has_editorial_experience'] !== null
                ? (bool) $validated['has_editorial_experience']
                : null,
            'roles' => array_values($validated['roles'] ?? []),
            'journals' => $selectedJournals,
            'short_profile' => $validated['short_profile'] ?? null,
            'photo_path' => $photoPath,
            'orcid_id' => $validated['orcid_id'] ?? null,
            'sinta_id' => $validated['sinta_id'] ?? null,
            'scopus_id' => $validated['scopus_id'] ?? null,
            'google_scholar_id' => $validated['google_scholar_id'] ?? null,
            'willing_to_be_listed' => (bool) $validated['willing_to_be_listed'],
            'statement_letter_path' => $statementLetterPath,
            'cv_path' => $cvPath,
        ]);

        return redirect(route('home').'#pengelola')
            ->with('manager_success', 'Pendaftaran pengelola jurnal berhasil dikirim. Tim kami akan meninjau data Anda.');
    }
}
