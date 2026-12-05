<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = ['site_name', 'tagline', 'hero_title', 'hero_subtitle', 'hero_note', 'logo', 'banner', 'email', 'location', 'footer_description', 'footer_note', 'submission_url', 'member_url', 'manager_url'];
}
