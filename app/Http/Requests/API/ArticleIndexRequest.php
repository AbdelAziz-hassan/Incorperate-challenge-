<?php

namespace App\Http\Requests\API;

use Illuminate\Foundation\Http\FormRequest;

class ArticleIndexRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'query'                => ['sometimes','string','max:200'],
            'date_from'        => ['sometimes','date'],
            'date_to'          => ['sometimes','date','after_or_equal:date_from'],
            'data_source_ids'  => ['sometimes','array'],
            'data_source_ids.*'=> ['integer','min:1'],
            'sources'          => ['sometimes','array'],   // slugs, e.g. ["newsapi","guardian"]
            'sources.*'        => ['string','max:50'],
            'authors'          => ['sometimes','array'],
            'authors.*'        => ['string','max:120'],
            'categories'       => ['sometimes','array'],
            'categories.*'     => ['string','max:120'],
            'sort'             => ['sometimes','in:published_at,-published_at,title,-title'],
            'page'             => ['sometimes','integer','min:1'],
            'per_page'         => ['sometimes','integer','min:1','max:100'],

            // Apply saved prefs of a user (optional)
            'apply_user_id'    => ['sometimes','integer','min:1'],
        ];
    }
}