<?php

namespace App\Modules\StaticPage\Models;

use App\Modules\SeoManager\Traits\HasSeoAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaticPage extends Model
{
    use HasFactory;
    use HasSeoAttributes;

    protected $fillable = [
        'title',
        'slug',
        'summary',
        'content',
        'is_active',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'robots',
        'og_title',
        'og_description',
        'og_type',
        'og_url',
        'og_image',
        'og_image_url',
        'og_image_alt',
        'og_site_name',
        'twitter_card',
        'twitter_title',
        'twitter_description',
        'twitter_image',
        'twitter_image_url',
        'twitter_site',
        'twitter_creator',
        'schema_markup',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}

