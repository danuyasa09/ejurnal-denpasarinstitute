<?php

namespace App\Models;

use Database\Factories\TeamMemberFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $fillable = [
        'name',
        'initials',
        'institution',
        'journals',
        'role',
        'photo',
        'sinta_url',
        'scopus_url',
        'orcid_url',
        'google_scholar_url',
        'others_url',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    /** @use HasFactory<TeamMemberFactory> */
    use HasFactory;
}
