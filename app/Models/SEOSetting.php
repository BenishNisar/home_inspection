<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SEOSetting extends Model
{
    use HasFactory;

    // Fix table name
    protected $table = 'seo_settings';

    protected $fillable = [
        'page_name',
        'section_name',
        'page_slug',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'canonical_url',
        'is_indexed'
    ];
}
