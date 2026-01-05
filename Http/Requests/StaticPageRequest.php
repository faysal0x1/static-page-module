<?php

namespace App\Modules\StaticPage\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StaticPageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('static_page') ?? $this->route('id');

        return [
            'title'                => ['required', 'string', 'max:255'],
            'slug'                 => ['required', 'string', 'max:255', 'alpha_dash', 'unique:static_pages,slug,'.($id ?? 'null')],
            'summary'              => ['nullable', 'string', 'max:500'],
            'content'              => ['nullable', 'string'],
            'is_active'            => ['sometimes', 'boolean'],
            'meta_title'           => ['nullable', 'string', 'max:255'],
            'meta_description'     => ['nullable', 'string'],
            'meta_keywords'        => ['nullable', 'string'],
            'canonical_url'        => ['nullable', 'string', 'max:255'],
            'robots'               => ['nullable', 'string', 'max:100'],
            'og_title'             => ['nullable', 'string', 'max:255'],
            'og_description'       => ['nullable', 'string'],
            'og_type'              => ['nullable', 'string', 'max:100'],
            'og_url'               => ['nullable', 'string', 'max:255'],
            'og_image'             => ['nullable', 'string', 'max:255'],
            'og_image_url'         => ['nullable', 'string', 'max:255'],
            'og_image_alt'         => ['nullable', 'string', 'max:255'],
            'og_site_name'         => ['nullable', 'string', 'max:255'],
            'twitter_card'         => ['nullable', 'string', 'max:100'],
            'twitter_title'        => ['nullable', 'string', 'max:255'],
            'twitter_description'  => ['nullable', 'string'],
            'twitter_image'        => ['nullable', 'string', 'max:255'],
            'twitter_image_url'    => ['nullable', 'string', 'max:255'],
            'twitter_site'         => ['nullable', 'string', 'max:255'],
            'twitter_creator'      => ['nullable', 'string', 'max:255'],
            'schema_markup'        => ['nullable', 'string'],
        ];
    }
}

