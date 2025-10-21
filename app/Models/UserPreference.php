<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPreference extends Model
{
    protected $fillable = [
        'user_id',
        'selected_data_source_ids',
        'selected_source_ids',
        'selected_authors',
        'selected_categories',

    ];

    protected $casts = [
        'selected_data_source_ids' => 'array',
        'selected_source_ids' => 'array',
        'selected_authors' => 'array',
        'selected_categories' => 'array',
    ];
}
