<?php

namespace App\Models;

use Database\Factories\PartnerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    /** @use HasFactory<PartnerFactory> */
    use HasFactory;

    /**
     * Supported partner category presets.
     *
     * @var array<string, string>
     */
    public const CATEGORY_OPTIONS = [
        'MITRA INDUSTRI' => 'MITRA INDUSTRI',
        'MITRA AKADEMIK' => 'MITRA AKADEMIK',
        'MITRA INTERNASIONAL' => 'MITRA INTERNASIONAL',
    ];

    protected $fillable = [
        'name',
        'category',
        'row_number',
        'logo',
        'url',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'row_number' => 'integer',
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ];
    }
}
