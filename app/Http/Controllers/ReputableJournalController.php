<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReputableJournalRequest;
use App\Models\Journal;
use Illuminate\Http\RedirectResponse;

class ReputableJournalController extends Controller
{
    public function __invoke(StoreReputableJournalRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $indexingLinks = array_filter(
            $validated['indexing_links'] ?? [],
            fn (?string $url): bool => filled($url),
        );

        $coverPath = $request->hasFile('cover')
            ? $request->file('cover')->store('journals', 'public')
            : null;

        Journal::create([
            'category_id' => null,
            'code' => $validated['code'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'issn' => $validated['issn'] ?? null,
            'publisher' => $validated['publisher'] ?? null,
            'official_email' => $validated['official_email'] ?? null,
            'indexing_links' => $indexingLinks !== [] ? $indexingLinks : null,
            'journal_url' => $validated['journal_url'] ?? null,
            'cover' => $coverPath,
            'ojs_url' => $validated['ojs_url'] ?? null,
            'is_reputable' => true,
            'sort_order' => 0,
            'is_published' => false,
        ]);

        return redirect()->route('reputable-journals.index')
            ->with('reputable_success', 'Pengajuan Reputable Journal berhasil dikirim dan menunggu peninjauan admin.');
    }
}
